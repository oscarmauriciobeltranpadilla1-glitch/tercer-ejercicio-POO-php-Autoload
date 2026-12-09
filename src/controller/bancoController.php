<?php

namespace controller;

use models\banco;
use models\persona;
use models\empresa;
use view\vistaBanco;

class bancoController
{
    private vistaBanco $vista;

    public function __construct(vistaBanco $vista)
    {
        $this->vista = $vista;
    }

    public function ejecutar(): void
    {
        $banco = new banco('Banco Central');

        $banco->adCliente(new persona('1095801234', 'Carlos Perez', 28));
        $banco->adCliente(new persona('1095805678', 'Laura Gomez', 16));
        $banco->adCliente(new persona('1095809012', 'Andres Ruiz', 45));
        $banco->adCliente(new persona('1095803456', 'Sofia Diaz', 15));
        $banco->adCliente(new empresa('900123456-1', 'TechSoluciones SAS', 'Marta Torres'));
        $banco->adCliente(new empresa('800987654-2', 'Comercializadora Norte', 'Jorge Silva'));

        $clientes = $banco->obtClientes();

        $personas = [];
        $empresas = [];
        $menoresEdad = [];
        $masJoven = null;
        $masViejo = null;

        foreach ($clientes as $cliente) {
            if ($cliente instanceof persona) {
                $personas[] = $cliente;

                if ($cliente->obtEdad() < 18) {
                    $menoresEdad[] = $cliente;
                }

                if ($masJoven === null || $cliente->obtEdad() < $masJoven->obtEdad()) {
                    $masJoven = $cliente;
                }

                if ($masViejo === null || $cliente->obtEdad() > $masViejo->obtEdad()) {
                    $masViejo = $cliente;
                }
            } elseif ($cliente instanceof empresa) {
                $empresas[] = $cliente;
            }
        }

        $this->vista->mostrarListados($banco, $clientes, $personas, $empresas, $menoresEdad, $masJoven, $masViejo);
    }
}