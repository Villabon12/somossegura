<?php

namespace App\Services;

use App\Models\InventoryModel;
use App\Models\InventoryMovementModel;
use CodeIgniter\Database\Exceptions\DataException;

class InventoryService
{
    protected InventoryModel $inventoryModel;
    protected $db;
    protected InventoryMovementModel $movementModel;

    public function __construct()
    {
        $this->inventoryModel = new InventoryModel();
        $this->movementModel = new InventoryMovementModel();
        $this->db = \Config\Database::connect();
    }

    /**
     * Registra una ENTRADA de inventario (compra, reposición)
     * @return bool|int ID del movimiento o false en error
     */
    public function recordEntry(
        int $productId,
        int $sedeId,
        float $quantity,
        string $userToken,
        ?string $notes = null,
        ?int $referenceId = null,
        ?string $referenceType = 'manual'
    ): bool|int {
        if ($quantity <= 0) {
            return false;
        }

        $db = db_connect();
        $db->transStart();

        try {
            // 1. Obtener o crear registro en inventory
            $inventory = $this->inventoryModel
                ->where('product_id', $productId)
                ->where('sede_id', 1)
                ->first();
            log_message('debug', 'InventoryService::recordEntry - Current inventory: ' . print_r($inventory, true));
            $newStock = 0;
            if ($inventory) {
                $newStock = $inventory->current_stock + $quantity;
                if (!$this->inventoryModel->update($inventory->id, ['current_stock' => $newStock])) {
                    throw new \Exception('Error al actualizar stock.');
                }
            } else {
                // Si no existe, créalo con el stock = cantidad ingresada
                $newStock = $quantity;
                if (
                    !$this->inventoryModel->insert([
                        'product_id' => $productId,
                        'sede_id' => $sedeId,
                        'current_stock' => $newStock,
                        'min_stock_alert' => 0
                    ])
                ) {
                    throw new \Exception('Error al crear registro de inventario.');
                }
            }

            // 2. Registrar movimiento
            $dataToInsert = [
                'product_id' => $productId,
                'sede_id' => $sedeId,
                'type' => 'entrada',
                'quantity' => $quantity,
                'balance_after' => $newStock,
                'reference_type' => $referenceType,
                'notes' => $notes ?? 'Entrada manual',
                'created_by_user_token' => $userToken
            ];
            log_message('debug', 'Datos a insertar: ' . json_encode($dataToInsert));
            log_message('debug', 'allowedFields: ' . json_encode($this->movementModel->allowedFields));

            $movementId = $this->movementModel->insert($dataToInsert, true);

            if (!$movementId) {
                throw new \Exception('Error al registrar el movimiento.');
            }

            $db->transComplete();
            return $movementId;

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'InventoryService::recordEntry - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtiene el historial de movimientos de un producto en una sede
     */
    public function getMovementHistory(int $productId, int $sedeId, int $limit = 50)
    {
        return $this->movementModel
            ->where('product_id', $productId)
            ->where('sede_id', $sedeId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function recordExit(
        int $productId,
        int $sedeId,
        float $quantity,
        string $userToken,
        ?string $notes = null,
        ?int $referenceId = null
    ): bool {
        if ($quantity <= 0)
            return false;

        $db = db_connect();
        $db->transStart();

        try {
            $inventory = $this->inventoryModel
                ->where('product_id', $productId)
                ->where('sede_id', $sedeId)
                ->first();

            if (!$inventory || $inventory->current_stock < $quantity) {
                return false;
            }

            $newStock = $inventory->current_stock - $quantity;
            $this->inventoryModel->update($inventory->id, ['current_stock' => $newStock]);

            // Registrar movimiento
            $this->movementModel->insert([
                'product_id' => $productId,
                'sede_id' => $sedeId,
                'type' => 'salida',
                'quantity' => $quantity,
                'balance_after' => $newStock,
                'reference_type' => 'venta',
                'notes' => $notes ?? 'Salida por venta',
                'created_by_user_token' => $userToken
            ]);

            $db->transComplete();
            return true;

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'InventoryService::recordExit - ' . $e->getMessage());
            return false;
        }
    }

    public function getCurrentStock(int $productId, int $sedeId = 1): ?float
    {
        $inventory = $this->db->table('inventory')
            ->select('current_stock')
            ->where('product_id', $productId)
            ->where('sede_id', $sedeId)
            ->get()
            ->getRow();

        return $inventory ? (float) $inventory->current_stock : null;
    }
}