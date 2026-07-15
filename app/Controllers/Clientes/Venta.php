<?php

namespace App\Controllers\Clientes;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\UserPackageBalanceModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Venta extends BaseController
{
    protected \CodeIgniter\Database\BaseConnection $db;
    protected $userService;

    protected PaymentModel $paymentModel;
    protected UserPackageBalanceModel $userPackageBalanceModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->userService = new UserService();
        $this->paymentModel = new PaymentModel();
        $this->userPackageBalanceModel = new UserPackageBalanceModel();
    }

    public function transferencia()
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
            'title' => 'Gestionar Transferencia',
            'user_token' => $userToken,
            'body' => 'transferencias_pendientes',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Caja/view_gestionar_transferencia', $data, 'dashboard');
    }

    public function listado()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search')['value'] ?? '');

        // Construir consulta
        $builder = $this->db->table('payments p')
            ->select('
                p.payment_id ,
                p.amount,
                p.created_at as payment_date,
                u.full_name,
                u.email,
                s.name as service_name,
                pe.file_path,
                pe.evidence_id 
            ')
            ->join('users u', 'u.user_token = p.created_by_user_token')
            ->join('services s', 's.service_id = p.service_id', 'left')
            ->join('payment_evidences pe', 'pe.payment_id = p.payment_id')
            ->where('p.payment_method_id', 2) // transferencia
            ->where('p.status', 'pendiente')
            ->where('pe.status', 'pending');

        if ($search) {
            $builder->groupStart()
                ->like('u.full_name', $search)
                ->orLike('u.email', $search)
                ->orLike('s.name', $search)
                ->groupEnd();
        }

        $total = $this->db->table('payments')
            ->where('payment_method_id', 2)
            ->where('status', 'pendiente')
            ->countAllResults();

        $filtered = (clone $builder)->countAllResults(false);
        $results = (clone $builder)
            ->orderBy('p.created_at', 'DESC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        $data = [];
        foreach ($results as $row) {
            $data[] = [
                'payment_id' => $row->payment_id,
                'full_name' => $row->full_name,
                'email' => $row->email,
                'service_name' => $row->service_name ?? 'N/A',
                'amount' => number_format($row->amount, 0, ',', '.'),
                'payment_date' => date('d/m/Y H:i', strtotime($row->payment_date)),
                'file_path' => $row->file_path,
                'evidence_id' => $row->evidence_id,
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    public function aprobar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sesión inválida.']);
        }

        $paymentId = (int) $this->request->getPost('payment_id');
        if (!$paymentId) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID de pago requerido.']);
        }

        // Obtener datos del pago
        $payment = $this->paymentModel
            ->select('p.*, u.user_token, s.class_quota, s.service_id')
            ->from('payments p')
            ->join('users u', 'u.user_token = p.created_by_user_token')
            ->join('services s', 's.service_id = p.service_id')
            ->where('p.payment_id', $paymentId)
            ->where('p.status', 'pendiente')
            ->first();

        if (!$payment) {
            return $this->response->setJSON(['status' => false, 'message' => 'Pago no encontrado o ya aprobado.']);
        }

        $this->db->transStart(); // ✅ Solo una vez

        try {
            // 1. Actualizar estado del pago
            $this->paymentModel->update($paymentId, ['status' => 'aprobado']);

            // 2. Actualizar estado del comprobante
            $this->db->table('payment_evidences')
                ->where('payment_id', $paymentId)
                ->update(['status' => 'approved']);

            // 3. Verificar servicio
            $service = $this->db->table('services')
                ->where('service_id', $payment->service_id)
                ->where('category', 'barre')
                ->where('is_active', 1)
                ->get()
                ->getRow();

            if (!$service) {
                throw new \Exception('Servicio no válido.');
            }

            // 4. Otorgar clase al cliente
            $this->db->table('credit_balances')->insert([
                'user_token' => $payment->user_token,
                'amount' => 0,
                'reason' => 'venta_staff_' . $service->service_id,
                'sede_id' => 1,
                'class_quota' => $service->class_quota ?? 1, // por si acaso
                'is_redeemed' => false,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // 5. Registrar en sales para reportes
            $this->db->table('sales')->insert([
                'register_id' => $this->request->getPost('caja_id'),
                'amount' => $payment->amount,
                'service_id' => $payment->service_id,
                'payment_method_id' => $payment->payment_method_id,
                'customer_token' => $payment->user_token,
            ]);

            // Verificar que todo fue bien
            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en transacción.');
            }

            $this->db->transComplete(); // ✅ Confirmar TODO

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Transferencia aprobada y paquete asignado exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback(); // ✅ Revertir TODO
            log_message('error', 'Error al aprobar transferencia: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al aprobar la transferencia. Intente nuevamente.'
            ]);
        }
    }

    public function rechazar()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'message' => 'Acceso no permitido.']);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sesión inválida.']);
        }

        $paymentId = (int) $this->request->getPost('payment_id');
        if (!$paymentId) {
            return $this->response->setJSON(['status' => false, 'message' => 'ID de pago requerido.']);
        }

        // Obtener datos del pago
        $payment = $this->paymentModel
            ->select('p.*, u.user_token, s.class_quota, s.service_id')
            ->from('payments p')
            ->join('users u', 'u.user_token = p.created_by_user_token')
            ->join('services s', 's.service_id = p.service_id')
            ->where('p.payment_id', $paymentId)
            ->where('p.status', 'pendiente')
            ->first();

        if (!$payment) {
            return $this->response->setJSON(['status' => false, 'message' => 'Pago no encontrado o ya aprobado.']);
        }

        $this->db->transStart();

        try {
            // 1. Actualizar estado del pago
            $this->paymentModel->update($paymentId, ['status' => 'rechazado']);

            // 2. Actualizar estado del comprobante
            $this->db->table('payment_evidences')
                ->where('payment_id', $paymentId)
                ->update(['status' => 'rejected']);


            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en transacción.');
            }

            $this->db->transComplete();

            // Opcional: enviar notificación por correo o Telegram
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Transferencia Rechazada.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al rechazar transferencia: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al rechazar la transferencia. Intente nuevamente.'
            ]);
        }
    }

    // ========================
    // L I S T A D O   D E   C L I E N T E S
    // ========================

    public function listadoClientes()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $draw = $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search')['value'] ?? '');

        // Contar total SIN filtro
        $total = (clone $this->userService->getBaseQuery())->countAllResults(false);

        // Contar total CON filtro
        $filtered = (clone $this->userService->getBaseQuery($search))->countAllResults(false);

        // Obtener resultados
        $results = $this->userService->getBaseQuery($search)
            ->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Enriquecer con clases disponibles y última compra
        $data = [];
        foreach ($results as $user) {
            // 1. Total de clases compradas
            $totalComprado = $this->db->table('credit_balances')
                ->select('COALESCE(SUM(class_quota), 0) as total')
                ->where('user_token', $user->user_token)
                ->where('is_redeemed', 0)
                ->where('is_cancelled', 0)
                ->where('deleted_at IS NULL')
                ->get()
                ->getRow()
                ->total ?? 0;

            // 2. Total de clases usadas (reservas no canceladas a tiempo)
            $totalUsado = $this->db->table('bookings')
                ->where('user_token', $user->user_token)
                ->whereIn('status', ['pendiente', 'confirmada', 'asistida', 'no_show'])
                ->where('deleted_at IS NULL')
                ->countAllResults();

            // 3. Saldo disponible
            $clasesDisponibles = max(0, (int) $totalComprado - (int) $totalUsado);

            // Última compra
            $ultimaCompra = $this->db->table('sales s')
                ->select('MAX(s.created_at) as fecha')
                ->where('s.customer_token', $user->user_token)
                ->get()
                ->getRow()?->fecha;

            $data[] = [
                'user_token' => $user->user_token,
                'full_name' => $user->full_name,
                'user' => $user->user,
                'clases_disponibles' => $clasesDisponibles,
                'ultima_compra' => $ultimaCompra ? date('Y-m-d', strtotime($ultimaCompra)) : 'Nunca'
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    // ========================
    // H I S T O R I A L   D E   C O M P R A S
    // ========================

    public function historialCompras()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $userToken = $this->request->getGet('user_token');
        if (!$userToken) {
            return $this->response->setJSON(['status' => false, 'message' => 'Cliente no especificado.']);
        }

        $compras = $this->db->table('sales s')
            ->select('
                s.created_at,
                serv.name as service_name,
                pm.name as method_name,
                u.full_name as staff_name
            ')
            ->join('services serv', 'serv.service_id = s.service_id')
            ->join('payment_methods pm', 'pm.method_id = s.payment_method_id')
            ->join('users u', 'u.user_token = s.customer_token', 'left')
            ->where('s.customer_token', $userToken)
            ->where('s.is_cancelled', 0)
            ->orderBy('s.created_at', 'DESC')
            ->limit(20)
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $compras]);
    }

    // ========================
    // V E N D E R   C L A S E
    // ========================

    public function venderClase()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $rules = [
            'user_token' => [
                'rules' => 'required|alpha_numeric',
                'errors' => [
                    'required' => 'Debes seleccionar un cliente para realizar la venta.',
                    'alpha_numeric' => 'El identificador del cliente no es válido.'
                ]
            ],
            'service_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debes seleccionar un paquete o servicio.',
                    'integer' => 'El servicio seleccionado no es válido.'
                ]
            ],
            'payment_method_id' => [
                'rules' => 'required|in_list[1,2,4,5,6,7]',
                'errors' => [
                    'required' => 'Debes seleccionar un método de pago.',
                    'in_list' => 'El método de pago seleccionado no está permitido en caja.'
                ]
            ],
            'register_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'La venta debe asociarse a una caja registradora abierta.',
                    'integer' => 'La caja seleccionada no es válida.'
                ]
            ],
            'coupon_id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $clienteToken = $this->request->getPost('user_token');
        $serviceId = (int) $this->request->getPost('service_id');
        $methodId = (int) $this->request->getPost('payment_method_id');
        $registerId = (int) $this->request->getPost('register_id'); // ← Obtenido del formulario
        $staffToken = $decoded->user_token;
        $sedeId = 1;

        // Verificar que la caja exista y esté activa
        $caja = $this->db->table('registers')
            ->where('register_id', $registerId)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$caja) {
            return $this->response->setJSON(['status' => false, 'message' => 'Caja no válida o inactiva.']);
        }

        if (!$this->isCajaAbiertaHoy($registerId)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'La caja "' . $caja->name . '" no está abierta hoy. Debes abrirla primero.'
            ]);
        }

        // Verificar servicio
        $service = $this->db->table('services')
            ->where('service_id', $serviceId)
            ->where('category', 'barre')
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$service) {
            return $this->response->setJSON(['status' => false, 'message' => 'Servicio no válido.']);
        }

        // === INICIO: APLICAR CUPÓN ===
        $originalAmount = (float) $service->base_price;
        $finalAmount = $originalAmount;
        $appliedCouponId = null;

        $couponId = $this->request->getPost('coupon_id');

        if ($couponId) {
            $couponModel = model(\App\Models\CouponModel::class);
            $coupon = $couponModel->find($couponId);

            // Validar que el cupón sea válido PARA ESTE SERVICIO
            if (
                !$coupon ||
                !$coupon->is_active ||
                $coupon->deleted_at ||
                strtotime($coupon->valid_from) > time() ||
                strtotime($coupon->valid_until) < time() ||
                (!is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses) ||
                ($coupon->applies_to !== 'all' && $coupon->applies_to !== 'barre')
            ) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'El cupón no es válido, está expirado o no aplica a este servicio.'
                ]);
            }

            // Calcular descuento
            if ($coupon->discount_type === 'percentage') {
                $discount = round(($originalAmount * $coupon->discount_value) / 100, 2);
            } else {
                $discount = min($coupon->discount_value, $originalAmount);
            }

            $finalAmount = max(0, $originalAmount - $discount);
            $appliedCouponId = $coupon->id;
        }
        // === FIN: APLICAR CUPÓN ===

        $this->db->transStart();

        try {
            // 1. Registrar venta
            $this->db->table('sales')->insert([
                'register_id' => $registerId, // ← ¡Ahora es dinámico!
                'customer_token' => $clienteToken,
                'service_id' => $serviceId,
                'amount' => (float) $finalAmount,
                'payment_method_id' => $methodId,
                'created_at' => date('Y-m-d H:i:s')
            ]);



            // 3. Otorgar clase al cliente
            $classQuota = (int) ($service->class_quota ?? 1); // Usa class_quota si existe, sino 1
            $this->db->table('credit_balances')->insert([
                'user_token' => $clienteToken,
                'amount' => 0,
                'reason' => 'venta_staff_' . $serviceId,
                'sede_id' => $sedeId,
                'class_quota' => $classQuota,
                'is_redeemed' => false,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // 3. Si se usó cupón, incrementar contador
            if ($appliedCouponId) {
                $this->db->table('coupons')
                    ->where('id', $appliedCouponId)
                    ->set('used_count', 'used_count + 1', false)
                    ->update();
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Clase vendida exitosamente en la caja "' . $caja->name . '".'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al vender clase: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al procesar la venta.'
            ]);
        }
    }

    public function listarServicios()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $servicios = $this->db->table('services')
            ->select('service_id, name, base_price')
            ->where('category', 'barre')
            ->where('is_active', 1)
            ->where('deleted_at IS NULL')
            ->orderBy('base_price', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $servicios]);
    }

    public function anularCompra()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $rules = [
            'sale_id' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $saleId = (int) $this->request->getPost('sale_id');
        $userToken = $decoded->user_token;

        // 1. Verificar que la venta exista y NO esté ya cancelada
        $venta = $this->db->table('sales')
            ->where('sale_id', $saleId)
            ->where('is_cancelled', 0)
            ->get()
            ->getRow();

        if (!$venta) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Venta no encontrada o ya anulada.'
            ]);
        }

        // 2. Verificar que la venta sea reciente (opcional: por ejemplo, < 24h)
        $ventaFecha = new \DateTime($venta->created_at);
        $ahora = new \DateTime();
        $diff = $ventaFecha->diff($ahora);
        if ($diff->days > 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Solo se pueden anular ventas del mismo día.'
            ]);
        }

        // 3. Iniciar transacción
        $this->db->transStart();

        try {
            // a) Marcar venta como cancelada
            $this->db->table('sales')
                ->where('sale_id', $saleId)
                ->update([
                    'is_cancelled' => 1,
                    'cancelled_at' => date('Y-m-d H:i:s'),
                    'cancelled_by_user_token' => $userToken
                ]);

            // b) Encontrar y cancelar el crédito asociado
            // Asumimos que el crédito se creó con reason = 'venta_staff_X'
            $this->db->table('credit_balances')
                ->where('user_token', $venta->customer_token)
                ->where('reason', 'venta_staff_' . $venta->service_id)
                ->where('is_redeemed', 0)
                ->where('is_cancelled', 0)
                ->orderBy('created_at', 'DESC')
                ->limit(1)
                ->update([
                    'is_cancelled' => 1,
                    'cancelled_at' => date('Y-m-d H:i:s')
                ]);

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error al anular la venta.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Venta anulada exitosamente. El crédito ha sido invalidado.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al anular venta ID ' . $saleId . ': ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al anular la venta.'
            ]);
        }
    }

    private function isCajaAbiertaHoy(int $registerId): bool
    {
        $hoy = date('Y-m-d');

        $ultimoMovimiento = $this->db->table('cash_movements')
            ->select('movement_type')
            ->where('register_id', $registerId)
            ->where("DATE(created_at)", $hoy)
            ->orderBy('created_at', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        // Si no hay movimientos HOY → caja cerrada
        if (!$ultimoMovimiento) {
            return false;
        }

        // Si el último movimiento es "cierre" → caja cerrada
        return $ultimoMovimiento->movement_type !== 'cierre';
    }
}