<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class MercadoPago extends BaseConfig
{
    public function getAccessToken(): string
    {
        $token = env('ACCESS_TOKEN');
        if (!$token) {
            throw new \RuntimeException('ACCESS_TOKEN no definido en .env');
        }
        return $token;
    }

    public function getWebhookUrl(): string
    {
        return base_url('billetera/webhook');
    }
}