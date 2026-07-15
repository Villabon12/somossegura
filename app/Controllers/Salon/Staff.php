<?php

namespace App\Controllers\Salon;

use App\Controllers\BaseController;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use App\Models\StaffModel;
use Config\Database;

class Staff extends BaseController
{
    protected UserModel $userModel;
    protected UserRoleModel $userRoleModel;
    protected StaffModel $staffModel;
    protected $userService;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userRoleModel = new UserRoleModel();
        $this->staffModel = new StaffModel();
        $this->userService = new UserService();
        $this->db = Database::connect();
    }

    // === Vista principal: gestionar profesionales ===
    public function index()
    {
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
            'title' => 'Gestionar Profesionales - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'salon_gestionar_profesionales',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_gestionar_profesionales', $data, 'dashboard');
    }

    // === Listado AJAX (DataTables) ===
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

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search.value') ?? '');

        // Construir consulta
        $builder = $this->db->table('users u')
            ->select('u.user_token, u.full_name, u.phone, u.email, u.user, u.is_active, s.staff_id')
            ->join('user_roles ur', 'ur.user_token = u.user_token AND ur.role_id = 8') // rol salon_profesional
            ->join('staff s', 's.user_token = u.user_token')
            ->where('ur.deleted_at', null)
            ->where('u.deleted_at', null)
            ->where('s.deleted_at', null);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('u.full_name', $search)
                ->orLike('u.phone', $search)
                ->orLike('u.email', $search)
                ->orLike('u.user', $search)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $filtered = $builder->countAllResults(false);

        $results = $builder->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Obtener especialidades para cada staff
        $data = [];
        foreach ($results as $user) {
            // Obtener especialidades
            $specialties = $this->db->table('staff_specialties ss')
                ->select('sp.name')
                ->join('specialties sp', 'sp.specialty_id = ss.specialty_id')
                ->where('ss.staff_id', $user->staff_id ?? 0)
                ->get()
                ->getResult();

            $specialtiesList = array_column($specialties, 'name');
            $specialtiesStr = !empty($specialtiesList) ? implode(', ', $specialtiesList) : '—';

            $data[] = [
                'user_token' => $user->user_token,
                'full_name' => $user->full_name,
                'phone' => $user->phone,
                'email' => $user->email,
                'user' => $user->user,
                'specialties' => $specialtiesStr,
                'is_active' => $user->is_active,
                'DT_RowAttr' => [
                    'data-user-token' => $user->user_token,
                    'data-full-name' => $user->full_name,
                    'data-phone' => $user->phone,
                    'data-email' => $user->email,
                    'data-user' => $user->user,
                    'data-is-active' => $user->is_active ? 1 : 0,
                ]
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    // === Guardar (crear o actualizar) ===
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
        $isUpdate = !empty($userToken);

        // Validación
        $rules = [
            'full_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'user' => [
                'rules' => 'required|min_length[3]|max_length[50]|is_unique[users.user,user_token,' . ($isUpdate ? $userToken : '') . ']',
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'El usuario debe tener al menos 3 caracteres.',
                    'max_length' => 'El usuario no puede exceder los 50 caracteres.',
                    'is_unique' => 'Este nombre de usuario ya está en uso.'
                ]
            ],
            'phone' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'El celular es obligatorio.'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email,user_token,' . ($isUpdate ? $userToken : '') . ']',
                'errors' => [
                    'required' => 'El email es obligatorio.',
                    'valid_email' => 'Por favor ingresa un email válido.',
                    'is_unique' => 'Este email ya está registrado.'
                ]
            ],
            'is_active' => [
                'rules' => 'permit_empty|in_list[0,1]',
                'errors' => [
                    'in_list' => 'El estado no es válido.'
                ]
            ]
        ];


        if (!$isUpdate) {
            $rules['specialties'] = [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Selecciona al menos una especialidad.'
                ]
            ];
        }

        // Validar
        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Obtener los datos validados
        $data = $this->request->getPost(array_keys($rules));
        $this->db->transStart();
        try {
            if ($isUpdate) {
                // Actualizar usuario
                $updateData = [
                    'full_name' => $data['full_name'],
                    'user' => $data['user'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'is_active' => isset($data['is_active']) ? (bool) $data['is_active'] : true,
                ];
                if (!$this->userModel->update($userToken, $updateData)) {
                    throw new \Exception('Error al actualizar el usuario.');
                }

                // Actualizar especialidades
                $this->db->table('staff_specialties')
                    ->where('staff_id', $this->getStaffIdByUserToken($userToken))
                    ->delete();

            } else {
                // Crear usuario
                $newUserToken = bin2hex(random_bytes(16));
                $userData = [
                    'user_token' => $newUserToken,
                    'full_name' => $data['full_name'],
                    'user' => $data['user'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'is_active' => true,
                    'health_consent' => 1,
                ];
                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Error al crear el usuario.');
                }

                // Asignar rol salon_profesional (role_id = 8)
                if (
                    !$this->userRoleModel->insert([
                        'user_token' => $newUserToken,
                        'role_id' => 8,
                        'sede_id' => 1,
                    ])
                ) {
                    throw new \Exception('Error al asignar el rol.');
                }

                $staffData = [
                    'user_token' => $newUserToken,
                    'is_active' => true,
                    // specialty se puede omitir ya que se guarda en staff_specialties
                ];

                // Insertar usando el modelo y obtener el ID correctamente
                $staffId = $this->staffModel->insert($staffData);

                if (!$staffId) {
                    // Si falla, obtener los errores del modelo
                    $errors = $this->staffModel->errors();
                    log_message('error', 'StaffModel errors: ' . json_encode($errors));
                    throw new \Exception('Error al crear el perfil de staff. Validation: ' . json_encode($errors));
                }

                $userToken = $newUserToken;
            }

            // Guardar especialidades
            $specialties = $this->request->getPost('specialties');
            if ($specialties && is_array($specialties)) {
                $staffId = $this->getStaffIdByUserToken($userToken);
                $dataToInsert = [];
                foreach ($specialties as $specId) {
                    $dataToInsert[] = [
                        'staff_id' => $staffId,
                        'specialty_id' => (int) $specId
                    ];
                }
                $this->db->table('staff_specialties')->insertBatch($dataToInsert);
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }
            $this->db->transComplete();

            $message = $isUpdate ? 'Profesional actualizado exitosamente.' : 'Profesional creado exitosamente.';
            return $this->response->setJSON(['status' => true, 'message' => $message]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error en Staff::guardar - ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar el profesional. Intente nuevamente.'
            ]);
        }
    }

    // === Eliminar (soft delete) ===
    public function eliminar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Acceso no permitido.'
            ]);
        }

        $userToken = $this->request->getPost('user_token');
        if (empty($userToken)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ID de profesional requerido.'
            ]);
        }

        $this->db->transStart();
        try {
            // Soft delete en users
            if (!$this->userModel->delete($userToken)) {
                throw new \Exception('Error al eliminar el usuario.');
            }

            // Soft delete en staff
            $staffId = $this->getStaffIdByUserToken($userToken);
            if ($staffId && !$this->staffModel->delete($staffId)) {
                throw new \Exception('Error al eliminar el perfil de staff.');
            }

            $this->db->transComplete();
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Profesional desactivado exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error en Staff::eliminar - ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el profesional.'
            ]);
        }
    }

    // === Obtener especialidades de un staff (para edición) ===
    public function staffEspecialidades($userToken)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $staffId = $this->getStaffIdByUserToken($userToken);
        if (!$staffId) {
            return $this->response->setJSON(['status' => false, 'data' => []]);
        }

        $specialties = $this->db->table('staff_specialties ss')
            ->select('ss.specialty_id, s.name, s.description')
            ->join('specialties s', 's.specialty_id = ss.specialty_id')
            ->where('ss.staff_id', $staffId)
            ->get()
            ->getResult();

        return $this->response->setJSON(['status' => true, 'data' => $specialties]);
    }

    // === Helper: obtener staff_id desde user_token ===
    private function getStaffIdByUserToken(string $userToken): ?int
    {
        $staff = $this->db->table('staff')
            ->select('staff_id')
            ->where('user_token', $userToken)
            ->get()
            ->getRow();

        return $staff ? $staff->staff_id : null;
    }
}