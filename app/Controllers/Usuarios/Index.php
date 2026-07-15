<?php

namespace App\Controllers\Usuarios;

use App\Controllers\BaseController;
use App\Libraries\EmailService;
use App\Models\UserModel;
use App\Models\UserPackageBalanceModel;
use App\Models\UserRoleModel;
use App\Models\StaffModel;
use App\Services\UserService;
use App\Services\WalletService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Index extends BaseController
{
    protected $userRoleModel;
    protected $staffModel; 
    protected $userModel;
    protected $db;
    protected $userService;
    protected $userPackageBalanceModel;

    public function __construct()
    {
        $this->userRoleModel = new UserRoleModel();
        $this->staffModel = new StaffModel();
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
            'title' => 'Gestionar Usuarios',
            'user_token' => $userToken,
            'body' => 'gestionar_usuario',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Usuario/view_gestionar_usuario', $data, 'dashboard');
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

        // Contar total SIN filtro 
        $total = (clone $this->userService->getBaseQueryUsuarios())->countAllResults(false);

        // Contar total CON filtro
        $filtered = (clone $this->userService->getBaseQueryUsuarios($search))->countAllResults(false);


        // Obtener resultados con paginación
        $results = $this->userService->getBaseQueryUsuarios($search)
            ->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        $data = [];
        foreach ($results as $user) {
            $roleName = null;
            $userRoles = $this->userRoleModel
                ->join('roles r', 'r.role_id = user_roles.role_id')
                ->where('user_token', $user->user_token)
                ->where('user_roles.deleted_at', null)
                ->select('r.name, r.role_id')
                ->first();

            if ($userRoles) {
                $roleName = $userRoles->name;
            }
            $data[] = [
                'user_token' => $user->user_token,
                'full_name' => $user->full_name,
                'user' => $user->user,
                'phone' => $user->phone,
                'email' => $user->email,
                'is_active' => (bool) $user->is_active,
                'rol' => $roleName,
                'role_id' => $roleName ? $userRoles->role_id : null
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
            'role_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'El rol de usuario es obligatorio.',
                    'integer' => 'El rol de usuario debe ser un número válido.'
                ]
            ],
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
                    'role_id' => $data['role_id']
                ];
                $response = $this->userModel->update($userToken, $updateData);
                if (!$response) {
                    throw new \Exception('Error al actualizar el usuario');
                }

                $message = 'Usuario actualizado exitosamente.';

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
                ];

                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Error al insertar el usuario');
                }

                // Asignar rol 
                if (
                    !$this->userRoleModel->insert([
                        'user_token' => $newUserToken,
                        'role_id' => $data['role_id'],
                        'sede_id' => 1, // ajusta según tu lógica
                    ])
                ) {
                    throw new \Exception('Error al asignar el rol');
                }

                switch ($data['role_id']) {
                    case 3: //Instructor
                        // Crear registro en staff
                        $this->staffModel->insert([
                            'user_token' => $newUserToken,
                            'specialty' => 'barre_instructor',
                            'is_active' => 1,
                        ]);
                        break;
                    case 8: //Salon
                        // Crear registro en staff
                        $this->staffModel->insert([
                            'user_token' => $newUserToken,
                            'specialty' => 'salon_professional',
                            'is_active' => 1,
                        ]);
                        break;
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

                $message = 'Usuario creado exitosamente.';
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
            log_message('error', 'Error en guardar usuario: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar el usuario. Intente nuevamente.'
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
                'message' => 'Usuario eliminado exitosamente.'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error en eliminar usuario: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el usuario. Intente nuevamente.'
            ]);
        }
    }

    public function obtenerRolesDisponibles()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        // Validar sesión JWT (opcional pero recomendado)
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        // Instanciar modelo de roles
        $roleModel = new \App\Models\RoleModel();

        // Excluir Cliente (id=12)
        $roles = $roleModel
            ->where('role_id !=', 12)
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'roles' => $roles
        ]);
    }
}