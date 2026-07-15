<?php

namespace App\Services;

use App\Models\UserModel;
use App\Models\UserRoleModel;

class UserService
{
    protected UserRoleModel $userRoleModel;

    protected $db;

    public function __construct()
    {
        $this->userRoleModel = new UserRoleModel();
    }

    /**
     * Obtiene roles y datos básicos del usuario por user_token
     */
    public function getUserRolesAndProfile(string $userToken): array
    {
        $datos = $this->userRoleModel
            ->select('roles.role_id, roles.name as role_name, users.full_name, users.photo_perfil, users.user')
            ->join('roles', 'roles.role_id = user_roles.role_id')
            ->join('users', 'users.user_token = user_roles.user_token')
            ->where('user_roles.user_token', $userToken)
            ->where('user_roles.deleted_at', null)
            ->findAll();

        return $datos ?: [];
    }

    public function getBaseQuery(string $search = '')
    {
        $builder = model(UserModel::class)->db->table('users as u')
            ->select("
                u.*, 
                (SELECT COALESCE(SUM(cb.amount), 0) 
                 FROM credit_balances cb 
                 WHERE cb.user_token = u.user_token AND cb.is_redeemed = 0) AS saldo_actual,
                (SELECT MAX(cb.created_at) 
                 FROM credit_balances cb 
                 WHERE cb.user_token = u.user_token) AS ultima_recarga
            ")
            ->join('user_roles as ur', 'u.user_token = ur.user_token')
            ->where('u.deleted_at', null)
            ->where('ur.role_id', 12) // solo clientes
            ->where('ur.deleted_at', null);

        if (!empty($search)) {
            $builder = $builder
                ->groupStart()
                ->like('u.full_name', $search)
                ->orLike('u.user', $search)
                ->orLike('u.phone', $search)
                ->orLike('u.email', $search)
                ->groupEnd();
        }

        return $builder;

    }
    public function getBaseQueryUsuarios(string $search = '')
    {
        $builder = model(UserModel::class)->db->table('users as u')
            ->select("
                u.*, 
                (SELECT COALESCE(SUM(cb.amount), 0) 
                 FROM credit_balances cb 
                 WHERE cb.user_token = u.user_token AND cb.is_redeemed = 0) AS saldo_actual,
                (SELECT MAX(cb.created_at) 
                 FROM credit_balances cb 
                 WHERE cb.user_token = u.user_token) AS ultima_recarga
            ")
            ->join('user_roles as ur', 'u.user_token = ur.user_token')
            ->where('u.deleted_at', null)
            ->where('u.user_token !=', 'd4a5c08a6f3e6eb47e36f5cfc332eed7') 
            ->whereIn('ur.role_id', [1,2,3,4,5,6,7,8,11]) 
            ->where('ur.deleted_at', null);

        if (!empty($search)) {
            $builder = $builder
                ->groupStart()
                ->like('u.full_name', $search)
                ->orLike('u.user', $search)
                ->orLike('u.phone', $search)
                ->orLike('u.email', $search)
                ->groupEnd();
        }

        return $builder;

    }
}