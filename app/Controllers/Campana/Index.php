<?php

namespace App\Controllers\Campana;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Index extends BaseController
{
    protected $userService;
    protected $db;

    public function __construct()
    {
        $this->userService = new \App\Services\UserService();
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
            'title' => 'Gestionar Cupones',
            'user_token' => $userToken,
            'body' => 'gestionar_cupones',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Campana/view_gestionar_cupones', $data, 'dashboard');
    }

    // === LISTADO PARA DATATABLES ===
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
        $search = trim($this->request->getPost('search')['value'] ?? '');

        // Construir consulta base
        $builder = $this->db->table('coupons c')
            ->select('
                c.id,
                c.code,
                c.description,
                c.discount_type,
                c.discount_value,
                c.applies_to,
                c.valid_from,
                c.valid_until,
                c.max_uses,
                c.used_count,
                c.is_active
            ')
            ->where('c.deleted_at', null);

        // Aplicar búsqueda
        if ($search) {
            $builder->groupStart()
                ->like('c.code', $search)
                ->orLike('c.description', $search)
                ->groupEnd();
        }

        // Contar totales
        $total = $this->db->table('coupons')->where('deleted_at', null)->countAllResults();
        $filtered = (clone $builder)->countAllResults(false);

        // Obtener resultados
        $results = (clone $builder)
            ->orderBy('c.created_at', 'DESC')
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

    // === GUARDAR (CREAR / ACTUALIZAR) ===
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

        $couponId = $this->request->getPost('coupon_id');
        $isUpdate = !empty($couponId);

        // Validación
        $rules = [
            'code' => [
                'rules' => 'required|alpha_numeric_space|max_length[50]|is_unique[coupons.code,id,' . ($isUpdate ? $couponId : '') . ',deleted_at,null]',
                'errors' => [
                    'required' => 'El código es obligatorio.',
                    'alpha_numeric_space' => 'Solo letras, números y espacios.',
                    'max_length' => 'Máximo 50 caracteres.',
                    'is_unique' => 'Este código ya está en uso.'
                ]
            ],
            'discount_type' => 'required|in_list[percentage,fixed]',
            'discount_value' => 'required|greater_than_equal_to[0.01]',
            'applies_to' => 'required|in_list[all,salon,barre]',
            'valid_until' => 'required',
            'valid_from' => 'required',
        ];

        $data = [
            'code' => $this->request->getPost('code'),
            'description' => $this->request->getPost('description') ?: null,
            'discount_type' => $this->request->getPost('discount_type'),
            'discount_value' => (float) $this->request->getPost('discount_value'),
            'applies_to' => $this->request->getPost('applies_to'),
            'valid_from' => $this->request->getPost('valid_from'),
            'valid_until' => $this->request->getPost('valid_until'),
            'max_uses' => ($v = $this->request->getPost('max_uses')) ? (int) $v : null,
            'is_active' => (bool) $this->request->getPost('is_active'),
        ];

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        // === VALIDACIÓN MANUAL DE FECHAS ===
        $validFrom = $this->request->getPost('valid_from');
        $validUntil = $this->request->getPost('valid_until');

        // Convertir a timestamps para comparar
        $fromTime = strtotime($validFrom);
        $untilTime = strtotime($validUntil);

        if ($fromTime === false || $untilTime === false) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => ['valid_from' => 'Formato de fecha inválido.']
            ]);
        }

        if ($untilTime <= $fromTime) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => ['valid_until' => 'La fecha de expiración debe ser posterior a la de inicio.']
            ]);
        }

        // Si es creación, inicializar used_count
        if (!$isUpdate) {
            $data['used_count'] = 0;
        }

        try {
            if ($isUpdate) {
                $this->db->table('coupons')->update($data, ['id' => $couponId]);
                $message = 'Cupón actualizado exitosamente.';
            } else {
                $this->db->table('coupons')->insert($data);
                $message = 'Cupón creado exitosamente.';
            }

            return $this->response->setJSON(['status' => true, 'message' => $message]);

        } catch (\Exception $e) {
            log_message('error', 'Error al guardar cupón: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al guardar el cupón. Intente nuevamente.'
            ]);
        }
    }

    // === ELIMINAR (soft-delete) ===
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

        $id = (int) $this->request->getPost('id');
        if (!$id) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ID del cupón es requerido.'
            ]);
        }

        try {
            $this->db->table('coupons')
                ->where('id', $id)
                ->where('deleted_at', null)
                ->update(['deleted_at' => date('Y-m-d H:i:s')]);

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Cupón eliminado exitosamente.'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error al eliminar cupón: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al eliminar el cupón.'
            ]);
        }
    }

    // === VALIDAR CUPÓN (para usar desde otros controladores) ===
    public function validarCupon()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $code = trim($this->request->getPost('code') ?? '');
        $serviceId = (int) $this->request->getPost('service_id');

        if (!$code || !$serviceId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Código de cupón y servicio son requeridos.'
            ]);
        }

        // Obtener servicio (base_price + category)
        $service = $this->db->table('services')
            ->select('base_price, category')
            ->where('service_id', $serviceId)
            ->where('is_active', 1)
            ->get()
            ->getRow();

        if (!$service) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Servicio no válido.'
            ]);
        }

        $serviceType = $service->category;
        $basePrice = (float) $service->base_price;

        if (!in_array($serviceType, ['salon', 'barre'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tipo de servicio no compatible con cupones.'
            ]);
        }

        $now = date('Y-m-d H:i:s');

        $coupon = $this->db->table('coupons')
            ->where('code', $code)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->where('valid_from <=', $now)
            ->where('valid_until >=', $now)
            ->groupStart()
            ->where('max_uses IS NULL')
            ->orWhere('used_count < max_uses')
            ->groupEnd()
            ->groupStart()
            ->where('applies_to', 'all')
            ->orWhere('applies_to', $serviceType)
            ->groupEnd()
            ->get()
            ->getRow();

        if (!$coupon) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cupón inválido, expirado o no aplicable.'
            ]);
        }

        // === CALCULAR DESCUENTO ===
        $discountAmount = 0;
        $finalAmount = $basePrice;

        if ($coupon->discount_type === 'percentage') {
            $discountAmount = round(($basePrice * $coupon->discount_value) / 100, 2);
        } else {
            $discountAmount = min((float) $coupon->discount_value, $basePrice);
        }

        $finalAmount = max(0, $basePrice - $discountAmount);

        return $this->response->setJSON([
            'status' => true,
            'coupon_id' => (int) $coupon->id,
            'discount_type' => $coupon->discount_type,
            'discount_value' => (float) $coupon->discount_value, // % o monto fijo
            'discount_amount' => $discountAmount,                 // ahorro en $
            'original_amount' => $basePrice,                      // precio original
            'final_amount' => $finalAmount,                       // precio final
            'message' => 'Cupón válido.'
        ]);
    }

    public function validarCuponCarrito()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false]);
        }

        $code = trim($this->request->getPost('code') ?? '');
        $services = $this->request->getPost('services'); // array de { id, price }

        if (!$code || !$services || !is_array($services) || count($services) === 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Código de cupón y servicios son requeridos.'
            ]);
        }

        // Obtener categorías y validar servicios
        $serviceIds = array_column($services, 'id');
        $servicesDb = $this->db->table('services')
            ->select('service_id, category, base_price')
            ->whereIn('service_id', $serviceIds)
            ->where('is_active', 1)
            ->get()
            ->getResult();

        if (count($servicesDb) !== count($serviceIds)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Uno o más servicios no son válidos.'
            ]);
        }

        // Mapear ID → categoría
        $serviceMap = [];
        foreach ($servicesDb as $s) {
            $serviceMap[$s->service_id] = [
                'category' => $s->category,
                'base_price' => (float) $s->base_price
            ];
        }

        // Validar categorías
        $categories = [];
        $totalAmount = 0;

        foreach ($services as $item) {
            $id = (int) $item['id'];
            $price = (float) $item['price'];

            if (!isset($serviceMap[$id])) {
                return $this->response->setJSON(['status' => false, 'message' => 'Servicio no válido.']);
            }

            $category = $serviceMap[$id]['category'];
            if (!in_array($category, ['salon', 'barre'])) {
                return $this->response->setJSON(['status' => false, 'message' => 'Servicio no compatible con cupones.']);
            }

            $categories[] = $category;
            $totalAmount += $price;
        }

        $uniqueCategories = array_unique($categories);
        $serviceType = null;

        if (count($uniqueCategories) === 1) {
            $serviceType = $uniqueCategories[0];
        } elseif (count($uniqueCategories) > 1) {
            $serviceType = 'mixed';
        } else {
            return $this->response->setJSON(['status' => false, 'message' => 'Error al determinar tipo de servicio.']);
        }

        // Validar cupón
        $now = date('Y-m-d H:i:s');
        $coupon = $this->db->table('coupons')
            ->where('code', $code)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->where('valid_from <=', $now)
            ->where('valid_until >=', $now)
            ->groupStart()
            ->where('max_uses IS NULL')
            ->orWhere('used_count < max_uses')
            ->groupEnd()
            ->groupStart()
            ->where('applies_to', 'all')
            ->orWhere('applies_to', $serviceType === 'mixed' ? 'invalid' : $serviceType) // si es mixed, solo acepta 'all'
            ->groupEnd()
            ->get()
            ->getRow();

        if (!$coupon) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Cupón inválido, expirado o no aplicable a esta combinación de servicios.'
            ]);
        }

        // Calcular descuento sobre el TOTAL
        $discountAmount = 0;
        $finalAmount = $totalAmount;

        if ($coupon->discount_type === 'percentage') {
            $discountAmount = round(($totalAmount * $coupon->discount_value) / 100, 2);
        } else {
            $discountAmount = min((float) $coupon->discount_value, $totalAmount);
        }

        $finalAmount = max(0, $totalAmount - $discountAmount);

        return $this->response->setJSON([
            'status' => true,
            'coupon_id' => (int) $coupon->id,
            'discount_type' => $coupon->discount_type,
            'discount_value' => (float) $coupon->discount_value,
            'discount_amount' => $discountAmount,
            'original_amount' => $totalAmount,
            'final_amount' => $finalAmount,
            'message' => 'Cupón válido.'
        ]);
    }
}