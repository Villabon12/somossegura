<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;

class Index extends Controller
{
    public function metrica($metrica, $rango)
    {
        $allowedMetrics = ['ventas', 'clases', 'clientes'];
        $allowedRanges = ['dia', 'mes', 'anio'];

        if (!in_array($metrica, $allowedMetrics) || !in_array($rango, $allowedRanges)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'message' => 'Parámetros inválidos.'
            ]);
        }

        $db = \Config\Database::connect();

        switch ($metrica) {
            case 'ventas':
                return $this->ventasPorRango($db, $rango);
            case 'clases':
                return $this->clasesPorRango($db, $rango);
            case 'clientes':
                return $this->clientesPorRango($db, $rango);
        }
    }

    private function ventasPorRango($db, $rango)
    {
        $hoy = date('Y-m-d');
        $primerDiaMes = date('Y-m-01');
        $primerDiaAnio = date('Y-01-01');

        switch ($rango) {
            case 'dia':
                $query = "
                    SELECT 'Hoy' as label, COALESCE(SUM(amount), 0) as total
                    FROM sales
                    WHERE DATE(created_at) = ?
                ";
                $result = $db->query($query, [$hoy])->getRow();
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => ['Hoy'],
                    'data' => [(float) ($result->total ?? 0)]
                ]);

            case 'mes':
                // Últimos 30 días
                $labels = [];
                $data = [];
                for ($i = 29; $i >= 0; $i--) {
                    $fecha = date('Y-m-d', strtotime("-$i days"));
                    $labels[] = date('d M', strtotime($fecha));
                }
                foreach ($labels as $label) {
                    $fecha = date('Y-m-d', strtotime($label));
                    $total = $db->table('sales')
                        ->select('COALESCE(SUM(amount), 0) as total')
                        ->where('DATE(created_at)', $fecha)
                        ->get()->getRow()->total ?? 0;
                    $data[] = (float) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);

            case 'anio':
                $labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                $data = [];
                $year = date('Y');
                for ($m = 1; $m <= 12; $m++) {
                    $total = $db->table('sales')
                        ->select('COALESCE(SUM(amount), 0) as total')
                        ->where("YEAR(created_at)", $year)
                        ->where("MONTH(created_at)", $m)
                        ->get()->getRow()->total ?? 0;
                    $data[] = (float) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);
        }
    }

    private function clasesPorRango($db, $rango)
    {
        $hoy = date('Y-m-d');
        $year = date('Y');

        switch ($rango) {
            case 'dia':
                $total = $db->table('service_schedules')
                    ->where('class_date', $hoy)
                    ->where('is_active', 1)
                    ->countAllResults();
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => ['Hoy'],
                    'data' => [$total]
                ]);

            case 'mes':
                $labels = [];
                $data = [];
                for ($i = 29; $i >= 0; $i--) {
                    $fecha = date('Y-m-d', strtotime("-$i days"));
                    $labels[] = date('d M', strtotime($fecha));
                }
                foreach ($labels as $label) {
                    $fecha = date('Y-m-d', strtotime($label));
                    $total = $db->table('service_schedules')
                        ->where('class_date', $fecha)
                        ->where('is_active', 1)
                        ->countAllResults();
                    $data[] = (int) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);

            case 'anio':
                $labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                $data = [];
                for ($m = 1; $m <= 12; $m++) {
                    $total = $db->table('service_schedules')
                        ->where("YEAR(class_date)", $year)
                        ->where("MONTH(class_date)", $m)
                        ->where('is_active', 1)
                        ->countAllResults();
                    $data[] = (int) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);
        }
    }

    private function clientesPorRango($db, $rango)
    {
        $hoy = date('Y-m-d');
        $year = date('Y');

        switch ($rango) {
            case 'dia':
                $total = $db->table('users')
                    ->join('user_roles', 'users.id = user_roles.user_id')
                    ->where('DATE(users.created_at)', $hoy)
                    ->where('user_roles.role_id', 12) // clientes
                    ->countAllResults();
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => ['Hoy'],
                    'data' => [$total]
                ]);

            case 'mes':
                $labels = [];
                $data = [];
                for ($i = 29; $i >= 0; $i--) {
                    $fecha = date('Y-m-d', strtotime("-$i days"));
                    $labels[] = date('d M', strtotime($fecha));
                }
                foreach ($labels as $label) {
                    $fecha = date('Y-m-d', strtotime($label));
                    $total = $db->table('users')
                        ->join('user_roles', 'users.id = user_roles.user_id')
                        ->where('DATE(users.created_at)', $fecha)
                        ->where('user_roles.role_id', 12)
                        ->countAllResults();
                    $data[] = (int) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);

            case 'anio':
                $labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
                $data = [];
                for ($m = 1; $m <= 12; $m++) {
                    $total = $db->table('users')
                        ->join('user_roles', 'users.id = user_roles.user_id')
                        ->where("YEAR(users.created_at)", $year)
                        ->where("MONTH(users.created_at)", $m)
                        ->where('user_roles.role_id', 12)
                        ->countAllResults();
                    $data[] = (int) $total;
                }
                return $this->response->setJSON([
                    'status' => true,
                    'labels' => $labels,
                    'data' => $data
                ]);
        }
    }
}