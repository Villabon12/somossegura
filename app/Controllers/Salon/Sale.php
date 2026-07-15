<?php

namespace App\Controllers\Salon;

use App\Controllers\BaseController;
use App\Models\ServiceModel;
use App\Models\StaffModel;
use App\Services\InventoryService;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Sale extends BaseController
{
    protected $userService;
    protected $db;
    protected InventoryService $inventoryService;
    protected $serviceModel;
    protected $staffModel;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->staffModel = new StaffModel();
        $this->serviceModel = new ServiceModel();
        $this->inventoryService = new InventoryService();
        // Inicializar la conexión a la base de datos para usar $this->db
        $this->db = \Config\Database::connect();
    }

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
            'title' => 'Realizar venta - Casa Mume Salon',
            'user_token' => $userToken,
            'body' => 'salon_caja_ventas',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_caja_ventas', $data, 'dashboard');
    }

    public function vender()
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

        try {
            // 1. Validar permisos
            $userRoles = $this->userService->getUserRolesAndProfile($decoded->user_token);
            $roleIds = array_column($userRoles, 'role_id');
            $this->validarPermisosVenta($roleIds);

            // 2. Obtener y validar datos
            $datos = $this->obtenerYValidarDatos();
            $clienteToken = $datos['cliente_token'];
            $registerId = $datos['register_id'];
            $methodId = $datos['payment_method_id'];
            $bookingId = $datos['booking_id'];
            $items = $datos['items'];

            // 3. Validar entidades
            $this->validarCliente($clienteToken);
            $this->validarCaja($registerId);

            // 4. Construir ítems de venta
            $resultadoItems = $this->construirItemsVenta(
                $bookingId,
                $items,
                $clienteToken
            );
            $items = $resultadoItems['items'];
            $total = $resultadoItems['total'];

            if (empty($items)) {
                throw new \Exception('Debes agregar al menos un servicio o producto.');
            }

            // En el método vender(), después de construirItemsVenta()

            $discountAmount = 0;
            $appliedCouponId = null;

            if ($datos['coupon_id']) {
                $couponModel = model(\App\Models\CouponModel::class);
                $coupon = $couponModel->find($datos['coupon_id']);

                // Validar cupón en tiempo real
                if (
                    !$coupon ||
                    !$coupon->is_active ||
                    $coupon->deleted_at ||
                    strtotime($coupon->valid_from) > time() ||
                    strtotime($coupon->valid_until) < time() ||
                    (!is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses)
                ) {
                    throw new \Exception('El cupón ya no es válido.');
                }

                // Verificar que aplique a los servicios del carrito
                $categorias = [];
                foreach ($items as $item) {
                    if ($item['type'] === 'service') {
                        $service = $this->db->table('services')
                            ->select('category')
                            ->where('service_id', $item['service_id'])
                            ->get()
                            ->getRow();
                        if ($service && in_array($service->category, ['salon', 'barre'])) {
                            $categorias[] = $service->category;
                        }
                    }
                }
                $categorias = array_unique($categorias);

                if (empty($categorias)) {
                    throw new \Exception('Los cupones solo aplican a servicios.');
                }

                $ventaType = count($categorias) > 1 ? 'mixed' : $categorias[0];
                if ($ventaType === 'mixed' && $coupon->applies_to !== 'all') {
                    throw new \Exception('Este cupón no aplica a combinaciones de servicios.');
                }
                if ($ventaType !== 'mixed' && $coupon->applies_to !== 'all' && $coupon->applies_to !== $ventaType) {
                    throw new \Exception("El cupón no aplica a este tipo de servicio.");
                }

                // Calcular descuento SOBRE EL TOTAL REAL
                if ($coupon->discount_type === 'percentage') {
                    $discountAmount = round(($total * $coupon->discount_value) / 100, 2);
                } else {
                    $discountAmount = min((float) $coupon->discount_value, $total);
                }

                $appliedCouponId = $coupon->id;
            }

            $finalTotal = max(0, $total - $discountAmount);

            // 5. Procesar venta (con transacción)
            $saleId = $this->procesarVenta(
                $registerId,
                $clienteToken,
                $finalTotal,
                $items,
                $methodId,
                $decoded->user_token,
                $bookingId,
                $appliedCouponId,    
                $discountAmount
            );

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Venta registrada exitosamente.',
                'sale_id' => $saleId
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error en venta: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => $e->getMessage() ?: 'Error al procesar la venta.'
            ]);
        }
    }

    // === 1. Validar permisos ===
    private function validarPermisosVenta(array $roleIds): void
    {
        $rolesPermitidos = [1, 6, 7, 11];
        if (!count(array_intersect($roleIds, $rolesPermitidos))) {
            throw new \Exception('No tienes permiso para realizar ventas.');
        }
    }

    // === 2. Obtener y validar datos ===
    private function obtenerYValidarDatos(): array
    {
        $rules = [
            'cliente_token' => [
                'rules' => 'required|alpha_numeric',
                'errors' => ['required' => 'Selecciona un cliente.', 'alpha_numeric' => 'Cliente no válido.']
            ],
            'register_id' => [
                'rules' => 'required|integer',
                'errors' => ['required' => 'Selecciona una caja abierta.', 'integer' => 'Caja no válida.']
            ],
            'payment_method_id' => [
                'rules' => 'required|in_list[1,7,4,5,6]',
                'errors' => ['required' => 'Selecciona método de pago.']
            ],
            'booking_id' => 'permit_empty|integer',
            'items' => 'permit_empty',
            'coupon_id' => 'permit_empty|integer',
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            $firstError = reset($errors);
            throw new \Exception($firstError);
        }

        return [
            'cliente_token' => $this->request->getPost('cliente_token'),
            'register_id' => (int) $this->request->getPost('register_id'),
            'payment_method_id' => (int) $this->request->getPost('payment_method_id'),
            'booking_id' => $this->request->getPost('booking_id'),
            'items' => $this->request->getPost('items'),
            'coupon_id' => (int) $this->request->getPost('coupon_id') ?: null
        ];
    }

    // === 3. Validar cliente ===
    private function validarCliente(string $clienteToken): void
    {
        $cliente = $this->db->table('users')
            ->where('user_token', $clienteToken)
            ->where('deleted_at', null)
            ->get()
            ->getRow();
        if (!$cliente) {
            throw new \Exception('Cliente no válido.');
        }
    }

    // === 4. Validar caja ===
    private function validarCaja(int $registerId): void
    {
        $caja = $this->db->table('registers')
            ->where('register_id', $registerId)
            ->where('is_active', 1)
            ->get()
            ->getRow();
        if (!$caja || !$this->isCajaAbiertaHoy($registerId)) {
            throw new \Exception('Caja no válida o no abierta hoy.');
        }
    }

    // === 5. Construir ítems de venta ===
    private function construirItemsVenta(
        ?int $bookingId,
        ?array $itemsDelCarrito,
        string $clienteToken
    ): array {
        $items = [];
        $total = 0;

        // 1. Agregar cita 
        if ($bookingId) {
            $cita = $this->db->table('bookings')
                ->where('booking_id', $bookingId)
                ->where('user_token', $clienteToken)
                ->where('status', 'pendiente')
                ->get()
                ->getRow();

            if (!$cita) {
                throw new \Exception('Cita no válida o ya pagada.');
            }

            $service = $this->db->table('services')
                ->where('service_id', $cita->service_id)
                ->get()
                ->getRow();

            if (!$service) {
                throw new \Exception('Servicio de la cita no válido.');
            }

            $items[] = [
                'type' => 'service',
                'service_id' => $cita->service_id,
                'product_id' => null,
                'quantity' => 1,
                'price' => (float) $service->base_price,
                'total' => (float) $service->base_price
            ];
            $total += (float) $service->base_price;
        }

        // 2. Agregar ítems del carrito (productos y servicios adicionales)
        if ($itemsDelCarrito && is_array($itemsDelCarrito)) {
            foreach ($itemsDelCarrito as $item) {
                if (!isset($item['type']) || !isset($item['id']) || !isset($item['quantity'])) {
                    throw new \Exception('Formato de ítem inválido.');
                }

                $quantity = (int) $item['quantity'];
                if ($quantity <= 0) {
                    continue; // o lanza error si prefieres
                }

                if ($item['type'] === 'product') {
                    $product = $this->db->table('products')
                        ->where('product_id', $item['id'])
                        ->where('is_active', 1)
                        ->where('deleted_at', null)
                        ->get()
                        ->getRow();

                    if (!$product) {
                        throw new \Exception('Producto no válido.');
                    }

                    $stock = $this->inventoryService->getCurrentStock($item['id'], 1);
                    if ($stock === null || $stock < $quantity) {
                        throw new \Exception('Stock insuficiente para: ' . $product->name);
                    }

                    $precio = (float) $product->price_per_unit;
                    $items[] = [
                        'type' => 'product',
                        'service_id' => null,
                        'product_id' => $product->product_id,
                        'quantity' => $quantity,
                        'price' => $precio,
                        'total' => $precio * $quantity
                    ];
                    $total += $precio * $quantity;

                } elseif ($item['type'] === 'service') {
                    $service = $this->db->table('services')
                        ->where('service_id', $item['id'])
                        ->where('category', 'salon')
                        ->where('is_active', 1)
                        ->where('deleted_at', null)
                        ->get()
                        ->getRow();

                    if (!$service) {
                        throw new \Exception('Servicio no válido.');
                    }

                    $precio = (float) $service->base_price;
                    $items[] = [
                        'type' => 'service',
                        'service_id' => $service->service_id,
                        'product_id' => null,
                        'quantity' => $quantity,
                        'price' => $precio,
                        'total' => $precio * $quantity
                    ];
                    $total += $precio * $quantity;

                } else {
                    throw new \Exception('Tipo de ítem no soportado: ' . $item['type']);
                }
            }
        }

        return ['items' => $items, 'total' => $total];
    }

    // === 6. Procesar venta (con transacción) ===
    private function procesarVenta(
        int $registerId,
        string $clienteToken,
        float $total,
        array $items,
        int $methodId,
        string $userToken,
        ?int $bookingId,
        ?int $couponId = null,
        float $discountAmount = 0.0
    ): int {
        $this->db->transStart();

        try {
            // Crear venta
            $saleData = [
                'register_id' => $registerId,
                'customer_token' => $clienteToken,
                'service_id' => null,
                'amount' => $total,
                'coupon_id' => $couponId,
                'payment_method_id' => $methodId,
                'created_at' => date('Y-m-d H:i:s')
            ];

            if (!$this->db->table('sales')->insert($saleData)) {
                throw new \Exception('Error al insertar la venta.');
            }

            $saleId = $this->db->insertID();
            if (!$saleId) {
                throw new \Exception('No se pudo obtener el ID de la venta.');
            }

            // Registrar ítems
            $itemsToInsert = [];
            foreach ($items as $item) {
                $itemsToInsert[] = [
                    'sale_id' => $saleId,
                    'type' => $item['type'],
                    'service_id' => $item['service_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price_per_unit' => $item['price'],
                    'total_price' => $item['total']
                ];
            }
            $this->db->table('sale_items')->insertBatch($itemsToInsert);

            // Registrar pago
            $this->db->table('payments')->insert([
                'sale_id' => $saleId,
                'booking_id' => $bookingId ?: null,
                'amount' => $total,
                'payment_method_id' => $methodId,
                'coupon_id' => $couponId,
                'status' => 'completed',
                'sede_id' => 1,
                'created_by_user_token' => $userToken,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            // Si se usó cupón, incrementar contador
            if ($couponId) {
                $this->db->table('coupons')
                    ->where('id', $couponId)
                    ->set('used_count', 'used_count + 1', false)
                    ->update();
            }

            // Descontar stock
            foreach ($items as $item) {
                if ($item['type'] === 'product') {
                    if (
                        !$this->inventoryService->recordExit(
                            $item['product_id'],
                            1,
                            $item['quantity'],
                            $userToken,
                            'Venta en caja',
                            $saleId
                        )
                    ) {
                        throw new \Exception('Error al descontar stock del producto.');
                    }
                }
            }

            // Marcar cita como completada
            if ($bookingId) {
                $this->db->table('bookings')
                    ->update(['status' => 'completada'], ['booking_id' => $bookingId]);
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }
            $this->db->transComplete();

            return $saleId;

        } catch (\Exception $e) {
            $this->db->transRollback();
            throw $e;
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

    public function listarProductos()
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

        // Solo roles permitidos
        $userRoles = $this->userService->getUserRolesAndProfile($decoded->user_token);
        $roleIds = array_column($userRoles, 'role_id');
        $rolesPermitidos = [1, 6, 7, 11];
        if (!count(array_intersect($roleIds, $rolesPermitidos))) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No tienes permiso.'
            ]);
        }

        // Obtener productos activos con stock
        $productos = $this->db->table('products p')
            ->select('p.product_id, p.name, p.brand, p.price_per_unit, i.current_stock')
            ->join('inventory i', 'i.product_id = p.product_id AND i.sede_id = 1', 'left')
            ->where('p.sede_id', 1)
            ->where('p.is_active', 1)
            ->where('p.deleted_at', null)
            ->orderBy('p.name', 'ASC')
            ->get()
            ->getResult();

        $data = [];
        foreach ($productos as $p) {
            $data[] = [
                'product_id' => $p->product_id,
                'name' => $p->name . ($p->brand ? ' - ' . $p->brand : ''),
                'sale_price' => $p->price_per_unit, // tu vista espera `sale_price`
                'current_stock' => (float) ($p->current_stock ?? 0)
            ];
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $data
        ]);
    }

    public function listarServicios()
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

        // Solo roles permitidos
        $userRoles = $this->userService->getUserRolesAndProfile($decoded->user_token);
        $roleIds = array_column($userRoles, 'role_id');
        $rolesPermitidos = [1, 6, 7, 11];
        if (!count(array_intersect($roleIds, $rolesPermitidos))) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'No tienes permiso.'
            ]);
        }

        // Obtener servicios de peluquería activos
        $servicios = $this->db->table('services')
            ->select('service_id, name, base_price, duration_minutes')
            ->where('category', 'salon')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('name', 'ASC')
            ->get()
            ->getResult();

        $data = [];
        foreach ($servicios as $s) {
            $data[] = [
                'service_id' => $s->service_id,
                'name' => $s->name,
                'base_price' => $s->base_price,
                'duration_minutes' => $s->duration_minutes
            ];
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $data
        ]);
    }

}