<?php

namespace Model;

class Persona extends Cliente
{
    private string $cedula;
    private int $edad;

    public function __construct(string $cedula, int $edad, string $nombre)
    {
        parent::__construct($nombre);
        $this->cedula = $cedula;
        $this->edad = $edad;
    }

    public function getIdentificacion(): string
    {
        return $this->cedula;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function cumplirAnios(): void
    {
        $this->edad++;
    }
}