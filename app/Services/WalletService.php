<?php

namespace App\Services;

use App\Models\CreditBalanceModel;


class WalletService
{

    public function __construct()
    {
        $this->creditBalanceModel = new CreditBalanceModel();
    }
    /**
     * Crea un balance de créditos inicial para un usuario nuevo
     */
    public static function createForUser(string $userToken, int $sedeId): bool
    {
        $model = new CreditBalanceModel();
        return $model->insert([
            'user_token' => $userToken,
            'amount' => 0.00,
            'reason' => 'creacion cliente',
            'sede_id' => $sedeId,
            'class_quota' => 0,
            'is_redeemed' => 0,
        ]);
    }

    public static function addBalance(string $userToken, float $amount, int $sedeId, string $reason, ?int $paymentId = null): bool
    {
        $model = new CreditBalanceModel();
        return $model->insert([
            'user_token' => $userToken,
            'amount' => $amount,
            'reason' => $reason,
            'sede_id' => $sedeId,
            'payment_id' => $paymentId,
            'class_quota' => 0,
            'is_redeemed' => 0,
        ]);
    }
    public static function addClase(string $userToken, int $amount, int $sedeId, string $reason, ?int $paymentId = null): bool
    {
        $model = new CreditBalanceModel();
        return $model->insert([
            'user_token' => $userToken,
            'amount' => 0,
            'reason' => $reason,
            'sede_id' => $sedeId,
            'payment_id' => $paymentId,
            'class_quota' => $amount,
            'is_redeemed' => 0,
        ]);
    }

}