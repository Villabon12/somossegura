<?php

namespace App\Controllers\Salon;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Bookings extends BaseController
{
    protected BookingModel $bookingModel;
    protected \CodeIgniter\Database\BaseConnection $db;
    protected UserService $userService;
    private const ROLE_CLIENTE = 12;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->userService = new UserService();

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
            'title' => 'Agendar Citas - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'salon_agendar_cita',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_agendar', $data, 'dashboard');
    }
    public function citas()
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
            'title' => 'Mis Citas - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'salon_mis_citas',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_mis_citas', $data, 'dashboard');
    }
    public function cliente()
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
            'title' => 'Agendar Citas - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'salon_agendar_cliente',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_agendar_cliente', $data, 'dashboard');
    }

    public function misCitas()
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

        $userToken = $decoded->user_token;
        $esProfesional = false;

        // Verificar si es profesional (role_id = 8)
        $roles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($roles, 'role_id');

        $rolesVerTodas = [1, 6, 7, 11];
        $puedeVerTodas = count(array_intersect($roleIds, $rolesVerTodas)) > 0;
        $esProfesional = in_array(8, $roleIds);
        $esCliente = in_array(12, $roleIds);

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search.value') ?? '');
        $fechaFiltro = $this->request->getPost('fecha');
        $estadoFiltro = $this->request->getPost('estado');

        // Fecha actual para filtrar citas pasadas
        $hoy = date('Y-m-d');

        // Construir consulta
        $builder = $this->db->table('bookings b')
            ->select('b.booking_id, b.booking_date, b.start_time, b.status, b.notes, 
                  s.name as service_name, s.duration_minutes,
                  staff_u.full_name as staff_name,
                  client_u.full_name as client_name')
            ->join('services s', 's.service_id = b.service_id')
            ->join('users staff_u', 'staff_u.user_token = (SELECT user_token FROM staff WHERE staff_id = b.staff_id LIMIT 1)', 'left')
            ->join('users client_u', 'client_u.user_token = b.user_token', 'left')
            ->where('b.deleted_at IS NULL');

        if (!$puedeVerTodas) {
            $builder->where('b.booking_date >=', $hoy);
            if ($esProfesional) {
                // Profesional: ver citas asignadas a él
                $staffId = $this->getStaffIdByUserToken($userToken);
                $builder->where('b.staff_id', $staffId);
            } else {
                // Cliente: ver sus propias citas
                // No mostrar citas canceladas 
                $builder->where('b.status !=', 'cancelada');
                $builder->where('b.user_token', $userToken);
            }
        }

        // Aplicar filtros de fecha y estado (solo si puede ver todas o es profesional con acceso a filtros)
        if ($puedeVerTodas || $esProfesional) {
            if ($fechaFiltro) {
                $builder->where('b.booking_date', $fechaFiltro);
            }
            if ($estadoFiltro) {
                $builder->where('b.status', $estadoFiltro);
            }
        }

        // Búsqueda
        if (!empty($search)) {
            $builder->groupStart()
                ->like('s.name', $search)
                ->orLike('staff_u.full_name', $search)
                ->orLike('client_u.full_name', $search)
                ->groupEnd();
        }

        $total = $builder->countAllResults(false);
        $filtered = $builder->countAllResults(false);

        $results = $builder->orderBy('b.booking_date', 'DESC')
            ->orderBy('b.start_time', 'DESC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $results
        ]);
    }

    public function detalleCita($bookingId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sesión inválida.']);
        }

        $userToken = $decoded->user_token;
        $roles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($roles, 'role_id');
        $esProfesional = in_array(8, $roleIds);

        $cita = $this->db->table('bookings b')
            ->select('b.*, s.name as service_name, s.duration_minutes,
                  staff_u.full_name as staff_name,
                  client_u.full_name as client_name')
            ->join('services s', 's.service_id = b.service_id')
            ->join('users staff_u', 'staff_u.user_token = (SELECT user_token FROM staff WHERE staff_id = b.staff_id LIMIT 1)', 'left')
            ->join('users client_u', 'client_u.user_token = b.user_token', 'left')
            ->where('b.booking_id', $bookingId);

        if ($esProfesional) {
            $staffId = $this->getStaffIdByUserToken($userToken);
            $cita->where('b.staff_id', $staffId);
        } else {
            $cita->where('b.user_token', $userToken);
        }

        $cita = $cita->get()->getRow();

        if (!$cita) {
            return $this->response->setJSON(['status' => false, 'message' => 'Cita no encontrada.']);
        }

        return $this->response->setJSON(['status' => true, 'data' => $cita]);
    }

    public function cancelarCita()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sesión inválida.']);
        }

        $bookingId = $this->request->getPost('booking_id');
        $userToken = $decoded->user_token;

        if (!$bookingId) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID de cita requerido.']);
        }

        // Verificar que la cita pertenezca al usuario (cliente o staff)
        $cita = $this->db->table('bookings')
            ->select('user_token, staff_id, status')
            ->where('booking_id', $bookingId)
            ->get()
            ->getRow();

        if (!$cita) {
            return $this->response->setJSON(['status' => false, 'message' => 'Cita no encontrada.']);
        }

        // Verificar permisos
        $roles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($roles, 'role_id');
        $esProfesional = in_array(8, $roleIds);
        $esAdmin = in_array(1, $roleIds);        // Rol 1: Super Admin
        $esSupervisor = in_array(6, $roleIds);   // Rol 6: Admin Salon

        $puedeCancelar = false;
        // Roles con permisos ampliados
        if ($esAdmin || $esSupervisor) {
            $puedeCancelar = true;  // Pueden cancelar cualquier cita

        } elseif ($esProfesional) {
            // Profesional solo puede cancelar sus propias citas
            $staffId = $this->getStaffIdByUserToken($userToken);
            $puedeCancelar = ($cita->staff_id == $staffId);

            // Clientes solo pueden cancelar sus propias citas
        } else {
            $puedeCancelar = ($cita->user_token == $userToken);
        }

        if (!$puedeCancelar) {
            return $this->response->setJSON(['status' => false, 'message' => 'No tienes permiso para cancelar esta cita.']);
        }

        if ($cita->status !== 'pendiente') {
            return $this->response->setJSON(['status' => false, 'message' => 'Solo se pueden cancelar citas pendientes.']);
        }

        // Cancelar
        if ($this->db->table('bookings')->update(['status' => 'cancelada'], ['booking_id' => $bookingId])) {
            return $this->response->setJSON(['status' => true, 'message' => 'Cita cancelada exitosamente.']);
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Error al cancelar la cita.']);
    }

    public function reservarCita()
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

        // Aquí decides si el cliente lo elige o usas el token del JWT
        $clienteToken = $this->request->getPost('cliente_token') ?? $decoded->user_token;

        // Validar cliente (role_id = 12)
        $cliente = $this->db->table('users u')
            ->join('user_roles ur', 'ur.user_token = u.user_token AND ur.role_id = 12')
            ->where('u.user_token', $clienteToken)
            ->where('ur.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$cliente) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cliente no válido.'
            ]);
        }

        // Validar datos
        $rules = [
            'service_id' => 'required|integer',
            'staff_id' => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
            'start_time' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $serviceId = $this->request->getPost('service_id');
        $staffId = $this->request->getPost('staff_id');
        $bookingDate = $this->request->getPost('booking_date');
        $startTime = $this->request->getPost('start_time'); // formato H:i

        // 1. Obtener duración del servicio
        $service = $this->db->table('services')
            ->select('name, base_price, duration_minutes')
            ->where('service_id', $serviceId)
            ->where('category', 'salon') // asumiendo que tienes categorías
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$service) {
            return $this->response->setJSON(['status' => false, 'message' => 'Servicio no válido.']);
        }

        $endTime = date('H:i', strtotime($startTime . ' + ' . $service->duration_minutes . ' minutes'));

        // 2. Verificar que el staff exista y esté activo
        $staff = $this->db->table('staff')
            ->where('staff_id', $staffId)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$staff) {
            return $this->response->setJSON(['status' => false, 'message' => 'Profesional no disponible.']);
        }

        // 3. Verificar disponibilidad del staff en ese horario
        $overlapping = $this->db->table('bookings')
            ->where('staff_id', $staffId)
            ->where('booking_date', $bookingDate)
            ->where('status !=', 'cancelada')
            ->where('deleted_at IS NULL')
            ->groupStart()
            ->where("start_time < '{$endTime}'")
            ->where("end_time > '{$startTime}'")
            ->groupEnd()
            ->countAllResults() > 0;

        if ($overlapping) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'El profesional no está disponible en ese horario.'
            ]);
        }

        // 4. Verificar que el cliente no tenga otra cita en ese horario (opcional)
        $clienteOverlapping = $this->db->table('bookings')
            ->where('user_token', $clienteToken)
            ->where('booking_date', $bookingDate)
            ->where('status !=', 'cancelada')
            ->where('deleted_at IS NULL')
            ->groupStart()
            ->where("start_time < '{$endTime}'")
            ->where("end_time > '{$startTime}'")
            ->groupEnd()
            ->countAllResults() > 0;

        if ($clienteOverlapping) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Ya tienes una cita en ese horario.'
            ]);
        }

        // 5. Crear la cita
        $data = [
            'user_token' => $clienteToken,
            'staff_id' => $staffId,
            'service_id' => $serviceId,
            'booking_date' => $bookingDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => 'pendiente',
            'created_by_user_token' => $decoded->user_token,
            'sede_id' => 1,
        ];

        $this->db->transStart();
        $result = $this->db->table('bookings')->insert($data);
        $this->db->transComplete();

        if ($result && $this->db->transStatus()) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Cita agendada exitosamente.',
                'data' => [
                    'booking_id' => $this->db->insertID(),
                    'service' => $service->name,
                    'staff_id' => $staffId,
                    'date' => $bookingDate,
                    'time' => $startTime . ' - ' . $endTime
                ]
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al agendar la cita. Intente nuevamente.'
        ]);
    }

    public function buscarCliente()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $query = trim($this->request->getPost('query'));
        if (empty($query)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Ingresa un nombre o teléfono.'
            ]);
        }

        // Buscar cliente (solo con rol de cliente)
        $cliente = $this->db
            ->table('users u')
            ->select('u.user_token, u.full_name, u.phone')
            ->groupStart()
            ->like('u.phone', $query)
            ->orLike('u.full_name', $query)
            ->groupEnd()
            ->where('u.user_token IN (
            SELECT ur.user_token 
            FROM user_roles ur 
            WHERE ur.role_id = ' . self::ROLE_CLIENTE . ' 
            AND ur.deleted_at IS NULL
        )')
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$cliente) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cliente no encontrado.'
            ]);
        }


        return $this->response->setJSON([
            'status' => true,
            'cliente' => [
                'user_token' => $cliente->user_token,
                'full_name' => $cliente->full_name,
                'phone' => $cliente->phone
            ],
        ]);
    }

    public function serviciosDisponibles()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $servicios = $this->db->table('services')
            ->select('service_id, name, base_price, duration_minutes')
            ->where('category', 'salon')
            ->where('is_active', 1)
            ->where('deleted_at IS NULL')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $servicios]);
    }

    public function horariosDisponibles()
    {
        $staffId = $this->request->getPost('staff_id');
        $fecha = $this->request->getPost('fecha'); // Y-m-d
        $duration = (int) $this->request->getPost('duration_minutes');

        // Validar
        if (!$staffId || !$fecha || $duration <= 0) {
            return $this->response->setJSON(['status' => false, 'data' => []]);
        }

        // 1. Obtener horario laboral del staff (ajusta según tu lógica)
        $horarioInicio = '08:00';
        $horarioFin = '19:00';
        $intervalo = 30; // minutos entre slots

        // 2. Obtener citas existentes de ese staff en esa fecha
        $citasOcupadas = $this->db->table('bookings')
            ->select('start_time, end_time')
            ->where('staff_id', $staffId)
            ->where('booking_date', $fecha)
            ->where('status !=', 'cancelada')
            ->where('deleted_at IS NULL')
            ->get()
            ->getResultArray();

        // 3. Generar todos los slots posibles
        $slots = [];
        $inicio = new \DateTime($fecha . ' ' . $horarioInicio);
        $fin = new \DateTime($fecha . ' ' . $horarioFin);

        while ($inicio < $fin) {
            $slots[] = $inicio->format('H:i');
            $inicio->modify("+$intervalo minutes");
        }

        // 4. Filtrar slots que no entren en conflicto con citas existentes
        $slotsDisponibles = [];
        foreach ($slots as $slot) {
            $slotStart = new \DateTime($fecha . ' ' . $slot);
            $slotEnd = clone $slotStart;
            $slotEnd->modify("+$duration minutes");

            $disponible = true;
            foreach ($citasOcupadas as $cita) {
                $citaStart = new \DateTime($fecha . ' ' . $cita['start_time']);
                $citaEnd = new \DateTime($fecha . ' ' . $cita['end_time']);

                // Solapamiento: slot empieza antes que cita termina Y slot termina después que cita empieza
                if ($slotStart < $citaEnd && $slotEnd > $citaStart) {
                    $disponible = false;
                    break;
                }
            }

            if ($disponible && $slotEnd <= $fin) {
                $slotsDisponibles[] = $slot;
            }
        }

        return $this->response->setJSON(['status' => true, 'data' => $slotsDisponibles]);
    }

    public function profesionalesDisponibles()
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

        if (!$serviceId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Servicio no especificado.'
            ]);
        }

        // 1. Obtener especialidades requeridas por el servicio
        $specialtiesRequired = $this->db->table('service_specialties')
            ->select('specialty_id')
            ->where('service_id', $serviceId)
            ->get()
            ->getResultArray();

        $specialtyIds = array_column($specialtiesRequired, 'specialty_id');

        if (empty($specialtyIds)) {
            // Si el servicio no tiene especialidades asignadas, devolver vacío o todos
            return $this->response->setJSON(['status' => true, 'data' => []]);
        }

        // 2. Encontrar staff que tenga TODAS las especialidades requeridas
        $builder = $this->db->table('staff s')
            ->select('s.staff_id, u.full_name, u.user_token')
            ->join('users u', 'u.user_token = s.user_token')
            ->join('staff_specialties ss', 'ss.staff_id = s.staff_id')
            ->where('s.is_active', 1)
            ->where('u.deleted_at IS NULL')
            ->whereIn('ss.specialty_id', $specialtyIds)
            ->groupBy('s.staff_id')
            ->having('COUNT(ss.specialty_id) =', count($specialtyIds));

        $staffList = $builder->get()->getResult();

        return $this->response->setJSON([
            'status' => true,
            'data' => $staffList
        ]);
    }

    public function citasPendientes($clienteToken)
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

        // Validar que el token del cliente sea alfanumérico
        if (!ctype_alnum($clienteToken)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cliente no válido.'
            ]);
        }

        // Roles permitidos para ver citas ajenas (vendedores, admin)
        $userRoles = $this->userService->getUserRolesAndProfile($decoded->user_token);
        $roleIds = array_column($userRoles, 'role_id');
        $rolesPermitidos = [1, 6, 7, 11];
        if (!count(array_intersect($roleIds, $rolesPermitidos))) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No tienes permiso para ver estas citas.'
            ]);
        }

        // Obtener citas pendientes del cliente (hoy y futuras)
        $hoy = date('Y-m-d');
        $citas = $this->db->table('bookings b')
            ->select('b.booking_id, b.booking_date, b.start_time, s.name as service_name, staff_u.full_name as staff_name, s.base_price as service_price')
            ->join('services s', 's.service_id = b.service_id')
            ->join('staff st', 'st.staff_id = b.staff_id')
            ->join('users staff_u', 'staff_u.user_token = st.user_token')
            ->where('b.user_token', $clienteToken)
            ->where('b.status', 'pendiente')
            ->where('b.booking_date >=', $hoy)
            ->where('b.deleted_at', null)
            ->orderBy('b.booking_date', 'ASC')
            ->orderBy('b.start_time', 'ASC')
            ->get()
            ->getResult();

        return $this->response->setJSON([
            'status' => true,
            'data' => $citas
        ]);
    }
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