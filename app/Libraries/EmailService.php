<?php

namespace App\Libraries;

use CodeIgniter\Config\Services;
use CodeIgniter\Email\Email;

class EmailService
{
    private Email $email;

    public function __construct()
    {
        $this->email = Services::email();
    }

    public function enviar($to, $subject, $html, $cc = null)
    {
        $this->email->setFrom(config('Email')->fromEmail, config('Email')->fromName);
        $this->email->setTo($to);
        if ($cc) $this->email->setCC($cc);
        $this->email->setSubject($subject);
        $this->email->setMessage($html);
        $this->email->setMailType('html');

        if ($this->email->send()) {
            log_message('info', "Correo enviado a: $to");
            return true;
        } else {
            log_message('error', "Error al enviar correo a $to: " . $this->email->printDebugger());
            return false;
        }
    }
}