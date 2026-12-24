<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Info extends BaseController
{
    public function index(): string
    {
        // Deja constancia de cada visita en writable/logs/
        log_message('info', 'Página de información consultada desde {ip}', [
            'ip' => $this->request->getIPAddress(),
        ]);

        $proyecto = config('Proyecto');

        $lineas = [];
        $lineas[] = 'Alumno: ' . esc($proyecto->alumno) . ' · NRE: ' . esc($proyecto->nre);
        // TODO: curso y módulo (de tu configuración Proyecto)
        $lineas[] = 'Curso: ' . esc($proyecto->curso) . ' · Módulo: ' . esc($proyecto->modulo);
        // TODO: entorno actual (constante ENVIRONMENT)
        $lineas[] = 'Entorno: ' . ENVIRONMENT;
        // TODO: zona horaria (de la configuración App) y fecha y hora actuales
        $lineas[] = 'Zona horaria: ' . config('App')->appTimezone . ' · Fecha y hora: ' . date('d/m/Y H:i:s');
        // TODO: el mensaje lang('Validation.required', ['field' => 'nombre'])
        $lineas[] = lang('Validation.required', ['field' => 'nombre']);

        return implode('<br>', $lineas);
    }
}
