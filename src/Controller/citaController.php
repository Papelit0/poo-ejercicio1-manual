<?php

namespace Controller;

use Model\Cita;
use View\VistaCita;

class citaController
{
    private $vista;
    public function __construct(VistaCita $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarCita()
    {
        $cita1 = new Cita(30021, 2, 40000);
        $cita1->calcularTotal();
        $this->vista->mostrarCita($cita1);

        $cita2 = new Cita(30022, 5, 50000);
        $cita2->calcularTotal();
        $this->vista->mostrarCita($cita2);

        $cita3 = new Cita(30023, 3, 90000);
        $cita3->calcularTotal();
        $this->vista->mostrarCita($cita3);
    }
}
