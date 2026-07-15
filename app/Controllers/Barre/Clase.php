<?php

namespace App\Controllers\Barre;

use App\Controllers\BaseController;
use App\Libraries\EmailService;
use App\Models\ServiceScheduleModel;
use App\Models\StaffModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Clase extends BaseController
{
    protected \CodeIgniter\Database\BaseConnection $db;
    protected $userService;
    protected $scheduleModel;
    protected $staffModel;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->scheduleModel = new ServiceScheduleModel();
        $this->staffModel = new StaffModel();

        $this->db = \Config\Database::connect();
    }

    // Vista principal con FullCalendar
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
            'title' => 'Mis Clases - Club Barre',
            'user_token' => $userToken,
            'body' => 'cliente_clases',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_cliente_clases', $data, 'dashboard');
    }

    public function gestionar()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            throw new PageNotFoundException('Acceso no autorizado.');
        }

        $userToken = $decoded->user_token;
        $userRoles = $this->userService->getUserRolesAndProfile($userToken);
        $roleIds = array_column($userRoles, 'role_id');

        $data = [
            'title' => 'Gestionar Clases',
            'user_token' => $userToken,
            'body' => 'gestionar_clases',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_gestionar_clases', $data, 'dashboard');
    }

    // Listar clases (para DataTable)
    public function listado()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search')['value'] ?? '');

        // Subconsulta para contar reservas activas por schedule_id
        $reservasSubquery = $this->db->table('bookings b')
            ->select('b.schedule_id, COUNT(b.booking_id) as ocupados')
            ->where('b.status !=', 'cancelada')
            ->where('b.deleted_at')
            ->groupBy('b.schedule_id');

        // Convertir a subquery SQL
        $reservasSQL = $reservasSubquery->getCompiledSelect();

        // Consulta principal
        $builder = $this->db->table('service_schedules ss')
            ->select("
            ss.schedule_id,
            ss.class_name,
            ss.class_date,
            ss.start_time,
            ss.end_time,
            ss.capacity,
            ss.is_private,
            u.full_name as instructor_name,
            COALESCE(r.ocupados, 0) as ocupados
        ")
            ->join('staff st', 'st.staff_id = ss.instructor_id', 'left')
            ->join('users u', 'u.user_token = st.user_token', 'left')
            ->join("($reservasSQL) r", 'r.schedule_id = ss.schedule_id', 'left')
            ->where('ss.deleted_at IS NULL')
            ->where('st.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL');

        if ($search) {
            $builder->groupStart()
                ->like('ss.class_name', $search)
                ->orLike('u.full_name', $search)
                ->groupEnd();
        }

        // Conteo total (sin filtros)
        $total = $this->db->table('service_schedules')->countAllResults();

        // Conteo filtrado
        $filteredQuery = clone $builder;
        $filtered = (int) $this->db->table('service_schedules ss')
            ->select('COUNT(*) as total')
            ->join('staff st', 'st.staff_id = ss.instructor_id', 'left')
            ->join('users u', 'u.user_token = st.user_token', 'left')
            ->groupStart()
            ->like('ss.class_name', $search)
            ->orLike('u.full_name', $search)
            ->groupEnd()
            ->where('ss.deleted_at IS NULL')
            ->where('st.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRow()
            ->total;

        // Resultados paginados
        $results = (clone $builder)
            ->orderBy('ss.class_date', 'DESC')
            ->orderBy('ss.start_time', 'DESC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        $data = [];
        foreach ($results as $row) {
            $data[] = [
                'schedule_id' => $row->schedule_id,
                'class_name' => $row->class_name,
                'class_date' => $row->class_date,
                'start_time' => $row->start_time,
                'end_time' => $row->end_time,
                'instructor_name' => $row->instructor_name ?? 'Sin asignar',
                'capacidad' => (int) $row->capacity,
                'ocupados' => (int) $row->ocupados,
                'is_private' => (int) $row->is_private,
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    public function detalle($id = null)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        if (!$id || !ctype_digit((string) $id) || (int) $id <= 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ID inválido'
            ]);
        }

        // Usar el mismo modelo que en listado
        $clase = $this->scheduleModel->find($id);

        if (!$clase) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Clase no encontrada o eliminada'
            ]);
        }

        // Si necesitas el nombre del instructor, haz un join ligero
        $claseCompleta = $this->scheduleModel
            ->select('service_schedules.*, u.full_name as instructor_name')
            ->join('staff st', 'st.staff_id = service_schedules.instructor_id', 'left')
            ->join('users u', 'u.user_token = st.user_token', 'left')
            ->where('service_schedules.schedule_id', $id)
            ->where('st.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$claseCompleta) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al cargar los datos del instructor'
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $claseCompleta
        ]);
    }

    // Obtener instructores para el select
    public function instructores()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $instructores = $this->staffModel->asArray()
            ->select('staff.staff_id, u.full_name')
            ->join('users u', 'u.user_token = staff.user_token')
            ->where('staff.specialty', 'barre_instructor')
            ->where('staff.is_active', 1)
            ->where('staff.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL')
            ->findAll();

        return $this->response->setJSON([
            'status' => true,
            'instructores' => $instructores
        ]);
    }

    // Guardar clase (crear o editar)
    public function guardar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $rules = [
            'class_name' => 'required|min_length[3]|max_length[100]',
            'class_date' => 'required|valid_date',
            'start_time' => 'required',
            'end_time' => 'required',
            'instructor_id' => 'required|integer',
            'capacity' => 'required|integer|greater_than[0]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = [
            'class_name' => $this->request->getPost('class_name'),
            'class_date' => $this->request->getPost('class_date'),
            'start_time' => $this->request->getPost('start_time'),
            'end_time' => $this->request->getPost('end_time'),
            'instructor_id' => (int) $this->request->getPost('instructor_id'),
            'capacity' => (int) $this->request->getPost('capacity') ?: 14,
        ];

        $scheduleId = $this->request->getPost('schedule_id');
        $correo = $this->db->table('users u')
            ->select('u.email')
            ->join('staff st', 'st.user_token = u.user_token')
            ->where('st.staff_id', $data['instructor_id'])
            ->get()->getRow();
        if ($scheduleId) {
            // Actualizar
            $html = view('Correos/view_notificacion_agendar', [
                'razon' => 'Acaban de actualizar',
                'name' => $data['class_name'],
                'fecha' => $data['class_date'] . ' Hora: ' . $data['start_time']
            ]);

            // $email = new EmailService();
            // if (!$email->enviar($correo->email, 'Recordatorio [Casa Mume]', $html)) {
            //     throw new \Exception('Error al enviar correo, revisa si existe');
            // };
            $this->scheduleModel->update($scheduleId, $data);
            $message = 'Clase actualizada exitosamente.';
        } else {
            // Crear
            $html = view('Correos/view_notificacion_agendar', [
                'razon' => 'Te acaban de agendar una nueva clase',
                'name' => $data['class_name'],
                'fecha' => $data['class_date'] . ' Hora: ' . $data['start_time']
            ]);

            // $email = new EmailService();
            // if (!$email->enviar($correo->email, 'Recordatorio [Casa Mume]', $html)) {
            //     throw new \Exception('Error al enviar correo, revisa si existe');
            // };
            $this->scheduleModel->insert($data);
            $message = 'Clase creada exitosamente.';
        }

        return $this->response->setJSON(['status' => true, 'message' => $message]);
    }

    // Eliminar clase (soft-delete)
    public function eliminar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $scheduleId = $this->request->getPost('schedule_id');
        if (!$scheduleId) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID de clase requerido.']);
        }

        $this->scheduleModel->delete($scheduleId);

        return $this->response->setJSON(['status' => true, 'message' => 'Clase eliminada exitosamente.']);
    }

    // Endpoint para FullCalendar: devuelve horarios disponibles + reservas
    public function disponibles()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $userToken = $decoded->user_token;

        // Rango de fechas que pide FullCalendar
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');
        if (!$start || !$end) {
            return $this->response->setJSON([]);
        }
        $startClean = substr($start, 0, 10);
        $endClean = substr($end, 0, 10);

        // 1. Obtener horarios programados DENTRO del rango de fechas
        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('
            ss.schedule_id,
            ss.instructor_id,
            ss.class_name,
            ss.class_date, 
            ss.start_time,
            ss.end_time,
            ss.capacity,
            u.full_name as instructor_name
        ')
            ->join('staff st', 'st.staff_id = ss.instructor_id')
            ->join('users u', 'u.user_token = st.user_token')
            ->where('ss.is_active', 1)
            ->where('ss.deleted_at IS NULL')
            ->where('st.deleted_at IS NULL')
            ->where('u.deleted_at IS NULL')
            ->groupStart()
            ->where('ss.is_private', 0) // Clases públicas
            ->orGroupStart()
            ->where('ss.is_private', 1)
            ->where('ss.assigned_client_token', $userToken) // Solo las SUYAS
            ->groupEnd()
            ->groupEnd()
            ->where('ss.class_date >=', $startClean)
            ->where('ss.class_date <=', $endClean)
            ->get()
            ->getResult();

        // 2. Obtener reservas del cliente en ese rango
        $reservas = $this->db
            ->table('bookings b')
            ->select('b.booking_date, b.start_time, b.schedule_id, b.status, b.booking_id')
            ->where('b.user_token', $userToken)
            ->where('b.booking_date >=', $startClean)
            ->where('b.booking_date <=', $endClean)
            ->where('b.status !=', 'cancelada')
            ->where('b.deleted_at')
            ->get()
            ->getResult();

        // Mapa de reservas del usuario
        $reservasMap = [];
        foreach ($reservas as $r) {
            $key = $r->booking_date . '|' . $r->start_time . '|' . $r->schedule_id;
            $reservasMap[$key] = [
                'status' => $r->status,
                'booking_id' => $r->booking_id
            ];
        }

        // Contar reservas activas por clase (para capacidad)
        $reservasActivas = [];
        $reservasTodas = $this->db
            ->table('bookings b')
            ->select('b.booking_date, b.start_time, b.schedule_id, b.status')
            ->where('b.booking_date >=', $startClean)
            ->where('b.booking_date <=', $endClean)
            ->where('b.deleted_at')
            ->where('b.status !=', 'cancelada')
            ->get()
            ->getResult();

        foreach ($reservasTodas as $r) {
            $key = $r->booking_date . '|' . $r->start_time . '|' . $r->schedule_id;
            $reservasActivas[$key] = ($reservasActivas[$key] ?? 0) + 1;
        }

        // Generar eventos directamente desde los horarios (sin bucle de días)
        $eventos = [];
        foreach ($horarios as $h) {
            $fechaStr = $h->class_date; // Ya es la fecha fija
            $startDateTime = $fechaStr . ' ' . $h->start_time;
            $endDateTime = $fechaStr . ' ' . $h->end_time;

            $key = $fechaStr . '|' . $h->start_time . '|' . $h->schedule_id;

            $estaReservada = isset($reservasMap[$key]);
            $bookingId = $estaReservada ? $reservasMap[$key]['booking_id'] : null;
            $reservasCount = $reservasActivas[$key] ?? 0;
            $capacidad = (int) $h->capacity;
            $disponible = $reservasCount < $capacidad;

            // Estilos
            if ($estaReservada) {
                $bg = '#ffc107';
                $border = '#e0a800';
            } elseif (!$disponible) {
                $bg = '#6c757d';
                $border = '#5a6268';
            } else {
                $bg = '#0d6efd';
                $border = '#0d6efd';
            }

            $eventos[] = [
                'id' => $h->schedule_id,
                'title' => $h->class_name . ' - ' . $h->instructor_name . ' (' . $reservasCount . '/' . $capacidad . ')',
                'start' => $startDateTime,
                'end' => $endDateTime,
                'backgroundColor' => $bg,
                'borderColor' => $border,
                'textColor' => '#ffffff',
                'extendedProps' => [
                    'instructor_id' => $h->instructor_id,
                    'isReserved' => $estaReservada,
                    'isFull' => !$disponible,
                    'capacity' => $capacidad,
                    'bookedCount' => $reservasCount,
                    'booking_id' => $bookingId,
                ]
            ];
        }

        return $this->response->setJSON($eventos);
    }

    // Reservar una clase
    public function reservar()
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

        $clienteToken = $this->request->getPost('cliente_token');

        if ($clienteToken) {
            // Validar cliente
            $cliente = $this->db->table('users u')
                ->join('user_roles ur', 'ur.user_token = u.user_token AND ur.role_id = 12')
                ->where('u.user_token', $clienteToken)
                ->where('ur.deleted_at')
                ->where('u.deleted_at')
                ->get()
                ->getRow();

            if (!$cliente) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Cliente no válido.'
                ]);
            }
            $userToken = $clienteToken;
        } else {
            $userToken = $decoded->user_token;
        }

        $rules = [
            'schedule_id' => 'required|integer',
            'booking_date' => 'required|valid_date[Y-m-d]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $scheduleId = $this->request->getPost('schedule_id');
        $bookingDate = $this->request->getPost('booking_date');

        // Validar que el horario exista y obtener datos
        $schedule = $this->db
            ->table('service_schedules')
            ->select('instructor_id, class_name, start_time, end_time, capacity, class_date')
            ->where('schedule_id', $scheduleId)
            ->where('is_active', 1)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$schedule) {
            return $this->response->setJSON(['status' => false, 'message' => 'Horario no válido.']);
        }

        // Validar que el usuario no tenga ya una reserva en esa fecha/hora
        $existe = $this->db
            ->table('bookings')
            ->where('user_token', $userToken)
            ->where('schedule_id', $scheduleId)
            ->where('booking_date', $bookingDate)
            ->where('status !=', 'cancelada')
            ->where('deleted_at')
            ->countAllResults() > 0;

        if ($existe) {
            return $this->response->setJSON(['status' => false, 'message' => 'Ya tienes una reserva en ese horario.']);
        }

        // Contar reservas ACTIVAS en esa clase específica (fecha + hora + schedule_id)
        $reservasCount = $this->db
            ->table('bookings')
            ->where('schedule_id', $scheduleId)
            ->where('booking_date', $bookingDate)
            ->where('start_time', $schedule->start_time)
            ->where('status !=', 'cancelada')
            ->where('deleted_at')
            ->countAllResults();

        $capacidad = (int) $schedule->capacity;
        if ($reservasCount >= $capacidad) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Lo sentimos, esta clase ya está llena.'
            ]);
        }

        $totalComprado = $this->db->table('credit_balances')
            ->select('COALESCE(SUM(class_quota), 0) as total')
            ->where('user_token', $userToken)
            ->where('is_redeemed', 0)
            ->where('is_cancelled', 0)
            ->where('deleted_at')
            ->get()
            ->getRow()
            ->total ?? 0;

        $totalUsado = $this->db->table('bookings')
            ->where('user_token', $userToken)
            ->where('status !=', 'cancelada')
            ->where('deleted_at')
            ->countAllResults();

        $saldoDisponible = (int) $totalComprado - (int) $totalUsado;

        if ($saldoDisponible <= 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No tienes clases disponibles en tu paquete. Compra un nuevo paquete para reservar.'
            ]);
        }

        // Crear reserva (sin service_id, con class_name opcional)
        $data = [
            'user_token' => $userToken,
            'staff_id' => $schedule->instructor_id,
            'schedule_id' => $scheduleId,           // ← IMPORTANTE: vincular al horario
            'booking_date' => $bookingDate,
            'start_time' => $schedule->start_time,
            'end_time' => $schedule->end_time,
            'status' => 'pendiente',
            'created_by_user_token' => $userToken,
            'sede_id' => 1,
        ];

        // (Opcional) Usar transacción para mayor seguridad
        $this->db->transStart();
        $result = $this->db->table('bookings')->insert($data);
        $this->db->transComplete();

        if ($result && $this->db->transStatus()) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Clase reservada exitosamente. Pronto recibirás confirmación.'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al reservar. Intente nuevamente.'
        ]);
    }

    public function proximas()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $userToken = $decoded->user_token;

        // Rango: hoy hasta +7 días
        $hoy = date('Y-m-d');
        $fin = date('Y-m-d', strtotime('+4 days'));

        // 1. Obtener horarios activos DENTRO del rango de fechas
        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('ss.schedule_id, ss.class_name, ss.class_date, ss.start_time, ss.end_time, ss.capacity, u.full_name as instructor_name')
            ->join('staff st', 'st.staff_id = ss.instructor_id')
            ->join('users u', 'u.user_token = st.user_token')
            ->where('ss.is_active', 1)
            ->where('ss.deleted_at')
            ->where('st.deleted_at')
            ->where('u.deleted_at')
            ->where('is_private', 0)
            ->where('ss.class_date >=', $hoy)
            ->where('ss.class_date <=', $fin)
            ->get()
            ->getResult();

        // 2. Obtener reservas del usuario en ese rango
        $reservasUsuario = $this->db
            ->table('bookings')
            ->select('schedule_id, booking_date, booking_id')
            ->where('user_token', $userToken)
            ->where('booking_date >=', $hoy)
            ->where('booking_date <=', $fin)
            ->where('deleted_at')
            ->where('status !=', 'cancelada')
            ->get()
            ->getResult();

        $reservasMap = [];
        foreach ($reservasUsuario as $r) {
            $reservasMap[$r->schedule_id . '|' . $r->booking_date] = $r->booking_id;
        }

        // 3. Contar reservas activas por clase (schedule_id + booking_date)
        $reservasActivas = $this->db
            ->table('bookings')
            ->select('schedule_id, booking_date, COUNT(*) as count')
            ->where('booking_date >=', $hoy)
            ->where('booking_date <=', $fin)
            ->where('status !=', 'cancelada') // ← corregido: "cancelada", no "cancelado"
            ->where('deleted_at')
            ->groupBy('schedule_id, booking_date')
            ->get()
            ->getResult();

        $conteoMap = [];
        foreach ($reservasActivas as $r) {
            $conteoMap[$r->schedule_id . '|' . $r->booking_date] = (int) $r->count;
        }

        // 4. Generar lista de clases
        $clases = [];
        foreach ($horarios as $h) {
            $fecha = $h->class_date;
            $key = $h->schedule_id . '|' . $fecha;

            $reservado = isset($reservasMap[$key]);
            $ocupados = $conteoMap[$key] ?? 0;
            $disponible = $ocupados < $h->capacity;

            // Obtener nombre del día de la semana en español (opcional)
            $diaSemana = ucfirst(strftime('%A', strtotime($fecha)));

            $clases[] = [
                'schedule_id' => $h->schedule_id,
                'booking_id' => $reservado ? $reservasMap[$key] : null,
                'class_name' => $h->class_name,
                'instructor' => $h->instructor_name,
                'fecha' => $fecha,
                'dia_semana' => $diaSemana, // ej: "Lunes", "Martes"
                'start_time' => $h->start_time,
                'end_time' => $h->end_time,
                'ocupados' => $ocupados,
                'capacidad' => $h->capacity,
                'disponible' => $disponible,
                'reservado' => $reservado,
            ];
        }

        // Ordenar por fecha y hora
        usort($clases, function ($a, $b) {
            $diff = strcmp($a['fecha'], $b['fecha']);
            if ($diff === 0) {
                return strcmp($a['start_time'], $b['start_time']);
            }
            return $diff;
        });

        return $this->response->setJSON([
            'status' => true,
            'data' => $clases
        ]);
    }
    public function misClases()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $userToken = $decoded->user_token;

        // Rango: hoy hasta +15 días (puedes ajustarlo si lo deseas)
        $hoy = date('Y-m-d');
        $fin = date('Y-m-d', strtotime('+15 days'));

        // 1. Obtener SOLO las reservas del usuario en ese rango (activas y no canceladas)
        $reservasUsuario = $this->db
            ->table('bookings b')
            ->select('b.schedule_id, b.booking_date, b.booking_id')
            ->where('b.user_token', $userToken)
            ->where('b.booking_date >=', $hoy)
            ->where('b.booking_date <=', $fin)
            ->where('b.deleted_at')
            ->where('b.status !=', 'cancelada')
            ->get()
            ->getResult();

        if (empty($reservasUsuario)) {
            return $this->response->setJSON([
                'status' => true,
                'data' => []
            ]);
        }

        // Extraer pares únicos (schedule_id, booking_date) para usar en la consulta
        $condiciones = [];
        foreach ($reservasUsuario as $r) {
            $condiciones[] = "(ss.schedule_id = {$this->db->escape($r->schedule_id)} AND ss.class_date = {$this->db->escape($r->booking_date)})";
        }

        // 2. Obtener los detalles de los horarios correspondientes a esas reservas
        $clauses = implode(' OR ', $condiciones);
        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('ss.schedule_id, ss.class_name, ss.class_date, ss.start_time, ss.end_time, ss.capacity, u.full_name as instructor_name')
            ->join('staff st', 'st.staff_id = ss.instructor_id')
            ->join('users u', 'u.user_token = st.user_token')
            ->where("($clauses)")
            ->where('ss.is_active', 1)
            ->get()
            ->getResult();

        // Crear un mapa rápido para acceder a los horarios por clave
        $horarioMap = [];
        foreach ($horarios as $h) {
            $horarioMap[$h->schedule_id . '|' . $h->class_date] = $h;
        }

        // 3. Contar ocupación total por clase (schedule_id + class_date) para mostrar capacidad
        $reservasActivas = $this->db
            ->table('bookings')
            ->select('schedule_id, booking_date, COUNT(*) as count')
            ->where('booking_date >=', $hoy)
            ->where('booking_date <=', $fin)
            ->where('status !=', 'cancelada')
            ->where('deleted_at')
            ->groupBy('schedule_id, booking_date')
            ->get()
            ->getResult();

        $conteoMap = [];
        foreach ($reservasActivas as $r) {
            $conteoMap[$r->schedule_id . '|' . $r->booking_date] = (int) $r->count;
        }

        // 4. Construir respuesta solo con las clases reservadas por el usuario
        $clases = [];
        foreach ($reservasUsuario as $reserva) {
            $key = $reserva->schedule_id . '|' . $reserva->booking_date;
            if (!isset($horarioMap[$key])) {
                continue; // Horario inactivo o eliminado
            }

            $h = $horarioMap[$key];
            $ocupados = $conteoMap[$key] ?? 0;
            $disponible = $ocupados < $h->capacity;

            $diaSemana = ucfirst(strftime('%A', strtotime($h->class_date)));

            $clases[] = [
                'schedule_id' => $h->schedule_id,
                'booking_id' => $reserva->booking_id,
                'class_name' => $h->class_name,
                'instructor' => $h->instructor_name,
                'fecha' => $h->class_date,
                'dia_semana' => $diaSemana,
                'start_time' => $h->start_time,
                'end_time' => $h->end_time,
                'ocupados' => $ocupados,
                'capacidad' => $h->capacity,
                'disponible' => $disponible,
                'reservado' => true, // Siempre true aquí
            ];
        }

        // Ordenar por fecha y hora
        usort($clases, function ($a, $b) {
            $diff = strcmp($a['fecha'], $b['fecha']);
            if ($diff === 0) {
                return strcmp($a['start_time'], $b['start_time']);
            }
            return $diff;
        });

        return $this->response->setJSON([
            'status' => true,
            'data' => $clases
        ]);
    }

    public function cancelarReserva()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $userToken = $decoded->user_token;
        $bookingId = (int) $this->request->getPost('booking_id');

        // Obtener la reserva
        $booking = $this->db
            ->table('bookings')
            ->where('booking_id', $bookingId)
            ->where('user_token', $userToken)
            ->where('deleted_at')
            ->get()
            ->getRow();

        if (!$booking) {
            return $this->response->setJSON(['status' => false, 'message' => 'Reserva no encontrada.']);
        }

        // No permitir si ya pasó
        $ahora = new \DateTime();
        $fechaClase = new \DateTime($booking->booking_date . ' ' . $booking->start_time);
        if ($ahora > $fechaClase) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No puedes cancelar una clase que ya ha ocurrido.'
            ]);
        }

        // Determinar deadline
        $horaClase = (int) $fechaClase->format('H');
        $deadline = clone $fechaClase;

        if ($horaClase < 12) {
            // Clase mañana: límite = 7 PM día anterior
            $deadline->modify('-1 day');
            $deadline->setTime(19, 0, 0);
        } else {
            // Clase tarde: límite = 4 horas antes
            $deadline->modify('-4 hours');
        }

        // Definir nuevo status
        if ($ahora <= $deadline) {
            $nuevoStatus = 'cancelada'; // ✅ A tiempo → se devuelve la clase
            $mensaje = 'Clase cancelada a tiempo. Se ha liberado tu cupo y recuperado 1 clase en tu paquete.';
        } else {
            $nuevoStatus = 'no_show'; // ❌ Fuera de tiempo → sigue consumiendo
            $mensaje = 'Clase cancelada fuera de plazo. Se ha liberado el cupo, pero no se recupera la clase.';
        }

        // Actualizar
        $result = $this->db->table('bookings')
            ->where('booking_id', $bookingId)
            ->update([
                'status' => $nuevoStatus,
                'cancelled_at' => $ahora->format('Y-m-d H:i:s'),
                'cancellation_reason' => $this->request->getPost('reason') ?? null
            ]);

        if ($result) {
            return $this->response->setJSON([
                'status' => true,
                'message' => $mensaje,
                'new_status' => $nuevoStatus
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al cancelar.'
        ]);
    }

    private function getClaseTipo(\DateTime $fechaHoraInicio): string
    {
        $hora = (int) $fechaHoraInicio->format('H');
        return ($hora < 12) ? 'mañana' : 'tarde';
    }

    private function getCancelacionDeadline(\DateTime $fechaHoraInicio): \DateTime
    {
        $tipo = $this->getClaseTipo($fechaHoraInicio);
        $deadline = clone $fechaHoraInicio;

        if ($tipo === 'mañana') {
            // Antes de las 7:00 p.m. del día anterior
            $deadline->modify('-1 day');
            $deadline->setTime(19, 0, 0); // 7:00 PM
        } else {
            // Hasta 4 horas antes
            $deadline->modify('-4 hours');
        }

        return $deadline;
    }

    // Endpoint para calendario de clases (barre/clase/calendarioAdmin)
    public function calendarioAdmin()
    {
        // Solo admin puede ver todas las clases
        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $start = $this->request->getGet('start'); // YYYY-MM-DD
        $end = $this->request->getGet('end');     // YYYY-MM-DD

        if (!$start || !$end) {
            return $this->response->setJSON([]);
        }

        // 1. Obtener horarios activos DENTRO del rango de fechas
        $horarios = $this->db
            ->table('service_schedules ss')
            ->select('ss.schedule_id, ss.class_name, ss.class_date, ss.start_time, ss.end_time, ss.capacity, u.full_name as instructor_name')
            ->join('staff st', 'st.staff_id = ss.instructor_id', 'left')
            ->join('users u', 'u.user_token = st.user_token', 'left')
            ->where('ss.is_active', 1)
            ->where('ss.class_date >=', $start)
            ->where('ss.class_date <=', $end)
            ->where('ss.deleted_at IS NULL')
            ->get()
            ->getResult();

        // 2. Contar reservas activas por clase (schedule_id + booking_date)
        $reservasActivas = $this->db
            ->table('bookings')
            ->select('schedule_id, booking_date, COUNT(*) as count')
            ->where('booking_date >=', $start)
            ->where('booking_date <=', $end)
            ->where('status !=', 'cancelada')
            ->where('deleted_at IS NULL')
            ->groupBy('schedule_id, booking_date')
            ->get()
            ->getResult();

        $conteoMap = [];
        foreach ($reservasActivas as $r) {
            $conteoMap[$r->schedule_id . '|' . $r->booking_date] = (int) $r->count;
        }

        // 3. Generar eventos para FullCalendar
        $eventos = [];
        foreach ($horarios as $h) {
            $fecha = $h->class_date;
            $key = $h->schedule_id . '|' . $fecha;

            $ocupados = $conteoMap[$key] ?? 0;
            $isFull = $ocupados >= $h->capacity;

            // Calcular hora de fin si no existe
            $endTime = $h->end_time;
            if (!$endTime && $h->start_time) {
                // Sumar 1 hora por defecto
                $endTime = date('H:i:s', strtotime($h->start_time . ' +60 minutes'));
            }

            $eventos[] = [
                'id' => "barre_{$h->schedule_id}_{$fecha}",
                'title' => $h->class_name,
                'start' => $fecha . 'T' . $h->start_time,
                'end' => $fecha . 'T' . $endTime,
                'className' => $isFull ? 'event-barre-full' : 'event-barre',
                'extendedProps' => [
                    'schedule_id' => $h->schedule_id,
                    'class_name' => $h->class_name,
                    'instructor' => $h->instructor_name ?: 'Por asignar',
                    'capacity' => $h->capacity,
                    'asistentes_count' => $ocupados,
                    'isFull' => $isFull,
                    'class_date' => $fecha,
                    'start_time' => $h->start_time,
                    'end_time' => $endTime
                ]
            ];
        }

        return $this->response->setJSON($eventos);
    }

    public function asistentes()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }

        $scheduleId = $this->request->getGet('schedule_id');
        $classDate = $this->request->getGet('class_date');

        if (!$scheduleId || !$classDate) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Parámetros inválidos.'
            ]);
        }

        $asistentes = $this->db
            ->table('bookings b')
            ->select('
            b.booking_id,
            b.booking_date,
            b.status,
            u.full_name as client_name,
            u.phone,
            u.email
        ')
            ->join('users u', 'u.user_token = b.user_token', 'left')
            ->where('b.schedule_id', $scheduleId)
            ->where('b.booking_date', $classDate)
            ->where('b.status !=', 'cancelada')
            ->where('b.deleted_at IS NULL')
            ->orderBy('b.booking_date', 'ASC')
            ->get()
            ->getResult();

        return $this->response->setJSON([
            'status' => true,
            'data' => $asistentes
        ]);
    }

    public function crearClasePrivada()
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

        $staffToken = $decoded->user_token;
        $sedeId = 1; // Ajusta según tu lógica

        // Validación
        $rules = [
            'class_name' => [
                'rules' => 'required|min_length[3]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre de la clase es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 3 caracteres.',
                    'max_length' => 'El nombre no puede exceder 150 caracteres.'
                ]
            ],
            'class_date' => [
                'rules' => 'required|valid_date',
                'errors' => [
                    'required' => 'La fecha de la clase es obligatoria.',
                    'valid_date' => 'La fecha no es válida.'
                ]
            ],
            'start_time' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'La hora de inicio es obligatoria.'
                ]
            ],
            'end_time' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'La hora de fin es obligatoria.'
                ]
            ],
            'instructor_id' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required' => 'Debes seleccionar un instructor.',
                    'is_natural_no_zero' => 'El instructor seleccionado no es válido.'
                ]
            ],
            'assigned_client_token' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Debes seleccionar un cliente para la clase privada.'
                ]
            ],
            'price' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'El precio es obligatorio.',
                    'numeric' => 'El precio debe ser un número válido.',
                    'greater_than' => 'El precio debe ser mayor a 0.'
                ]
            ],
            'payment_method_id' => [
                'rules' => 'required|in_list[1,2, 4,5,6]', // Ajusta según tus métodos de pago
                'errors' => [
                    'required' => 'Debes seleccionar un método de pago.',
                    'in_list' => 'Método de pago no válido.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $data = $this->request->getPost();
        $classDate = $data['class_date'];
        $startTime = $data['start_time'];
        $endTime = $data['end_time'];
        $instructorId = (int) $data['instructor_id'];
        $clientToken = $data['assigned_client_token'];
        $price = (float) $data['price'];
        $paymentMethodId = (int) $data['payment_method_id'];
        $registerId = (int) $data['register_id'];

        // Validar caja abierta
        $hoy = date('Y-m-d');
        $ultimoMovimiento = $this->db->table('cash_movements')
            ->select('movement_type, created_at')
            ->where('register_id', $registerId)
            ->where("DATE(created_at)", $hoy)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        if (!$ultimoMovimiento) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La caja no ha sido abierta hoy. Debes abrirla primero.'
            ]);
        }

        if ($ultimoMovimiento->movement_type === 'cierre') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La caja ya fue cerrada hoy. No se pueden registrar ventas.'
            ]);
        }

        // Validar que el cliente exista y sea válido
        $client = $this->db->table('users u')
            ->join('user_roles ur', 'ur.user_token = u.user_token AND ur.role_id = 12')
            ->where('u.user_token', $clientToken)
            ->where('u.deleted_at IS NULL')
            ->where('ur.deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$client) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'El cliente seleccionado no es válido.'
            ]);
        }

        // Validar instructor
        $instructor = $this->db->table('staff')
            ->where('staff_id', $instructorId)
            ->where('specialty', 'barre_instructor')
            ->where('is_active', 1)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRow();

        if (!$instructor) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'El instructor seleccionado no es válido.'
            ]);
        }

        // Validar fecha no sea pasada
        $classDateTime = new \DateTime($classDate . ' ' . $startTime);
        $now = new \DateTime();
        if ($classDateTime < $now) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No puedes crear una clase privada para una fecha pasada.'
            ]);
        }

        // Validar que no exista otra clase privada para el mismo cliente en la misma fecha/hora
        $existing = $this->db->table('service_schedules')
            ->where('assigned_client_token', $clientToken)
            ->where('class_date', $classDate)
            ->where('start_time', $startTime)
            ->where('is_private', 1)
            ->where('deleted_at IS NULL')
            ->countAllResults();

        if ($existing > 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'El cliente ya tiene una clase privada programada para esta fecha y hora.'
            ]);
        }

        $this->db->transStart();

        try {
            // ========================================
            // 1. CREAR LA CLASE PRIVADA
            // ========================================
            $scheduleData = [
                'class_name' => $data['class_name'],
                'class_date' => $classDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'instructor_id' => $instructorId,
                'capacity' => 1,
                'is_active' => 1,
                'is_private' => 1,
                'assigned_client_token' => $clientToken,
                'price' => $price,
                'is_paid' => 1,
            ];

            // Insertar y obtener el ID
            $this->db->table('service_schedules')->insert($scheduleData);
            $scheduleId = $this->db->insertID();

            if (!$scheduleId) {
                throw new \Exception('Error al crear la clase privada. No se obtuvo el ID.');
            }

            // Verificar que el registro existe
            $scheduleVerificado = $this->db->table('service_schedules')
                ->where('schedule_id', $scheduleId)
                ->get()
                ->getRow();

            if (!$scheduleVerificado) {
                throw new \Exception('Error: La clase privada no se guardó correctamente en la base de datos.');
            }

            // ========================================
            // 2. REGISTRAR VENTA EN CAJA
            // ========================================
            $this->db->table('sales')->insert([
                'register_id' => $registerId,
                'customer_token' => $clientToken,
                'service_id' => null,
                'amount' => $price,
                'payment_method_id' => $paymentMethodId,
            ]);

            $saleId = $this->db->insertID();

            if (!$saleId) {
                throw new \Exception('Error al registrar la venta en caja.');
            }

            // ========================================
            // 3. CREAR RESERVA AUTOMÁTICA
            // ========================================
            $bookingData = [
                'user_token' => $clientToken,
                'schedule_id' => $scheduleId,
                'booking_date' => $classDate,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => 'pendiente',
                'created_by_user_token' => $staffToken,
                'sede_id' => $sedeId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->table('bookings')->insert($bookingData);
            $bookingId = $this->db->insertID();

            if (!$bookingId) {
                throw new \Exception('Error al crear la reserva automática.');
            }

            // Verificar transacción
            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }

            // Completar transacción
            $this->db->transComplete();

            // ========================================
            // 4. ENVIAR CORREOS (FUERA DE LA TRANSACCIÓN)
            // ========================================
            try {
                $instructorEmail = $this->db->table('users u')
                    ->select('u.email, u.full_name')
                    ->join('staff st', 'st.user_token = u.user_token')
                    ->where('st.staff_id', $instructorId)
                    ->get()
                    ->getRow();

                // Correo al instructor
                if ($instructorEmail && $instructorEmail->email) {
                    $htmlInstructor = view('Correos/view_notificacion_clase_privada', [
                        'razon' => 'Te han asignado una clase privada',
                        'class_name' => $data['class_name'],
                        'client_name' => $client->full_name,
                        'fecha' => $classDate . ' Hora: ' . $startTime,
                        'price' => $price,
                        'instructor_name' => $instructorEmail->full_name ?? 'Instructor'
                    ]);

                    $email = new EmailService();
                    $email->enviar($instructorEmail->email, 'Clase Privada Asignada', $htmlInstructor);
                    log_message('info', 'Correo enviado al instructor: ' . $instructorEmail->email);
                }

                // Correo al cliente
                if ($client->email) {
                    $htmlCliente = view('Correos/view_notificacion_clase_privada_cliente', [
                        'client_name' => $client->full_name,
                        'class_name' => $data['class_name'],
                        'instructor_name' => $instructorEmail->full_name ?? 'Instructor',
                        'fecha' => $classDate,
                        'hora' => $startTime . ' - ' . $endTime,
                        'price' => $price,
                        'payment_method' => $this->getPaymentMethodName($paymentMethodId)
                    ]);

                    $email = new EmailService();
                    $email->enviar($client->email, 'Tu Clase Privada ha sido Agendada', $htmlCliente);
                    log_message('info', 'Correo enviado al cliente: ' . $client->email);
                }

            } catch (\Exception $emailException) {
                // Si falla el correo, no afecta la transacción
                log_message('warning', 'Error enviando correos: ' . $emailException->getMessage());
                // No lanzamos excepción, la transacción ya se completó
            }

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Clase privada creada y registrada en caja exitosamente.',
                'data' => [
                    'schedule_id' => $scheduleId,
                    'sale_id' => $saleId,
                    'booking_id' => $bookingId
                ]
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error creando clase privada: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());

            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al crear la clase privada. Intente nuevamente.'
            ]);
        }
    }

    /**
     * Obtener nombre del método de pago
     */
    private function getPaymentMethodName(int $methodId): string
    {
        $methods = [
            1 => 'efectivo',
            2 => 'bancolombia_barre',
            4 => 'datafono',
            5 => 'cortesia',
            6 => 'tarjeta_regalo'
            // Ajusta según tus métodos de pago reales
        ];

        return $methods[$methodId] ?? 'otro';
    }

    private function isCajaAbiertaHoy(int $registerId): bool
    {
        $hoy = date('Y-m-d');

        $apertura = $this->db->table('register_shifts')
            ->where('register_id', $registerId)
            ->where('DATE(opened_at)', $hoy)
            ->where('closed_at IS NULL')
            ->countAllResults();

        return $apertura > 0;
    }
}