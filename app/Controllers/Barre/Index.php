<?php

namespace App\Controllers\Barre;

use App\Controllers\BaseController;
use App\Models\ServiceModel;
use App\Models\StaffModel;
use App\Services\BarreService;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Index extends BaseController
{

    protected $userService;
    protected $barreService;
    protected $db;
    protected $serviceModel;
    protected $staffModel;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->barreService = new BarreService();
        $this->staffModel = new StaffModel();
        $this->serviceModel = new ServiceModel();
        // Inicializar la conexión a la base de datos para usar $this->db
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Asumimos que el filtro Auth ya validó el JWT y lo guardó en $request->jwt
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }
        $userToken = $decoded->user_token;

        // Obtener roles del usuario (activos y no eliminados)
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);

        // Extraer IDs para usar en la vista
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Gestionar Servicios - Club Barre',
            'user_token' => $userToken,
            'body' => 'gestionar_servicios_barre',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_gestionar_servicio', $data, 'dashboard');
    }

    public function listado()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $draw = $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search')['value'] ?? '');
        $sedeId = 1;

        // Contar total SIN filtro 
        $total = $this->barreService->getServicesQuery('', $sedeId)->countAllResults(false);

        // Contar total CON filtro
        $filtered = $this->barreService->getServicesQuery($search, $sedeId)->countAllResults(false);

        // Obtener resultados
        $results = $this->barreService->getServicesQuery($search, $sedeId)
            ->orderBy('s.name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Formatear datos
        $data = [];
        foreach ($results as $service) {

            $data[] = [
                'service_id' => $service->service_id,
                'name' => $service->name,
                'class_quota' => $service->class_quota,
                'description' => $service->description,
                'base_price' => $service->base_price
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    /**
     * Crear nuevo servicio
     */

    public function guardar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $service_id = $this->request->getPost('service_id');

        // Determinar si es creación o actualización
        $isUpdate = !empty($service_id);

        // Validación de datos
        $rules = [
            'name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre del servicio es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'description' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'La descripción es obligatoria.',
                    'min_length' => 'La descripción debe tener al menos 3 caracteres.',
                    'max_length' => 'La descripción no puede exceder los 255 caracteres.'
                ]
            ],
            'base_price' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El precio base es obligatorio.'
                ]
            ],
            'sede_id' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Debes seleccionar una sede.'
                ]
            ],
            'class_quota' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'La cantidad de clases o cupo es obligatorio.'
                ]
            ]
        ];

        if ($isUpdate) {
            $rules['service_id'] = 'required';
        }

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }
        // Iniciar transacción
        $this->db->transStart();
        try {
            if ($isUpdate) {
                // === ACTUALIZAR ===
                $updateData = [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'base_price' => $data['base_price'],
                    'class_quota' => $data['class_quota']
                ];
                $response = $this->serviceModel->update($service_id, $updateData);
                if (!$response) {
                    throw new \Exception('Error al actualizar el servicio');
                }

                $message = 'Servicio actualizado exitosamente.';

            } else {
                // === CREAR ===

                $serviceData = [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'base_price' => $data['base_price'],
                    'category' => 'barre',
                    'sede_id' => $data['sede_id'],
                    'class_quota' => $data['class_quota']
                ];

                if (!$this->serviceModel->insert($serviceData)) {
                    throw new \Exception('Error al insertar el usuario');
                }

                $message = 'Cliente creado exitosamente.';
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error en guardar servicio: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar el servicio. Intente nuevamente.'
            ]);
        }
    }

    public function eliminar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $serviceId = $this->request->getPost('service_id');

        if (empty($serviceId)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Id del servicio es requerido.'
            ]);
        }

        try {
            // Eliminar usuario (soft delete)
            $response = $this->serviceModel->delete($serviceId);
            if (!$response) {
                throw new \Exception('Error al eliminar el servicio');
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Servicio eliminado exitosamente.'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error en eliminar servicio: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el servicio. Intente nuevamente.'
            ]);
        }
    }

}