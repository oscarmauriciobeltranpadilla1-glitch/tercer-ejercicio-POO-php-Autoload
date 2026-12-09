<?php

namespace models;

abstract class cliente
{
    private string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function obtNombre(): string
    {
        return $this->nombre;
    }

    abstract public function obtIdentificacion(): string;
}