<?php

// --------------------------------------------------------------------
// Helper: renderLayout
// --------------------------------------------------------------------

if (!function_exists('renderLayout')) {
    /**
     * Renderiza una vista dentro de un layout (header + content + footer)
     *
     * @param string $contentView  Nombre de la vista principal
     * @param array  $data         Datos a pasar a las vistas
     * @param string $layout       Nombre del layout (opcional)
     * @return string
     */
    function renderLayout(string $contentView, array $data = [], string $layout = null)
    {
        // Definir layouts disponibles
        $layouts = [
            'default' => [
                'header' => 'Inicio/layout/view_header',
                'footer' => 'Inicio/layout/view_footer'
            ],
            'auth' => [
                'header' => 'Login/layout/view_header',
                'footer' => 'Login/layout/view_footer'
            ],
            'dashboard' => [
                'header' => 'Dashboard/layout/view_header',
                'footer' => 'Dashboard/layout/view_footer'
            ],
            'login' => [
                'header' => 'Login/layout/view_header',
                'footer' => 'Login/layout/view_footer'
            ],
            // Puedes agregar más layouts
        ];

        if (!isset($layouts[$layout])) {
            $layout = 'default';
        }

        $header = $layouts[$layout]['header'];
        $footer = $layouts[$layout]['footer'];

        // Retornar vistas concatenadas
        return view($header, $data) .
            view($contentView, $data) .
            view($footer, $data);
    }
}