<?php

namespace Config;

class RolePermissions
{
    // Módulos: 'clientes', 'barre', 'peluqueria', 'membresia', 'usuarios', 'caja', 'campana'
    public static array $permissions = [
        // superadmin
        1 => [
            'clientes'    => ['view', 'create', 'edit', 'delete'],
            'barre'       => ['*'],
            'peluqueria'  => ['*'],
            'membresia'   => ['*'],
            'usuarios'    => ['*'],
            'caja'        => ['*'],
            'campana'     => ['*'],
        ],
        // barre_admin
        2 => [
            'barre'       => ['view', 'create', 'edit', 'delete', 'close_cash', 'view_reports'],
            'clientes'    => ['view', 'create'],
            'membresia'   => ['view', 'create', 'assign'],
            'caja'        => ['close_cash'],
        ],
        // barre_instructor
        3 => [
            'barre'       => ['view_own_classes', 'mark_completed'],
        ],
        // barre_agendador
        4 => [
            'barre'       => ['manage_services', 'assign_instructor', 'create_booking', 'edit_booking'],
            'clientes'    => ['view'],
        ],
        // barre_vendedor
        5 => [
            'clientes'    => ['create'],
            'membresia'   => ['create', 'assign'],
            'barre'       => ['view'],
        ],
        // pelu_admin
        6 => [
            'peluqueria'  => ['*'],
            'clientes'    => ['view', 'create'],
            'caja'        => ['close_cash'],
        ],
        // pelu_agendador
        7 => [
            'peluqueria'  => ['manage_services', 'create_booking', 'edit_booking'],
            'clientes'    => ['view'],
        ],
        // peluquero
        8 => [
            'peluqueria'  => ['view_own_bookings', 'mark_completed', 'create_booking_own'],
        ],
        // manicurista
        9 => [
            'peluqueria'  => ['view_own_bookings', 'mark_completed', 'create_booking_own'],
        ],
        // pedicurista
        10 => [
            'peluqueria'  => ['view_own_bookings', 'mark_completed', 'create_booking_own'],
        ],
        // vendedor_general
        11 => [
            'clientes'    => ['create'],
            'membresia'   => ['create', 'assign'],
            'barre'       => ['view'],
            'peluqueria'  => ['view'],
        ],
        // cliente
        12 => [
            'clientes'    => ['view_own', 'recharge_wallet', 'buy_membership'],
            'barre'       => ['book_class', 'view_own_bookings'],
            'peluqueria'  => ['book_service', 'view_own_bookings'],
        ],
    ];

    public static function hasPermission(int $roleId, string $module, string $action): bool
    {
        $perms = self::$permissions[$roleId] ?? [];
        if (isset($perms[$module]) && in_array('*', $perms[$module])) {
            return true;
        }
        return isset($perms[$module]) && in_array($action, $perms[$module]);
    }
}