<?php

namespace App\Controllers\Caja;

use App\Controllers\BaseController;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Index extends BaseController
{
    protected \CodeIgniter\Database\BaseConnection $db;
    protected $userService;

    public function __construct()
    {
        $this->userService = new UserService();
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
            'title' => 'Gestión de Caja',
            'user_token' => $userToken,
            'body' => 'gestionar_caja',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Caja/view_caja', $data, 'dashboard');
    }

    // Obtener roles del usuario (reutilizable)
    private function getUserRoles(string $userToken): array
    {
        return $this->db->table('user_roles ur')
            ->select('r.role_id, r.name as role_name, s.sede_id, s.name as sede_name')
            ->join('roles r', 'r.role_id = ur.role_id')
            ->join('sedes s', 's.sede_id = ur.sede_id')
            ->where('ur.user_token', $userToken)
            ->where('ur.deleted_at IS NULL')
            ->get()
            ->getResultArray();
    }

    // ========================
    // C A J A S   F Í S I C A S
    // ========================

    public function listarCajas()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $sedes = array_column($this->getUserRoles($decoded->user_token), 'sede_id');
        if (empty($sedes)) {
            return $this->response->setJSON(['status' => true, 'data' => []]);
        }

        $cajas = $this->db->table('registers')
            ->select('register_id, name')
            ->whereIn('sede_id', $sedes)
            ->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $cajas]);
    }

    // ========================
    // M O V I M I E N T O S
    // ========================

    public function abrirCaja()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $rules = [
            'register_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debes seleccionar una caja registradora.',
                    'integer' => 'La caja seleccionada no es válida.'
                ]
            ],
            'initial_amount' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'El monto inicial es obligatorio.',
                    'numeric' => 'El monto debe ser un número válido (ej: 50000 o 75000.50).',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $registerId = (int) $this->request->getPost('register_id');
        $initialAmount = (float) $this->request->getPost('initial_amount');
        $observations = $this->request->getPost('observations') ?? 'Apertura de caja';

        // Verificar que la caja exista
        $caja = $this->db->table('registers')
            ->where('register_id', $registerId)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$caja) {
            return $this->response->setJSON(['status' => false, 'message' => 'Caja no válida o inactiva.']);
        }

        // 🔑 Validación clave: ¿ya hay una caja abierta SIN CERRAR en ESTA MISMA CAJA hoy?
        $hoy = date('Y-m-d');
        $movimientoActivo = $this->db->table('cash_movements')
            ->where('register_id', $registerId)
            ->where('movement_type !=', 'cierre')
            ->where("DATE(created_at)", $hoy)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getRow();

        if ($movimientoActivo) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Esta caja ya está abierta hoy. No puedes abrirla nuevamente sin cerrarla.'
            ]);
        }

        $this->db->transStart();
        try {
            $this->db->table('cash_movements')->insert([
                'register_id' => $registerId,
                'staff_token' => $decoded->user_token,
                'movement_type' => 'apertura',
                'previous_balance' => 0,
                'current_balance' => $initialAmount,
                'observations' => $observations,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error al abrir caja.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Caja abierta exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al abrir caja: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al abrir la caja.'
            ]);
        }
    }

    public function cajasAbiertas()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $hoy = date('Y-m-d');

        // Obtener cajas que tienen movimiento HOY y el último NO es 'cierre'
        $cajasAbiertas = $this->db->query("
        SELECT r.register_id, r.name, r.location, r.sede_id,
               MAX(cm.created_at) as last_movement,
               (
                   SELECT cm2.movement_type 
                   FROM cash_movements cm2 
                   WHERE cm2.register_id = r.register_id 
                   AND DATE(cm2.created_at) = ?
                   ORDER BY cm2.created_at DESC 
                   LIMIT 1
               ) as last_type
        FROM registers r
        INNER JOIN cash_movements cm ON cm.register_id = r.register_id
        WHERE DATE(cm.created_at) = ?
        AND r.is_active = 1
        GROUP BY r.register_id, r.name, r.location, r.sede_id
        HAVING last_type != 'cierre'
        ORDER BY r.name ASC
    ", [$hoy, $hoy])->getResultArray();

        // También obtener cajas disponibles (por si no hay ninguna abierta hoy)
        $sedes = array_column($this->getUserRoles($decoded->user_token), 'sede_id');
        $todasCajas = [];

        if (!empty($sedes)) {
            $todasCajas = $this->db->table('registers')
                ->select('register_id, name, location, sede_id')
                ->whereIn('sede_id', $sedes)
                ->where('is_active', 1)
                ->orderBy('name', 'ASC')
                ->get()
                ->getResultArray();
        }

        return $this->response->setJSON([
            'status' => true,
            'cajas_abiertas' => $cajasAbiertas,
            'todas_cajas' => $todasCajas
        ]);
    }

    public function entregarCaja()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $rules = [
            'register_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debes seleccionar la caja que deseas cerrar.',
                    'integer' => 'La caja seleccionada no es válida.'
                ]
            ],
            'current_balance' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'El saldo final es obligatorio.',
                    'numeric' => 'El saldo debe ser un número válido (ej: 150000 o 200500.75).',
                    'greater_than' => 'El saldo final debe ser mayor que cero.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $registerId = (int) $this->request->getPost('register_id');
        $currentBalance = (float) $this->request->getPost('current_balance');
        $observations = $this->request->getPost('observations') ?? 'Entrega de caja';

        // Obtener último movimiento de esta caja
        $lastMovement = $this->db->table('cash_movements')
            ->where('register_id', $registerId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getRow();

        if (!$lastMovement || $lastMovement->movement_type === 'cierre') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No hay una caja abierta para entregar.'
            ]);
        }

        $this->db->transStart();
        try {
            $this->db->table('cash_movements')->insert([
                'register_id' => $registerId,
                'staff_token' => $decoded->user_token,
                'movement_type' => 'entrega',
                'previous_balance' => $lastMovement->current_balance,
                'current_balance' => $currentBalance,
                'observations' => $observations,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error al entregar caja.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Caja entregada exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al entregar caja: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al entregar la caja.'
            ]);
        }
    }

    public function cerrarCaja()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $rules = [
            'register_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debes seleccionar la caja que deseas cerrar.',
                    'integer' => 'La caja seleccionada no es válida.'
                ]
            ],
            'current_balance' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'El saldo final es obligatorio.',
                    'numeric' => 'El saldo debe ser un número válido (ej: 150000 o 200500.75).',
                    'greater_than' => 'El saldo final debe ser mayor que cero.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $registerId = (int) $this->request->getPost('register_id');
        $currentBalance = (float) $this->request->getPost('current_balance');
        $observations = $this->request->getPost('observations') ?? 'Cierre de caja';

        $lastMovement = $this->db->table('cash_movements')
            ->where('register_id', $registerId)
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getRow();

        if (!$lastMovement || $lastMovement->movement_type === 'cierre') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No hay una caja abierta para cerrar.'
            ]);
        }

        $this->db->transStart();
        try {
            $this->db->table('cash_movements')->insert([
                'register_id' => $registerId,
                'staff_token' => $decoded->user_token,
                'movement_type' => 'cierre',
                'previous_balance' => $lastMovement->current_balance,
                'current_balance' => $currentBalance,
                'observations' => $observations,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error al cerrar caja.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Caja cerrada exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al cerrar caja: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al cerrar la caja.'
            ]);
        }
    }

    // ========================
    // R E P O R T E S
    // ========================

    public function resumenDia()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $hoy = date('Y-m-d');

        $totalVentas = $this->db->table('sales')
            ->where("DATE(created_at)", $hoy)
            ->countAllResults();

        $pagos = $this->db->table('sales')
            ->select('payment_method_id, SUM(amount) as total')
            ->where("DATE(created_at)", $hoy)
            ->groupBy('payment_method_id')
            ->get()
            ->getResult();

        // Inicializar todos
        $resumen = [
            'efectivo' => 0,
            'bancolombia_mumebarre' => 0,
            'mercado_pago' => 0,
            'datafono' => 0,
            'cortesia' => 0,
            'tarjeta_regalo' => 0,
            'bancolombia_casamume' => 0
        ];

        foreach ($pagos as $p) {
            switch ((int) $p->payment_method_id) {
                case 1:
                    $resumen['efectivo'] = (float) $p->total;
                    break;
                case 2:
                    $resumen['bancolombia_mumebarre'] = (float) $p->total;
                    break;
                case 3:
                    $resumen['mercado_pago'] = (float) $p->total;
                    break;
                case 4:
                    $resumen['datafono'] = (float) $p->total;
                    break;
                case 5:
                    $resumen['cortesia'] = (float) $p->total;
                    break;
                case 6:
                    $resumen['tarjeta_regalo'] = (float) $p->total;
                    break;
                case 7:
                    $resumen['bancolombia_casamume'] = (float) $p->total;
                    break;
            }
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => [
                'total_ventas' => $totalVentas,
                'efectivo' => $resumen['efectivo'],
                'bancolombia_mumebarre' => $resumen['bancolombia_mumebarre'],
                'mercado_pago' => $resumen['mercado_pago'],
                'datafono' => $resumen['datafono'],
                'cortesia' => $resumen['cortesia'],
                'tarjeta_regalo' => $resumen['tarjeta_regalo'],
                'bancolombia_casamume' => $resumen['bancolombia_casamume']
            ]
        ]);
    }

    public function historialMovimientos()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $hoy = date('Y-m-d');

        $movimientos = $this->db->table('cash_movements cm')
            ->select('cm.created_at, cm.movement_type, u.full_name as staff_name, cm.previous_balance, cm.current_balance, cm.observations')
            ->join('users u', 'u.user_token = cm.staff_token')
            ->where("DATE(cm.created_at)", $hoy)
            ->orderBy('cm.created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $movimientos]);
    }

    public function historialCajaCompleto()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $hoy = date('Y-m-d');

        $movimientos = $this->db->table('cash_movements cm')
            ->select('cm.created_at, cm.movement_type, u.full_name as staff_name, cm.previous_balance, cm.current_balance, cm.observations')
            ->join('users u', 'u.user_token = cm.staff_token')
            ->where("DATE(cm.created_at)", $hoy)
            ->orderBy('cm.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $movimientos]);
    }

    public function historialVentasHoy()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $hoy = date('Y-m-d');

        $ventas = $this->db->table('sales s')
            ->select('s.created_at, s.amount, s.payment_method_id, u.full_name as seller_name, s.sale_id')
            ->join('users u', 'u.user_token = s.customer_token', 'left')
            ->where("DATE(s.created_at)", $hoy)
            ->orderBy('s.created_at', 'DESC')
            ->get()
            ->getResultArray();

        // Mapeo actualizado de métodos de pago
        $metodos = [
            1 => 'Efectivo',
            2 => 'Bancolombia MumeBarre',
            3 => 'Mercado Pago',
            4 => 'Datáfono',
            5 => 'Cortesía',
            6 => 'Tarjeta Regalo',
            7 => 'Bancolombia CasaMume'
        ];

        foreach ($ventas as &$v) {
            $v['payment_method'] = $metodos[$v['payment_method_id']] ?? 'Otro';
        }

        return $this->response->setJSON(['status' => true, 'data' => $ventas]);
    }
}