<?php

if (!function_exists('tieneRol')) {
    /**
     * Verifica si el usuario tiene al menos uno de los roles especificados.
     *
     * @param int|array $roles Rol ID o lista de IDs (ej: 1 o [1, 2, 5])
     * @return bool
     */
    function tieneRol($roles, array $userRoleIds = []): bool
    {
        if (empty($userRoleIds)) {
            return false;
        }

        $roles = is_array($roles) ? $roles : [$roles];
        return !empty(array_intersect($roles, $userRoleIds));
    }
}