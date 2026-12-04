<?php

namespace Model;

abstract class Cliente
{
    private  string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }
    abstract public function getIdentificacion(): string;
}
