<?php

namespace Controller;

use Model\Banco;
use Model\Empresa;
use Model\Persona;
use View\BancoView;

class BancoController
{
    private BancoView $vista;

    public function __construct(BancoView $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarBanco(): void
    {
        $banco = new Banco('Banco Central');

        $persona1 = new Persona('1001234567', 28, 'Ana Gómez');
        $persona2 = new Persona('1009876543', 15, 'Carlos Ruiz');
        $persona3 = new Persona('1012345678', 64, 'Marta López');
        $persona4 = new Persona('1023456789', 12, 'Lucía Torres');
        $persona5 = new Persona('1034567890', 41, 'Pedro Sánchez');

        $empresa1 = new Empresa('900111222-1', 'Laura Méndez', 'TechSoluciones S.A.S.');
        $empresa2 = new Empresa('900333444-2', 'Jorge Herrera', 'Comercializadora Andina');

        $banco->adCliente($persona1);
        $banco->adCliente($persona2);
        $banco->adCliente($persona3);
        $banco->adCliente($persona4);
        $banco->adCliente($persona5);
        $banco->adCliente($empresa1);
        $banco->adCliente($empresa2);

        $this->vista->mostrarResumen($banco);
    }
}
