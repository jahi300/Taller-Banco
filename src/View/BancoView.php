<?php

namespace View;

use Model\Banco;
use Model\Empresa;
use Model\Persona;

class BancoView
{
    public function mostrarResumen(Banco $banco): void
    {
        $clientes = $banco->getClientes();
        $masJoven = null;
        $masViejo = null;

        echo "=== {$banco->getNombre()} (Total clientes: {$banco->getNumClientes()}) ===<br><br>";

        echo "1. Todos los nombres de los clientes:<br>";
        foreach ($clientes as $cliente) {
            echo "- {$cliente->getNombre()}<br>";
        }

        echo "<br>2. Nombres y cédulas de las personas clientes:<br>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona) {
                echo "- {$cliente->getNombre()} | Cédula: {$cliente->getIdentificacion()}<br>";
            }
        }

        echo "<br>3. Nombre y representante de cada empresa:<br>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Empresa) {
                echo "- {$cliente->getNombre()} | Representante: {$cliente->getRepre()}<br>";
            }
        }

        echo "<br>4. Nombres de los clientes menores de edad:<br>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona && $cliente->getEdad() < 18) {
                echo "- {$cliente->getNombre()}<br>";
            }
        }

        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona) {
                if ($masJoven === null || $cliente->getEdad() < $masJoven->getEdad()) {
                    $masJoven = $cliente;
                }
                if ($masViejo === null || $cliente->getEdad() > $masViejo->getEdad()) {
                    $masViejo = $cliente;
                }
            }
        }

        echo "<br>5. Cliente más joven:<br>";
        if ($masJoven !== null) {
            echo "- {$masJoven->getNombre()} ({$masJoven->getEdad()} años)<br>";
        }

        echo "<br>6. Cliente más viejo:<br>";
        if ($masViejo !== null) {
            echo "- {$masViejo->getNombre()} ({$masViejo->getEdad()} años)<br>";
        }
    }
}
