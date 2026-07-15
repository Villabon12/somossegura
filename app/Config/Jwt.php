<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Jwt extends BaseConfig
{
    public string $secretKey;
    public string $algo = 'HS256';
    public int $expiresIn;

    public function __construct()
    {
        $this->secretKey = env('JWT_SECRET', 'fallback_inseguro');
        $this->expiresIn = (int) env('JWT_EXPIRES', 3600);
    }
}