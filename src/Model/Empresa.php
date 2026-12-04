<?php

namespace Model;

class Empresa extends Cliente
{
    private string $nit;
    private string $repre;

    public function __construct(string $nit, string $repre, string $nombre)
    {
        parent::__construct($nombre);
        $this->nit = $nit;
        $this->repre = $repre;
    }

    public function getIdentificacion(): string
    {
        return $this->nit;
    }
    public function getRepre(): string
    {
        return $this->repre;
    }
    public function setRepre(string $repre)
    {
        $this->repre = $repre;
    }
}
