<?php

namespace App\Controllers\Salon;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Services\ProductService;
use App\Services\UserService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    protected ProductService $productService;
    protected $userService;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->productService = new ProductService();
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
            'title' => 'Gestión de Productos - Peluquería',
            'user_token' => $userToken,
            'body' => 'salon_gestionar_productos',
            'user_roles' => $userRoles,
            'role_ids' => $roleIds,
        ];

        return renderLayout('Dashboard/Salon/view_gestionar_productos', $data, 'dashboard');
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

        $draw = (int) $this->request->getPost('draw');
        $start = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $search = trim($this->request->getPost('search')['value'] ?? '');
        $sedeId = 1; // ← Puedes obtenerlo del token o sesión más adelante

        $total = $this->productService->getProductsQuery('', $sedeId)->countAllResults(false);
        $filtered = $this->productService->getProductsQuery($search, $sedeId)->countAllResults(false);
        $results = $this->productService->getProductsQuery($search, $sedeId)
            ->orderBy('p.name', 'ASC')
            ->limit($length, $start)
            ->get()
            ->getResult();

        $data = [];
        foreach ($results as $row) {
            $data[] = [
                'product_id' => $row->product_id,
                'name' => $row->name,
                'brand' => $row->brand ?? '—',
                'unit_type' => $row->unit_type ?? 'unidad',
                'price_per_unit' => $row->price_per_unit ?? 0,
                'current_stock' => $row->current_stock ?? 0,
                'min_stock_alert' => $row->min_stock_alert ?? 0,
                'is_active' => (bool) ($row->is_active ?? true),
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

        $productId = $this->request->getPost('product_id');
        $isUpdate = !empty($productId);

        // Validación
        $rules = [
            'name' => [
                'rules' => 'required|min_length[2]|max_length[150]',
                'errors' => [
                    'required' => 'El nombre del producto es obligatorio.',
                    'min_length' => 'El nombre debe tener al menos 2 caracteres.',
                    'max_length' => 'El nombre es demasiado largo.'
                ]
            ],
            'price_per_unit' => [
                'rules' => 'required|numeric|greater_than_equal_to[0]',
                'errors' => [
                    'required' => 'El precio es obligatorio.',
                    'numeric' => 'El precio debe ser un número válido.',
                    'greater_than_equal_to' => 'El precio no puede ser negativo.'
                ]
            ],
            'unit_type' => 'permit_empty|string',
            'brand' => 'permit_empty|string',
            'is_active' => 'permit_empty|in_list[0,1]',
            'initial_stock' => 'permit_empty|numeric|greater_than_equal_to[0]',
            'min_stock_alert' => 'permit_empty|numeric|greater_than_equal_to[0]',
        ];

        if ($isUpdate) {
            $rules['product_id'] = 'required|integer';
        }

        $data = $this->request->getPost(array_keys($rules));

        if (!$this->validateData($data, $rules)) {
            return $this->response->setJSON([
                'status' => false,
                'errors' => $this->validator->getErrors()
            ]);
        }

        $sedeId = 1; // ← Ajustar según tu lógica de sedes
        $productData = [
            'name' => $data['name'],
            'brand' => $data['brand'] ?? null,
            'unit_type' => $data['unit_type'] ?? 'unidad',
            'price_per_unit' => (float) $data['price_per_unit'],
            'is_active' => isset($data['is_active']) ? (bool) (int) $data['is_active'] : true,
        ];

        $inventoryData = [
            'min_stock_alert' => (float) ($data['min_stock_alert'] ?? 0),
        ];

        if ($isUpdate) {
            // Actualizar
            if (
                $this->productService->updateProductWithInventory(
                    (int) $productId,
                    $productData,
                    $inventoryData,
                    $sedeId
                )
            ) {
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Producto actualizado exitosamente.'
                ]);
            }
        } else {
            // Crear
            $productData['initial_stock'] = (float) ($data['initial_stock'] ?? 0);
            if ($this->productService->createProductWithInventory($productData, $sedeId)) {
                return $this->response->setJSON([
                    'status' => true,
                    'message' => 'Producto creado exitosamente.'
                ]);
            }
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'Error al guardar el producto. Intente nuevamente.'
        ]);
    }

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

        $productId = $this->request->getPost('product_id');
        if (empty($productId)) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ID del producto es requerido.'
            ]);
        }

        $model = model(ProductModel::class);
        if ($model->delete((int) $productId)) {
            return $this->response->setJSON([
                'status' => true,
                'message' => 'Producto eliminado exitosamente.'
            ]);
        }

        return $this->response->setJSON([
            'status' => false,
            'message' => 'No se pudo eliminar el producto.'
        ]);
    }
}