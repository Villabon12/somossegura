<?php

namespace App\Controllers\Salon;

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
            'title' => 'Gestionar Servicios - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'gestionar_servicios_salon',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_gestionar_servicio', $data, 'dashboard');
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
        $total = $this->barreService->getServicesQuery('', $sedeId, 'salon')->countAllResults(false);

        // Contar total CON filtro
        $filtered = $this->barreService->getServicesQuery($search, $sedeId, 'salon')->countAllResults(false);

        // Obtener resultados
        $results = $this->barreService->getServicesQuery($search, $sedeId, 'salon')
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
                'duration_minutes' => $service->duration_minutes,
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
            'duration_minutes' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'La duración del servicio es obligatoria.'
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
                $this->db->table('service_specialties')->where('service_id', $service_id)->delete();
                // === ACTUALIZAR ===
                $updateData = [
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'base_price' => $data['base_price'],
                    'duration_minutes' => $data['duration_minutes']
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
                    'category' => 'salon',
                    'sede_id' => $data['sede_id'],
                    'duration_minutes' => $data['duration_minutes']
                ];

                if (!$this->serviceModel->insert($serviceData)) {
                    throw new \Exception('Error al insertar el servicio');
                }
                $service_id = $this->serviceModel->getInsertID();
                $message = 'Servicio creado exitosamente.';
            }

            // Insertar nuevas especialidades
            $specialties = $this->request->getPost('specialties');
            if ($specialties && is_array($specialties)) {
                $dataToInsert = [];
                foreach ($specialties as $specId) {
                    $dataToInsert[] = ['service_id' => $service_id, 'specialty_id' => (int) $specId];
                }
                $this->db->table('service_specialties')->insertBatch($dataToInsert);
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

    // Endpoint para calendario de salón (salon/reservas/calendario)
    public function calendarioSalon()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');

        if (!$start || !$end) {
            return $this->response->setJSON([]);
        }

        $start = date('Y-m-d', strtotime($start));
        $end = date('Y-m-d', strtotime($end));

        // Obtener reservas de salón en el rango de fechas
        $reservas = $this->db
            ->table('bookings b')
            ->select('
                b.booking_id,
                b.booking_date,
                b.start_time,
                b.end_time,
                b.status,
                b.notes,
                s.name as service_name,
                s.duration_minutes,
                staff_u.full_name as staff_name,
                staff_u.user_token as staff_token,
                client_u.full_name as client_name,
                client_u.phone,
                client_u.email
            ')
            ->join('services s', 's.service_id = b.service_id')
            ->join('users staff_u', 'staff_u.user_token = (SELECT user_token FROM staff WHERE staff_id = b.staff_id LIMIT 1)', 'left')
            ->join('users client_u', 'client_u.user_token = b.user_token', 'left')
            ->where('b.booking_date >=', $start)
            ->where('b.booking_date <=', $end)
            ->where('b.deleted_at IS NULL')
            ->orderBy('b.booking_date', 'ASC')
            ->orderBy('b.start_time', 'ASC')
            ->get()
            ->getResult();

        $eventos = [];
        foreach ($reservas as $r) {
            // Si no hay end_time, calcularla desde duration_minutes
            $endTime = $r->end_time;
            if (!$endTime && $r->start_time && $r->duration_minutes) {
                $endTime = date('H:i:s', strtotime($r->start_time . ' +' . $r->duration_minutes . ' minutes'));
            }

            // Color según estado
            $className = 'event-salon';
            if ($r->status === 'cancelada') {
                $className = 'event-salon-cancelado';
            } elseif ($r->status === 'confirmada') {
                $className = 'event-salon';
            } elseif ($r->status === 'pendiente') {
                $className = 'event-salon-pendiente';
            }

            $eventos[] = [
                'id' => "salon_{$r->booking_id}",
                'title' => "{$r->client_name} - {$r->service_name}",
                'start' => $r->booking_date . 'T' . $r->start_time,
                'end' => $r->booking_date . 'T' . $endTime,
                'className' => $className,
                'extendedProps' => [
                    'booking_id' => $r->booking_id,
                    'client_name' => $r->client_name,
                    'client_phone' => $r->phone,
                    'client_email' => $r->email,
                    'service_name' => $r->service_name,
                    'staff_name' => $r->staff_name ?: 'Por asignar',
                    'staff_token' => $r->staff_token,
                    'status' => $r->status,
                    'notes' => $r->notes,
                    'duration_minutes' => $r->duration_minutes
                ]
            ];
        }

        return $this->response->setJSON($eventos);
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

    public function especialidades()
    {
        $specialties = $this->db->table('specialties')
            ->where('deleted_at IS NULL')
            ->get()
            ->getResult();
        return $this->response->setJSON(['status' => true, 'data' => $specialties]);
    }

    public function especialidadesServicio($serviceId)
    {
        $specialties = $this->db->table('service_specialties ss')
            ->join('specialties s', 's.specialty_id = ss.specialty_id')
            ->where('ss.service_id', $serviceId)
            ->get()
            ->getResult();
        return $this->response->setJSON(['status' => true, 'data' => $specialties]);
    }

}