<?php

namespace View;
use Model\Cita;

class VistaCita {
    public function mostrarCita(Cita $cita)
    {
        echo $cita->mostrarInfo() . "<br>";
    }
}