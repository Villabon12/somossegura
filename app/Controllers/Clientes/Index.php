<?php

namespace App\Controllers\Clientes;

use App\Controllers\BaseController;
use App\Libraries\EmailService;
use App\Models\UserModel;
use App\Models\UserPackageBalanceModel;
use App\Models\UserRoleModel;
use App\Services\UserService;
use App\Services\WalletService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Index extends BaseController
{
    protected $userRoleModel;
    protected $userModel;
    protected $db;
    protected $userService;
    protected $userPackageBalanceModel;

    public function __construct()
    {
        $this->userRoleModel = new UserRoleModel();
        $this->userModel = new UserModel();
        $this->userService = new UserService();
        $this->userPackageBalanceModel = new UserPackageBalanceModel();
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
            'title' => 'Gestionar Clientes',
            'user_token' => $userToken,
            'body' => 'gestionar_cliente',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Cliente/view_gestionar_cliente', $data, 'dashboard');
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

        // Contar total SIN filtro (solo clientes)
        $total = (clone $this->userService->getBaseQuery())->countAllResults(false);

        // Contar total CON filtro
        $filtered = (clone $this->userService->getBaseQuery($search))->countAllResults(false);


        // Obtener resultados con paginación
        $results = $this->userService->getBaseQuery($search)
            ->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Añadir membresías
        $data = [];
        foreach ($results as $user) {
            $data[] = [
                'user_token' => $user->user_token,
                'full_name' => $user->full_name,
                'user' => $user->user,
                'phone' => $user->phone,
                'email' => $user->email,
                'eps' => $user->eps,
                'fecha_nacimiento' => $user->fecha_nacimiento,
                'is_active' => (bool) $user->is_active,
            ];
        }
        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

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

        $userToken = $this->request->getPost('user_token');

        // Determinar si es creación o actualización
        $isUpdate = !empty($userToken);

        // Validación de datos
        $rules = [
            'full_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre completo es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|max_length[255]|is_unique[users.email]',
                'errors' => [
                    'required' => 'El correo electrónico es obligatorio.',
                    'valid_email' => 'Por favor, ingresa un correo electrónico válido.',
                    'max_length' => 'El correo no puede exceder los 255 caracteres.',
                    'is_unique' => 'Este correo ya está registrado. Usa otro o inicia sesión.'
                ]
            ],
            'phone' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El número de celular es obligatorio.'
                ]
            ],
            'user' => [
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.user]',
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre de usuario no puede exceder los 50 caracteres.',
                    'is_unique' => 'Este nombre de usuario ya está en uso. Por favor, elige otro.'
                ]
            ],
            'eps' => [
                'rules' => 'permit_empty|string|max_length[100]', // opcional: añadí validación suave
                'errors' => [
                    'max_length' => 'El nombre de la EPS no puede exceder los 100 caracteres.'
                ]
            ],
            'fecha_nacimiento' => [
                'rules' => 'permit_empty'
            ]
        ];

        // Ajustar reglas si es una edición
        if ($isUpdate) {
            // Excluir al propio usuario en unicidad
            $rules['email']['rules'] = "required|valid_email|max_length[255]|is_unique[users.email,user_token,{$userToken}]";
            $rules['user']['rules'] = "required|min_length[3]|max_length[50]|is_unique[users.user,user_token,{$userToken}]";

            // Requerir user_token en edición
            $rules['user_token'] = [
                'rules' => 'required|alpha_numeric',
                'errors' => [
                    'required' => 'No se pudo identificar tu cuenta. Por favor, recarga la página.',
                    'alpha_numeric' => 'El identificador de tu cuenta no es válido.'
                ]
            ];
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
                    'email' => $data['email'],
                    'full_name' => $data['full_name'],
                    'phone' => $data['phone'],
                    'user' => $data['user'],
                    'eps' => $data['eps'],
                    'fecha_nacimiento' => $data['fecha_nacimiento']
                ];
                $response = $this->userModel->update($userToken, $updateData);
                if (!$response) {
                    throw new \Exception('Error al actualizar el usuario');
                }

                $message = 'Cliente actualizado exitosamente.';

            } else {
                // === CREAR ===
                $newUserToken = bin2hex(random_bytes(16));
                $securityCode = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);

                $userData = [
                    'user_token' => $newUserToken,
                    'email' => $data['email'],
                    'full_name' => $data['full_name'],
                    'phone' => $data['phone'],
                    'user' => $data['user'],
                    'security_code' => $securityCode,
                    'health_consent' => 1,
                    'is_active' => true,
                    'eps' => $data['eps'],
                    'fecha_nacimiento' => $data['fecha_nacimiento']
                ];

                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Error al insertar el usuario');
                }

                // Asignar rol de cliente
                if (
                    !$this->userRoleModel->insert([
                        'user_token' => $newUserToken,
                        'role_id' => 12,
                        'sede_id' => 1, // ajusta según tu lógica
                    ])
                ) {
                    throw new \Exception('Error al asignar el rol de cliente');
                }
                // En el controlador Index::guardar()
                $darCortesia = (bool) $this->request->getPost('cortesia'); // desde checkbox en el formulario

                // Después de crear el usuario:
                if ($darCortesia) {
                    $this->db->table('credit_balances')->insert([
                        'user_token' => $newUserToken,
                        'amount' => 0,
                        'reason' => 'clase_cortesia',
                        'sede_id' => 1,
                        'class_quota' => 1,
                        'is_redeemed' => false,
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                }
                // Crear balance de créditos inicial
                if (!WalletService::createForUser($newUserToken, 1)) {
                    throw new \Exception('Error al crear la billetera');
                }

                $html = view('Correos/view_bienvenida', [
                    'user_token' => $newUserToken,
                    'name' => $data['full_name'],
                    'codigo_seguridad' => $securityCode
                ]);

                $email = new EmailService();
                if (!$email->enviar($data['email'], 'Bienvenido a CasaMume', $html)) {
                    throw new \Exception('Error al enviar correo, revisa si existe');
                }
                ;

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
            log_message('error', 'Error en guardar cliente: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar el cliente. Intente nuevamente.'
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

        $userToken = $this->request->getPost('user_token');

        if (empty($userToken)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Token de usuario es requerido.'
            ]);
        }

        try {
            // Eliminar usuario (soft delete)
            $response = $this->userModel->delete($userToken);
            if (!$response) {
                throw new \Exception('Error al eliminar el usuario');
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Cliente eliminado exitosamente.'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error en eliminar cliente: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el cliente. Intente nuevamente.'
            ]);
        }
    }

    public function hoy()
    {
        $hoy = date('Y-m-d');
        $cantidad = $this->db->table('users')
            ->join('user_roles ur', 'users.user_token = ur.user_token')
            ->where('DATE(users.created_at)', $hoy)
            ->where('ur.role_id', 12) // solo clientes
            ->countAllResults();

        return $this->response->setJSON(['status' => true, 'cantidad' => $cantidad]);
    }

    public function listadoSelect()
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

        // Obtener todos los clientes activos
        $clientes = $this->db->table('users u')
            ->select('u.user_token, u.full_name, u.email, u.phone')
            ->join('user_roles ur', 'ur.user_token = u.user_token AND ur.role_id = 12')
            ->where('u.deleted_at IS NULL')
            ->where('ur.deleted_at IS NULL')
            ->where('u.is_active', 1)
            ->orderBy('u.full_name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => true,
            'clientes' => $clientes
        ]);
    }
}