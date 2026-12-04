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

        $banco->adCliente(new Persona('1001234567', 28, 'Ana Gómez'));
        $banco->adCliente(new Persona('1009876543', 15, 'Carlos Ruiz'));
        $banco->adCliente(new Persona('1012345678', 64, 'Marta López'));
        $banco->adCliente(new Persona('1023456789', 12, 'Lucía Torres'));
        $banco->adCliente(new Persona('1034567890', 41, 'Pedro Sánchez'));

        $banco->adCliente(new Empresa('900111222-1', 'Laura Méndez', 'TechSoluciones S.A.S.'));
        $banco->adCliente(new Empresa('900333444-2', 'Jorge Herrera', 'Comercializadora Andina'));

        $this->vista->mostrarResumen($banco);
    }
}
