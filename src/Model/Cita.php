<?php

namespace Model;

class Cita
{
    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $valorFinal = 0.0;

    public function __construct(int $numero, int $tipo, float $tarifa, float $valorFinal = 0.0)
    {
        $this->numero = $numero;
        $this->tipo = $tipo;
        $this->tarifa = $tarifa;
        $this->valorFinal = $valorFinal;
    }

    public function getNumero()
    {
        return $this->numero;
    }
    public function getTipo()
    {
        if ($this->tipo == 1 || $this->tipo == 2 || $this->tipo == 3) {
            return "general";
        } elseif ($this->tipo == 4 || $this->tipo == 5) {
            return "especialista";
        } else {
            return "Ingrese un tipo de cita valido";
        }
    }
    public function getTarifa()
    {
        return $this->tarifa;
    }
    public function getValorFinal()
    {
        return $this->valorFinal;
    }
    public function setNumero(int $numero)
    {
        $this->numero = $numero;
    }
    public function setTipo(int $tipo)
    {
        $this->tipo = $tipo;
    }
    public function setTarifa(float $tarifa)
    {
        $this->tarifa = $tarifa;
    }
    public function setValorFinal(float $valorFinal)
    {
        $this->valorFinal = $valorFinal;
    }

    public function calcularTotal()
    {
        if ($this->getTipo() == "general") {
            $this->valorFinal = $this->tarifa - ($this->tarifa * 0.5);
        } elseif ($this->getTipo() == "especialista") {
            $this->valorFinal = $this->tarifa + ($this->tarifa * 0.5);
        } else {
            $this->valorFinal = 0.0;
        }

        return $this->valorFinal;
    }

    public function mostrarInfo()
    {
        return "Numero de la cita: {$this->numero} | Esta cita es de tipo {$this->getTipo()} 
        | La tarifa es de {$this->tarifa} | Total a pagar con descuentos aplicados : {$this->valorFinal}";
    }
}
