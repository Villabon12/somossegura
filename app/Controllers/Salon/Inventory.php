<?php

namespace App\Controllers\Salon;

use App\Controllers\BaseController;
use App\Services\InventoryService;
use App\Models\ProductModel;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Inventory extends BaseController
{
    protected $userService;
    protected InventoryService $inventoryService;
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->inventoryService = new InventoryService();
        $this->productModel = new ProductModel();
    }

    // === Vista principal: registrar entrada ===
    public function entrada()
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
        // Cargar productos activos para el select
        $products = $this->productModel
            ->select('product_id, name, brand')
            ->where('sede_id', 1)
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->orderBy('name', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Registrar Entrada de Inventario',
            'user_token' => $decoded->user_token,
            'products' => $products,
            'role_ids' => $roleIds,
            'user_roles' => $userRoles,
            'body' => 'salon_inventario_entrada',
        ];

        return renderLayout('Dashboard/Salon/view_inventario_entrada', $data, 'dashboard');
    }

    // === Guardar entrada (AJAX) ===
    public function guardarEntrada()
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

        // Validación
        $rules = [
            'product_id' => [
                'rules' => 'required|integer',
                'errors' => ['required' => 'Selecciona un producto.']
            ],
            'quantity' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'La cantidad es obligatoria.',
                    'numeric' => 'La cantidad debe ser un número válido.',
                    'greater_than' => 'La cantidad debe ser mayor a 0.'
                ]
            ],
            'notes' => 'permit_empty|string'
        ];

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $movementId = $this->inventoryService->recordEntry(
            (int)$data['product_id'],
            1, // sedeId
            (float)$data['quantity'],
            $userToken,
            $data['notes'] ?? null
        );

        if ($movementId) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Entrada registrada exitosamente.'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al registrar la entrada. Intente nuevamente.'
        ]);
    }
}