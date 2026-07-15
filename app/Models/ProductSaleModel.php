<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductSaleModel extends Model
{
    protected $table = 'product_sales';
    protected $primaryKey = 'sale_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'product_id', 'user_token', 'quantity', 'total_price',
        'payment_id', 'sede_id', 'sold_at'
    ];
    // No usamos timestamps automáticos porque `sold_at` es explícito
}