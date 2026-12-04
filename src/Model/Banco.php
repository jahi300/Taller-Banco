<?php

namespace Model;

class Banco
{
    private string $nombre;
    private array $clientes = [];
    private int $numeroDeClientes = 0;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function adCliente(Cliente $cliente): void
    {
        $this->clientes[] = $cliente;
        $this->numeroDeClientes = count($this->clientes);
    }

    public function getNumClientes(): int
    {
        return $this->numeroDeClientes;
    }

    public function getCliente(int $posicion): ?Cliente
    {
        return $this->clientes[$posicion] ?? null;
    }
    public function getClientes(): array
    {
        return $this->clientes;
    }
}
