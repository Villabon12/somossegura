<?php

namespace App\Commands;

use App\Controllers\Home;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class Recordar extends BaseCommand
{
    protected $group = 'Cron';
    protected $name = 'cron:recordar';
    protected $description = 'Envía recordatorios de verificación.';

    public function run(array $params)
    {
        $controller = new Home();
        $controller->recordar(); // Método sin redirección
        CLI::write('Cron job ejecutado: ' . date('Y-m-d H:i:s'));
    }
}