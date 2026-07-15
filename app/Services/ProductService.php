<?php

namespace App\Services;

use App\Models\ProductModel;
use App\Models\InventoryModel;
use CodeIgniter\Database\Exceptions\DataException;

class ProductService
{
    protected ProductModel $productModel;
    protected InventoryModel $inventoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->inventoryModel = new InventoryModel();
    }

    /**
     * Devuelve una consulta base para productos (con join a inventario)
     */
    public function getProductsQuery(string $search = '', int $sedeId = 1)
    {
        $db = db_connect();
        $builder = $db->table('products p')
            ->select('p.product_id, p.name, p.brand, p.unit_type, p.price_per_unit, p.is_active, i.current_stock, i.min_stock_alert')
            ->join('inventory i', "i.product_id = p.product_id AND i.sede_id = {$sedeId}", 'left')
            ->where('p.sede_id', $sedeId)
            ->where('p.deleted_at', null);

        if (!empty($search)) {
            $builder->groupStart()
                ->like('p.name', $search)
                ->orLike('p.brand', $search)
                ->groupEnd();
        }

        return $builder;
    }

    /**
     * Crea un producto y su registro inicial en inventario
     */
    public function createProductWithInventory(array $productData, int $sedeId): ?int
    {
        $db = db_connect();
        $db->transStart();

        try {
            // Insertar producto
            $productId = $this->productModel->insert(array_merge($productData, ['sede_id' => $sedeId]));
            if (!$productId) {
                throw new \Exception('Error al crear el producto.');
            }

            // Insertar inventario inicial
            $inventoryData = [
                'product_id' => $productId,
                'sede_id' => $sedeId,
                'current_stock' => $productData['initial_stock'] ?? 0,
                'min_stock_alert' => $productData['min_stock_alert'] ?? 0,
            ];

            if (!$this->inventoryModel->insert($inventoryData)) {
                throw new \Exception('Error al crear el registro de inventario.');
            }

            $db->transComplete();
            return $productId;

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'ProductService::createProductWithInventory - ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualiza producto e inventario (solo campos permitidos)
     */
    public function updateProductWithInventory(int $productId, array $productData, array $inventoryData, int $sedeId): bool
    {
        $db = db_connect();
        $db->transStart();

        try {
            // Actualizar producto
            if (!$this->productModel->update($productId, $productData)) {
                throw new \Exception('Error al actualizar el producto.');
            }

            // Actualizar inventario (buscar registro existente)
            $inventory = $this->inventoryModel
                ->where('product_id', $productId)
                ->where('sede_id', $sedeId)
                ->first();

            if ($inventory) {
                if (!$this->inventoryModel->update($inventory->id, $inventoryData)) {
                    throw new \Exception('Error al actualizar el inventario.');
                }
            } else {
                // Si no existe, créalo
                $inventoryData['product_id'] = $productId;
                $inventoryData['sede_id'] = $sedeId;
                if (!$this->inventoryModel->insert($inventoryData)) {
                    throw new \Exception('Error al crear el inventario.');
                }
            }

            $db->transComplete();
            return true;

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'ProductService::updateProductWithInventory - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Ajusta el stock de un producto (ej: tras una venta)
     * $quantity: positivo = entrada, negativo = salida
     */
    public function adjustStock(int $productId, int $sedeId, float $quantity): bool
    {
        $inventory = $this->inventoryModel
            ->where('product_id', $productId)
            ->where('sede_id', $sedeId)
            ->first();

        if (!$inventory) {
            return false; // No existe registro de inventario
        }

        $newStock = $inventory->current_stock + $quantity;

        if ($newStock < 0) {
            return false; // No permitir stock negativo
        }

        return $this->inventoryModel->update($inventory->id, [
            'current_stock' => $newStock
        ]);
    }

    /**
     * Obtiene el stock actual de un producto en una sede
     */
    public function getCurrentStock(int $productId, int $sedeId): ?float
    {
        $inventory = $this->inventoryModel
            ->select('current_stock')
            ->where('product_id', $productId)
            ->where('sede_id', $sedeId)
            ->first();

        return $inventory ? (float) $inventory->current_stock : null;
    }
}