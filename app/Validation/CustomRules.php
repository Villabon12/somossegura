<?php

namespace App\Validation;

use CodeIgniter\Validation\ValidationInterface;
use Config\Database;

class CustomRules
{
    public function email_disponible(string $email, string $user_token = null): bool
    {
        $db = Database::connect();
        $builder = $db->table('users')
            ->where('email', $email)
            ->where('deleted_at', null); // Solo activos

        if ($user_token) {
            $builder->where('user_token !=', $user_token);
        }

        return $builder->countAllResults() === 0;
    }
    public function user_disponible(string $email, string $user_token = null): bool
    {
        $db = Database::connect();
        $builder = $db->table('users')
            ->where('user', $email)
            ->where('deleted_at', null); // Solo activos

        if ($user_token) {
            $builder->where('user_token !=', $user_token);
        }

        return $builder->countAllResults() === 0;
    }
}