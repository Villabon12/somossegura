<?php

namespace App\Controllers\Clientes;
use App\Controllers\BaseController;
use App\Models\PaymentMethodModel;
use App\Models\PaymentModel;
use App\Models\ServiceModel;
use App\Services\UserService;
use App\Services\WalletService;
use CodeIgniter\Exceptions\PageNotFoundException;

use MercadoPago\MercadoPagoConfig;
use MercadoPago\Client\Preference\PreferenceClient;


class Billetera extends BaseController
{
    protected $userService;
    protected $paymentModel;
    protected $db;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->paymentModel = new PaymentModel();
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

        $methods = $this->db->table('payment_methods')
            ->where('is_active', 1)
            ->where('method_id', '!= 3') // Excluir mercadopago
            ->orderBy('name', 'ASC')
            ->get()
            ->getResult();

        $data = [
            'title' => 'Recargar Billetera Cliente',
            'user_token' => $userToken,
            'body' => 'recargar_billetera_cliente',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
            'paymentMethods' => $methods,
        ];

        return renderLayout('Dashboard/Cliente/view_recargar_billetera', $data, 'dashboard');
    }
    public function clases()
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
            'title' => 'Recargar Billetera Cliente',
            'user_token' => $userToken,
            'body' => 'mis_clases_barre',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Barre/view_mis_clases', $data, 'dashboard');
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
            'title' => 'Billetera Virtual',
            'user_token' => $userToken,
            'body' => 'billetera_virtual',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Cliente/view_billetera_virtual', $data, 'dashboard');
    }

    public function getPaymentMethods()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $paymentMethodModel = new PaymentMethodModel();
        $methods = $paymentMethodModel->where('is_active', 1)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $methods]);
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
        $total = (clone $this->userService->getBaseQuery())->countAllResults(false);

        // Contar total CON filtro
        $filtered = (clone $this->userService->getBaseQuery($search))->countAllResults(false);

        // Obtener resultados
        $results = $this->userService->getBaseQuery($search)
            ->orderBy('u.full_name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        // Formatear datos
        $data = [];
        foreach ($results as $user) {
            $data[] = [
                'user_token' => $user->user_token,
                'full_name' => $user->full_name,
                'user' => $user->user,
                'saldo_actual' => number_format((float) $user->saldo_actual, 0, ',', '.'),
                'ultima_recarga' => $user->ultima_recarga
                    ? date('Y-m-d H:i', strtotime($user->ultima_recarga))
                    : 'Nunca',
            ];
        }

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $data
        ]);
    }

    public function recargar()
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

        // Validación de datos
        $rules = [
            'user_token' => [
                'rules' => 'required|alpha_numeric',
                'errors' => [
                    'required' => 'Debes seleccionar un cliente para recargar.',
                    'alpha_numeric' => 'El identificador del cliente no es válido.'
                ]
            ],
            'amount' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'El monto de la recarga es obligatorio.',
                    'numeric' => 'El monto debe ser un número válido (ej: 5, 10, 15.5).',
                    'greater_than' => 'El monto debe ser mayor que cero.'
                ]
            ],
            'payment_method_id' => [
                'rules' => 'required|integer|is_not_unique[payment_methods.method_id]',
                'errors' => [
                    'required' => 'Debes seleccionar un método de pago.',
                    'integer' => 'El método de pago seleccionado no es válido.',
                    'is_not_unique' => 'El método de pago seleccionado no existe. Por favor, elige uno de la lista.'
                ]
            ],
            'reason' => [
                'rules' => 'permit_empty|string|max_length[255]',
                'errors' => [
                    'max_length' => 'La observación no puede exceder los 255 caracteres.'
                ]
            ]
        ];

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        // Obtener datos
        $userToken = $data['user_token'];
        $amount = (float) $data['amount'];
        $methodId = (int) $data['payment_method_id'];
        $reason = $data['reason'] ?? 'Recarga en punto físico';

        // Obtener sede del staff logueado (asumiendo que el JWT tiene sede o rol)
        $sedeId = 1; // ← Ajusta según tu lógica (puedes obtenerla del JWT o de user_roles)

        // Iniciar transacción
        $this->db->transStart();

        try {
            // 2. Registrar el pago
            $paymentData = [
                'amount' => $amount,
                'payment_method_id' => $methodId,
                'status' => 'completado',
                'sede_id' => $sedeId,
                'created_by_user_token' => $this->request->jwt->user_token, // staff que recargó
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->paymentModel->insert($paymentData);
            $paymentId = $this->paymentModel->getInsertID();
            if (!$paymentId) {
                throw new \Exception('Error al registrar el pago.');
            }
            // 1. Añadir saldo a la billetera
            if (!WalletService::addBalance($userToken, $amount, $sedeId, $reason, $paymentId)) {
                throw new \Exception('Error al crear el saldo en la billetera.');
            }

            // Confirmar transacción
            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }

            $this->db->transComplete();

            return $this->response->setJSON([
                'status' => true,
                'message' => 'Saldo recargado exitosamente.'
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al recargar billetera: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al recargar el saldo. Intente nuevamente.'
            ]);
        }
    }

    public function historial()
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

        $userToken = $this->request->getGet('user_token');
        if (!$userToken) {
            return $this->response->setJSON(['status' => false, 'message' => 'Cliente no especificado.']);
        }

        // Obtener últimas 25 recargas (solo de credit_balances)
        $recargas = $this->db->table('credit_balances cb')
            ->select('
            cb.created_at,
            cb.amount,
            cb.reason,
            pm.name as method_name,
            u.full_name as staff_name
        ')
            ->where('cb.user_token', $userToken)
            ->where('cb.deleted_at', null)
            ->where('cb.is_cancelled', 0)
            ->join('payments p', 'cb.payment_id = p.payment_id')
            ->join('payment_methods pm', 'p.payment_method_id = pm.method_id')
            ->join('users u', 'p.created_by_user_token = u.user_token')
            ->orderBy('cb.created_at', 'DESC')
            ->limit(25)
            ->get()
            ->getResult();

        return $this->response->setJSON([
            'status' => true,
            'data' => $recargas
        ]);
    }

    public function saldo()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $userToken = $this->request->jwt->user_token;
        $saldo = $this->db->table('credit_balances')
            ->select('COALESCE(SUM(amount), 0) as total')
            ->where('user_token', $userToken)
            ->where('is_redeemed', 0)
            ->where('is_cancelled', 0)
            ->get()
            ->getRow()
            ->total;

        return $this->response->setJSON([
            'status' => true,
            'saldo' => (float) $saldo
        ]);
    }

    public function clasesDisponibles()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false, 'message' => 'Sesión inválida.']);
        }

        $userToken = $decoded->user_token;

        // 1. Total de clases compradas (paquetes activos)
        $totalComprado = $this->db->table('credit_balances')
            ->select('COALESCE(SUM(class_quota), 0) as total')
            ->where('user_token', $userToken)
            ->where('is_redeemed', 0)
            ->where('is_cancelled', 0)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRow()
            ->total ?? 0;

        // 2. Total de clases ya usadas (reservas confirmadas o pendientes, no canceladas)
        $totalUsado = $this->db->table('bookings')
            ->where('user_token', $userToken)
            ->where('status !=', 'cancelada') // o 'cancelled', según tu lógica
            ->where('deleted_at IS NULL')
            ->countAllResults();

        $saldoDisponible = max(0, (int) $totalComprado - (int) $totalUsado);

        return $this->response->setJSON([
            'status' => true,
            'clases' => $saldoDisponible,
            'compradas' => (int) $totalComprado,
            'usadas' => (int) $totalUsado
        ]);
    }

    public function historialRedenciones()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON(['status' => false]);
        }

        $userToken = $decoded->user_token;
        $hoy = date('Y-m-d');

        $redenciones = $this->db->table('bookings b')
            ->select('b.booking_date, b.start_time, ss.class_name as service_name')
            ->join('service_schedules ss', 'ss.schedule_id = b.schedule_id')
            ->where('b.user_token', $userToken)
            ->where('b.status !=', 'cancelada')
            ->where('b.booking_date <=', $hoy)
            ->where('b.deleted_at IS NULL')
            ->orderBy('b.booking_date', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        return $this->response->setJSON(['status' => true, 'data' => $redenciones]);
    }

    public function paquetesDisponibles()
    {
        $serviceModel = new ServiceModel();
        $services = $serviceModel
            ->where('category', 'barre')
            ->where('is_active', 1)
            ->orderBy('base_price', 'ASC')
            ->findAll();

        $data = array_map(function ($s) {
            return [
                'id' => $s->service_id,
                'name' => $s->name,
                'price' => (float) $s->base_price,
                'desc' => $s->description ?? ''
            ];
        }, $services);

        return $this->response->setJSON(['status' => true, 'data' => $data]);
    }

    public function transacciones()
    {
        $decoded = $this->request->jwt ?? null;
        if (!$decoded || !isset($decoded->user_token)) {
            return $this->response->setStatusCode(401)->setJSON([
                'status' => false,
                'message' => 'Sesión inválida.'
            ]);
        }
        $userToken = $this->request->jwt->user_token;
        $transacciones = $this->db->table('credit_balances')
            ->select('amount, reason, created_at')
            ->where('user_token', $userToken)
            ->where('is_cancelled', 0)
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResult();

        // Formatear fecha
        foreach ($transacciones as $tx) {
            $tx->created_at = date('d M, g:i A', strtotime($tx->created_at));
        }

        return $this->response->setJSON([
            'status' => true,
            'data' => $transacciones
        ]);
    }

    public function recargarCliente()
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

        $rules = [
            'amount' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'El monto de la recarga es obligatorio.',
                    'numeric' => 'El monto debe ser un número válido (ej: 5, 10, 15.5).',
                    'greater_than' => 'El monto debe ser mayor que cero.'
                ]
            ],
            'payment_method_id' => [
                'rules' => 'required|integer|is_not_unique[payment_methods.method_id]',
                'errors' => [
                    'required' => 'Debes seleccionar un método de pago.',
                    'integer' => 'El método de pago seleccionado no es válido.',
                    'is_not_unique' => 'El método de pago seleccionado no existe. Por favor, elige uno de la lista.'
                ]
            ],
            'reason' => [
                'rules' => 'permit_empty|string|max_length[255]',
                'errors' => [
                    'max_length' => 'La observación no puede exceder los 255 caracteres.'
                ]
            ]
        ];

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $amount = (float) $data['amount'];
        $methodId = (int) $data['payment_method_id'];
        $sedeId = 1; // ajusta según tu lógica

        // Validar archivo si es transferencia
        $comprobantePath = null;
        if ($methodId === 2) {
            $file = $this->request->getFile('comprobante');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Comprobante inválido.']);
            }

            // Validar tipo de archivo
            $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
            $extension = strtolower($file->getClientExtension());
            if (!in_array($extension, $allowedTypes)) {
                return $this->response->setJSON(['status' => false, 'message' => 'Formato no permitido. Usa JPG, PNG o PDF.']);
            }

            // Subir archivo
            $uploadPath = FCPATH . 'assets/uploads/comprobantes/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = 'comprobante_' . uniqid() . '.' . $extension;
            if (!$file->move($uploadPath, $newName)) {
                return $this->response->setJSON(['status' => false, 'message' => 'Error al subir el comprobante.']);
            }

            $comprobantePath = 'assets/uploads/comprobantes/' . $newName;
        }

        // Iniciar transacción
        $this->db->transStart();

        try {
            // 1. Registrar pago
            $paymentData = [
                'amount' => $amount,
                'payment_method_id' => $methodId,
                'status' => 'pendiente',
                'sede_id' => $sedeId,
                'created_by_user_token' => $this->request->jwt->user_token,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->paymentModel->insert($paymentData);
            $paymentId = $this->paymentModel->getInsertID();

            if (!$paymentId) {
                throw new \Exception('Error al registrar el pago.');
            }

            // 2. Si es transferencia, guardar comprobante
            if ($methodId === 2 && $comprobantePath) {
                $this->db->table('payment_evidences')->insert([
                    'payment_id' => $paymentId,
                    'file_path' => $comprobantePath,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new \Exception('Error en la transacción.');
            }

            $this->db->transComplete();

            $message = 'Comprobante subido. Espera la aprobación.';

            return $this->response->setJSON([
                'status' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Error al recargar billetera: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Error al procesar la recarga.'
            ]);
        }
    }

    public function comprarClase()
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

        $userToken = $decoded->user_token;
        $sedeId = 1;

        // Validar entrada
        $rules = [
            'service_id' => [
                'rules' => 'required|integer',
                'errors' => [
                    'required' => 'Debes seleccionar un paquete o servicio.',
                    'integer' => 'El servicio seleccionado no es válido.'
                ]
            ],
            'payment_method_id' => [
                'rules' => 'required|in_list[2,3]',
                'errors' => [
                    'required' => 'Debes seleccionar un método de pago.',
                    'in_list' => 'Solo están disponibles los pagos por transferencia o Mercado Pago.'
                ]
            ],
            'coupon_id' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $serviceId = (int) $this->request->getPost('service_id');
        $methodId = (int) $this->request->getPost('payment_method_id');

        // Obtener servicio
        $serviceModel = new ServiceModel();
        $service = $serviceModel->find($serviceId);

        if (!$service || $service->category !== 'barre' || !$service->is_active) {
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
        
        $amount = $finalAmount;

        if ($methodId === 3) {
            try {
                $config = new \Config\MercadoPago();
                MercadoPagoConfig::setAccessToken($config->getAccessToken());

                $client = new PreferenceClient();

                $preference = $client->create([
                    "items" => [
                        [
                            "title" => $service->name,
                            "quantity" => 1,
                            "unit_price" => (float) $amount,
                            "currency_id" => "COP"
                        ]
                    ],
                    "back_urls" => [
                        "success" => base_url('billetera/mi-billetera'),
                        "failure" => base_url('billetera/mi-billetera'),
                        "pending" => base_url('billetera/mi-billetera')
                    ],
                    "auto_return" => "approved",
                    "external_reference" => json_encode([
                        'user_token' => $userToken,
                        'service_id' => $serviceId,
                        'amount' => $amount,
                        'coupon_id' => $appliedCouponId,
                        'class_quota' => $service->class_quota,
                        'sede_id' => $sedeId
                    ]),
                    'notification_url' => base_url('webhook')
                ]);

                return $this->response->setJSON([
                    'status' => true,
                    'redirect' => $preference->init_point
                ]);

            } catch (\MercadoPago\Exceptions\MPApiException $e) {
                // Error de la API (token, validación, etc.)
                $apiError = $e->getApiResponse();
                log_message('error', 'MP API Error: ' . json_encode($apiError));
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Error en Mercado Pago: ' . ($apiError['message'] ?? 'Desconocido')
                ]);

            } catch (\Exception $e) {
                // Otros errores (red, SDK, etc.)
                log_message('error', 'MP Exception: ' . $e->getMessage());
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'No se pudo conectar con Mercado Pago. Inténtalo más tarde.'
                ]);
            }
        } elseif ($methodId === 2) {
            // === TRANSFERENCIA BANCARIA ===
            $file = $this->request->getFile('comprobante');
            if (!$file || !$file->isValid()) {
                return $this->response->setJSON(['status' => false, 'message' => 'Comprobante inválido.']);
            }

            $allowedTypes = ['jpg', 'jpeg', 'png', 'pdf'];
            $extension = strtolower($file->getClientExtension());
            if (!in_array($extension, $allowedTypes)) {
                return $this->response->setJSON(['status' => false, 'message' => 'Formato no permitido. Usa JPG, PNG o PDF.']);
            }

            $uploadPath = FCPATH . 'assets/uploads/comprobantes/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = 'comprobante_' . uniqid() . '.' . $extension;
            if (!$file->move($uploadPath, $newName)) {
                return $this->response->setJSON(['status' => false, 'message' => 'Error al subir el comprobante.']);
            }

            $comprobantePath = 'assets/uploads/comprobantes/' . $newName;

            $this->db->transStart();

            try {
                // Registrar pago pendiente
                $paymentData = [
                    'amount' => $amount,
                    'payment_method_id' => $methodId,
                    'status' => 'pendiente',
                    'sede_id' => $sedeId,
                    'service_id' => $serviceId,
                    'coupon_id' => $appliedCouponId,
                    'created_by_user_token' => $userToken,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                $this->paymentModel->insert($paymentData);
                $paymentId = $this->paymentModel->getInsertID();

                if (!$paymentId) {
                    throw new \Exception('Error al registrar el pago.');
                }

                // Guardar evidencia
                $this->db->table('payment_evidences')->insert([
                    'payment_id' => $paymentId,
                    'file_path' => $comprobantePath,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                if ($this->db->transStatus() === false) {
                    throw new \Exception('Error en la transacción.');
                }

                $this->db->transComplete();

                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Comprobante recibido. Espera la aprobación de tu pago.'
                ]);

            } catch (\Exception $e) {
                $this->db->transRollback();
                log_message('error', 'Error transferencia: ' . $e->getMessage());
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'Error al procesar la compra.'
                ]);
            }
        }

        return $this->response->setJSON(['status' => false, 'message' => 'Método de pago no soportado.']);
    }

    public function serviciosCompra()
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

        // Reutiliza tu modelo existente
        $serviceModel = new ServiceModel();
        $services = $serviceModel
            ->where('category', 'barre')
            ->where('is_active', 1)
            ->orderBy('base_price', 'ASC')
            ->findAll();

        // Formatear para el frontend
        $data = array_map(function ($s) {
            return [
                'id' => $s->service_id,
                'name' => $s->name,
                'price' => (float) $s->base_price,
                'desc' => $s->description ?? 'Clase de barre'
            ];
        }, $services);

        return $this->response->setJSON(['status' => true, 'data' => $data]);
    }
}