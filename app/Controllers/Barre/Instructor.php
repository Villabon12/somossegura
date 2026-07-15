<?php

namespace App\Controllers\Barre;

use App\Controllers\BaseController;
use App\Libraries\EmailService;
use App\Models\ServiceModel;
use App\Models\StaffModel;
use App\Models\UserModel;
use App\Models\UserRoleModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Instructor extends BaseController
{
    protected $userService;
    protected $staffModel;
    protected $userModel;
    protected $userRoleModel;
    protected $serviceModel;
    protected $db;


    public function __construct()
    {
        $this->userService = new UserService();
        $this->staffModel = new StaffModel();
        $this->userModel = new UserModel();
        $this->userRoleModel = new UserRoleModel();
        $this->serviceModel = new ServiceModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Gestionar Instructores - Club Barre',
            'user_token' => $userToken,
            'body' => 'gestionar_instructores',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_gestionar_instructores', $data, 'dashboard');
    }
    public function clases()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Mis Clases Instructor - Club Barre',
            'user_token' => $userToken,
            'body' => 'clases_instructores',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_instructor_clases', $data, 'dashboard');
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

        // Construir consulta base
        $builder = $this->staffModel
            ->select('staff.staff_id, staff.user_token, u.full_name, u.email, u.phone, u.user, staff.is_active')
            ->join('users u', 'u.user_token = staff.user_token')
            ->where('staff.specialty', 'barre_instructor')
            ->where('staff.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL');

        // Contar total sin filtro
        $total = (clone $builder)->countAllResults(false);

        // Aplicar búsqueda si existe
        if (!empty($search)) {
            $builder->groupStart()
                ->like('u.full_name', $search)
                ->orLike('u.email', $search)
                ->orLike('u.phone', $search)
                ->orLike('u.user', $search)
                ->groupEnd();
        }

        $filtered = (clone $builder)->countAllResults(false);

        // Obtener resultados paginados
        $results = $builder
            ->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResultArray();

        // Formatear con horarios desde service_schedules (sin services)
        $data = [];
        foreach ($results as $row) {

            $data[] = [
                'user_token' => $row['user_token'],
                'staff_id' => $row['staff_id'],
                'full_name' => $row['full_name'],
                'phone' => $row['phone'],
                'email' => $row['email'],
                'user' => $row['user'],
                'is_active' => (bool) $row['is_active'],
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
            return $this->response->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $user_token = $this->request->getPost('user_token');
        $isUpdate = !empty($user_token);

        // Reglas de validación
        $rules = [
            'full_name' => [
                'rules' => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required' => 'El nombre completo es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 100 caracteres.'
                ]
            ],
            'user' => [
                'rules' => 'required|min_length[3]|max_length[50]|user_disponible[' . ($isUpdate ? $user_token : "") . ']',
                'errors' => [
                    'required' => 'El nombre de usuario es obligatorio.',
                    'min_length' => 'El nombre de usuario debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre de usuario no puede exceder los 50 caracteres.',
                    'alpha_numeric' => 'El nombre de usuario solo puede contener letras y números (sin espacios ni símbolos).',
                    'user_disponible' => 'Este usuario ya está asignado a otro usuario. Usa uno diferente.'
                ]
            ],
            'email' => [
                'rules' => "required|valid_email|max_length[100]|email_disponible[" . ($isUpdate ? $user_token : '') . "]",
                'errors' => [
                    'required' => 'El correo electrónico es obligatorio.',
                    'valid_email' => 'Por favor, ingresa un correo electrónico válido.',
                    'max_length' => 'El correo no puede exceder los 100 caracteres.',
                    'email_disponible' => 'Este correo ya está asignado a otro usuario. Usa uno diferente.'
                ]
            ],
            'phone' => [
                'rules' => 'required|min_length[10]|max_length[15]',
                'errors' => [
                    'required' => 'El número de teléfono es obligatorio.',
                    'min_length' => 'El número debe tener al menos 10 dígitos (incluye código de área si es necesario).',
                    'max_length' => 'El número no puede exceder los 15 dígitos.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $this->db->transStart();

        try {
            $postData = $this->request->getPost();

            if ($isUpdate) {
                $userData = [
                    'full_name' => $postData['full_name'],
                    'user' => $postData['user'],
                    'email' => $postData['email'],
                    'phone' => $postData['phone'],
                ];
                $this->userModel->update($user_token, $userData);
                $message = 'Instructor actualizado exitosamente.';

            } else {
                // Crear nuevo usuario
                $userToken = bin2hex(random_bytes(16));
                $securityCode = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6);
                $userData = [
                    'user_token' => $userToken,
                    'full_name' => $postData['full_name'],
                    'user' => $postData['user'],
                    'email' => $postData['email'],
                    'phone' => $postData['phone'],
                    'security_code' => $securityCode,
                    'is_active' => 1,
                ];

                if (!$this->userModel->insert($userData)) {
                    throw new \Exception('Error al insertar el usuario');
                }

                // Asignar rol de instructor
                if (
                    !$this->userRoleModel->insert([
                        'user_token' => $userToken,
                        'role_id' => 3,
                        'sede_id' => 1,
                    ])
                ) {
                    throw new \Exception('Error al asignar el rol de instructor');
                }

                // Crear registro en staff
                $this->staffModel->insert([
                    'user_token' => $userToken,
                    'specialty' => 'barre_instructor',
                    'is_active' => 1,
                ]);

                $html = view('Correos/view_bienvenida', [
                    'user_token' => $userToken,
                    'name' => $postData['full_name'],
                    'codigo_seguridad' => $securityCode
                ]);

                $email = new EmailService();
                if (!$email->enviar($postData['email'], 'Bienvenido a CasaMume', $html)) {
                    throw new \Exception('Error al enviar correo, revisa si existe');
                }
                ;

                $message = 'Instructor creado exitosamente.';
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }

            $this->db->transComplete();

            return $this->response->setJSON(['status' => true, 'message' => $message]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al guardar instructor: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al procesar la solicitud. Intente nuevamente.'
            ]);
        }
    }

    public function obtener()
    {
        if (!$this->request->isAJAX())
            return $this->response->setStatusCode(400);

        $user_token = $this->request->getPost('user_token');
        if (!$user_token) {
            return $this->response->setJSON(['status' => false, 'message' => 'Token requerido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $instructor = $this->staffModel
            ->select('s.staff_id, s.user_token, u.full_name, u.user, u.email, u.phone')
            ->join('users u', 'u.user_token = s.user_token')
            ->where('s.user_token', $user_token)
            ->where('s.specialty', 'barre_instructor')
            ->first();

        if (!$instructor) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no encontrado.']);
        }

        return $this->response->setJSON(['status' => true, 'data' => $instructor]);
    }

    public function eliminar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $user_token = $this->request->getPost('user_token');
        if (empty($user_token)) {
            return $this->response->setJSON(['status' => false, 'message' => 'Token de instructor requerido.']);
        }

        $staff = $this->staffModel->where('user_token', $user_token)->first();
        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no encontrado.']);
        }

        // Soft delete en staff
        $this->staffModel->delete($staff->staff_id);
        $this->userModel->delete($user_token);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Instructor eliminado exitosamente.'
        ]);
    }

    // =============== HORARIOS (service_schedules) ===============

    public function horarios()
    {
        if (!$this->request->isAJAX())
            return $this->response->setStatusCode(400);

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $user_token = $this->request->getPost('user_token');
        $staff = $this->staffModel->where('user_token', $user_token)->first();
        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no válido.']);
        }

        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('ss.schedule_id, ss.class_name, ss.class_date, ss.start_time, ss.end_time, ss.capacity')
            ->where('ss.instructor_id', $staff->staff_id)
            ->where('ss.is_active', 1)
            ->orderBy('ss.class_date', 'ASC')
            ->orderBy('ss.start_time', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $horarios]);
    }

    public function serviciosDisponibles()
    {
        if (!$this->request->isAJAX())
            return $this->response->setStatusCode(400);

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $servicios = $this->serviceModel
            ->where('category', 'barre')
            ->where('is_active', 1)
            ->findAll();

        return $this->response->setJSON(['status' => true, 'data' => $servicios]);
    }

    public function crearHorario()
    {
        if (!$this->request->isAJAX())
            return $this->response->setStatusCode(400);

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $rules = [
            'user_token' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No se pudo identificar al instructor. Por favor, inicia sesión nuevamente.'
                ]
            ],
            'class_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre de la clase es obligatorio.',
                    'min_length' => 'El nombre de la clase debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder los 150 caracteres.'
                ]
            ],
            'class_date' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Debes seleccionar una fecha.'
                ]
            ],
            'capacity' => [
                'rules' => 'required|integer|greater_than[0]|less_than[100]',
                'errors' => [
                    'required' => 'La capacidad de la clase es obligatoria.',
                    'integer' => 'La capacidad debe ser un número entero.',
                    'greater_than' => 'La capacidad debe ser al menos 1 persona.',
                    'less_than' => 'La capacidad no puede ser mayor a 99 personas.'
                ]
            ],
            'start_time' => [
                'rules' => 'required|regex_match[/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/]',
                'errors' => [
                    'required' => 'La hora de inicio es obligatoria.',
                    'regex_match' => 'La hora de inicio debe tener un formato válido (ej: 09:00 o 15:30).'
                ]
            ],
            'end_time' => [
                'rules' => 'required|regex_match[/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/]',
                'errors' => [
                    'required' => 'La hora de fin es obligatoria.',
                    'regex_match' => 'La hora de fin debe tener un formato válido (ej: 09:00 o 15:30).'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $user_token = $this->request->getPost('user_token');
        $staff = $this->staffModel->where('user_token', $user_token)->first();
        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no válido.']);
        }

        $start = $this->request->getPost('start_time');
        $end = $this->request->getPost('end_time');
        if (strtotime($start) >= strtotime($end)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La hora de inicio debe ser menor que la de fin.'
            ]);
        }

        $data = [
            'instructor_id' => $staff->staff_id,
            'class_name' => trim($this->request->getPost('class_name')),
            'class_date' => $this->request->getPost('class_date'),
            'start_time' => $start,
            'end_time' => $end,
            'capacity' => (int) $this->request->getPost('capacity'),
            'is_active' => 1,
        ];

        $result = $this->db->table('service_schedules')->insert($data);

        if ($result) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Horario asignado exitosamente.'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al asignar el horario.'
        ]);
    }

    public function eliminarHorario()
    {
        if (!$this->request->isAJAX())
            return $this->response->setStatusCode(400);

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $schedule_id = $this->request->getPost('schedule_id');
        if (!is_numeric($schedule_id)) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID de horario inválido.']);
        }

        // Desactivar (soft delete lógico con is_active = 0)
        $result = $this->db->table('service_schedules')
            ->where('schedule_id', $schedule_id)
            ->update(['is_active' => 0]);

        if ($result !== false) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Horario eliminado.'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al eliminar el horario.'
        ]);
    }

    public function misClases()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $instructorToken = $decoded->user_token;
        $hoy = date('Y-m-d');
        $fin = date('Y-m-d', strtotime('+7 days'));

        // Obtener staff_id del instructor
        $staff = $this->staffModel
            ->where('user_token', $instructorToken)
            ->first();
        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no encontrado.']);
        }

        // Obtener sus horarios activos DENTRO del rango de fechas
        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('ss.schedule_id, ss.class_name, ss.class_date, ss.start_time, ss.end_time, ss.capacity')
            ->where('ss.instructor_id', $staff->staff_id)
            ->where('ss.is_active', 1)
            ->where('ss.class_date >=', $hoy)
            ->where('ss.class_date <=', $fin)
            ->get()
            ->getResult();

        $clases = [];
        foreach ($horarios as $h) {
            $fecha = $h->class_date;
            $fechaObj = new \DateTime($fecha);

            $clases[] = [
                'schedule_id' => $h->schedule_id,
                'class_name' => $h->class_name,
                'fecha' => $fecha,
                'fecha_format' => $fechaObj->format('l, j M'), // ej: "Lunes, 26 Nov"
                'start_time' => $h->start_time,
                'end_time' => $h->end_time,
                'capacidad' => $h->capacity,
            ];
        }

        // Ordenar por fecha y hora
        usort($clases, function ($a, $b) {
            return strcmp($a['fecha'], $b['fecha']) ?: strcmp($a['start_time'], $b['start_time']);
        });

        return $this->response->setJSON(['status' => true, 'data' => $clases]);
    }

    public function asistentes()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $instructorToken = $decoded->user_token;
        $scheduleId = (int) $this->request->getGet('schedule_id');
        $fecha = $this->request->getGet('fecha');

        if (!$scheduleId || !$fecha) {
            return $this->response->setJSON(['status' => false, 'message' => 'Datos incompletos.']);
        }

        // Verificar que el horario pertenezca al instructor
        $staff = $this->staffModel
            ->where('user_token', $instructorToken)
            ->first();

        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Instructor no válido.']);
        }

        $horario = $this->db
            ->table('service_schedules')
            ->where('schedule_id', $scheduleId)
            ->where('instructor_id', $staff->staff_id)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$horario) {
            return $this->response->setJSON(['status' => false, 'message' => 'Clase no encontrada.']);
        }

        // Obtener asistentes
        $asistentes = $this->db
            ->table('bookings b')
            ->select('u.full_name, u.phone, b.status, b.booking_id')
            ->join('users u', 'u.user_token = b.user_token')
            ->where('b.schedule_id', $scheduleId)
            ->where('b.booking_date', $fecha)
            ->where('b.deleted_at IS NULL')
            ->where('b.status !=', 'cancelada') // excluir cancelaciones a tiempo
            ->orderBy('u.full_name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status' => true,
            'data' => $asistentes
        ]);
    }
}