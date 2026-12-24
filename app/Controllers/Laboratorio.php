<?php

namespace App\Controllers;

/**
 * Controlador provisional para probar las rutas (UT5 · P01).
 * Cada método devuelve un texto que indica qué se ha ejecutado.
 */
class Laboratorio extends BaseController
{
    public function index(): string
    {
        return 'Laboratorio::index()';
    }

    public function ficha(string $id): string
    {
        return 'Laboratorio::ficha(' . esc($id) . ')';
    }

    public function nuevo(): string
    {
        return 'Laboratorio::nuevo()';
    }

    // Recibe el formulario por POST y muestra el título enviado
    public function guardar(): string
    {
        $titulo = $this->request->getPost('titulo');

        return 'Laboratorio::guardar() · titulo: ' . esc($titulo ?? '');
    }

    public function autor(string $slug): string
    {
        return 'Laboratorio::autor(' . esc($slug) . ')';
    }

    public function idioma(string $codigo): string
    {
        return 'Laboratorio::idioma(' . esc($codigo) . ')';
    }

    public function obra(string $autor, string $numero): string
    {
        return 'Laboratorio::obra(' . esc($autor) . ', ' . esc($numero) . ')';
    }

    // Recibe un número variable de segmentos (comodín :any)
    public function documento(string ...$partes): string
    {
        return 'Laboratorio::documento(' . esc(implode('/', $partes)) . ')';
    }

    // Acepta GET y POST: muestra con qué método ha llegado la petición
    public function contacto(): string
    {
        return 'Laboratorio::contacto() · método: ' . $this->request->getMethod();
    }

    // Enlaces generados a partir del nombre de la ruta, no de la URL
    public function enlaces(): string
    {
        $enlaces = [
            '<a href="' . url_to('lab.index') . '">Listado</a>',
            '<a href="' . url_to('lab.nuevo') . '">Formulario de alta</a>',
            '<a href="' . url_to('lab.ficha', 7) . '">Ficha 7</a>',
        ];

        return implode('<br>', $enlaces);
    }
}
