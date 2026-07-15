<?php
namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table = 'coupons';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'applies_to',
        'valid_from',
        'valid_until',
        'max_uses',
        'used_count',
        'is_active'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';
    protected $returnType = 'object';

    // Método para validar si un cupón es válido en contexto
    public function validateCoupon(string $code, string $serviceType): ?object
    {
        if (!in_array($serviceType, ['salon', 'barre'])) {
            return null;
        }

        $now = date('Y-m-d H:i:s');

        return $this->where('code', $code)
            ->where('is_active', true)
            ->where('deleted_at', null) // usa el campo directamente (CI4 lo convierte a IS NULL)
            ->where('valid_from <=', $now)
            ->where('valid_until >=', $now)
            ->groupStart()
            ->where('max_uses', null) // cupón ilimitado
            ->orWhere('used_count < max_uses') // o tiene usos restantes
            ->groupEnd()
            ->groupStart()
            ->where('applies_to', 'all')
            ->orWhere('applies_to', $serviceType)
            ->groupEnd()
            ->first();
    }
}