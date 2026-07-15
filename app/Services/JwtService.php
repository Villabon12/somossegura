<?php

namespace App\Services;

class JwtService
{
    private static $payload = null;

    public static function setPayload($payload): void
    {
        self::$payload = $payload;
    }

    public static function getPayload()
    {
        return self::$payload;
    }

    public static function clear(): void
    {
        self::$payload = null;
    }
}