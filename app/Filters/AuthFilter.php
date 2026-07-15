<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = null;

        // 1. Intentar desde header Authorization: Bearer <token>
        $authHeader = $request->getServer('HTTP_AUTHORIZATION');
        if ($authHeader && preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            $token = $matches[1];
        }

        // 2. Si no hay token en header, intentar desde cookie
        if (!$token && method_exists($request, 'getCookie')) {
            $token = $request->getCookie('auth_token');
        }

        if (!$token) {
            return $this->handleUnauthorized($request);
        }

        try {
            $jwtConfig = new \Config\Jwt();
            $decoded = JWT::decode($token, new Key($jwtConfig->secretKey, $jwtConfig->algo));
            $request->jwt = $decoded;
        } catch (\Exception $e) {
            return $this->handleUnauthorized($request);
        }
    }

    private function handleUnauthorized(RequestInterface $request)
    {
        // Detectar si es una petición AJAX, API o móvil
        $isAjax = $request->isAJAX();
        $acceptHeader = $request->getHeaderLine('Accept');
        $isJsonRequest = strpos($acceptHeader, 'application/json') !== false;

        if ($isAjax || $isJsonRequest) {
            // Respuesta para móviles, SPA o AJAX
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status' => false,
                    'message' => 'Token no proporcionado o inválido.'
                ]);
        }

        // Respuesta para navegación web tradicional (GET/POST HTML)
        return redirect()->to('/login')
            ->with('error', 'Tu sesión ha expirado. Por favor, inicia sesión nuevamente.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No necesario
    }
}