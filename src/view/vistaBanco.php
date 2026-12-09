<?php

namespace view;

use models\banco;

class vistaBanco
{
    public function mostrarListados(
        banco $banco,
        array $clientes,
        array $personas,
        array $empresas,
        array $menoresEdad,
        $masJoven,
        $masViejo
    ): void {
        echo "Banco: " . $banco->obtNombre() . " | Total de clientes: " . $banco->obtNumClientes() . "<br><br>";

        echo "1. Todos los nombres de los clientes:<br>";
        foreach ($clientes as $cliente) {
            echo "- " . $cliente->obtNombre() . "<br>";
        }

        echo "<br>2. Nombres y cedulas de las personas:<br>";
        foreach ($personas as $persona) {
            echo "Nombre: " . $persona->obtNombre() . " | Cedula: " . $persona->obtIdentificacion() . "<br>";
        }

        echo "<br>3. Nombre y representante de cada empresa:<br>";
        foreach ($empresas as $empresa) {
            echo "Empresa: " . $empresa->obtNombre() . " | Representante: " . $empresa->obtRepresentante() . "<br>";
        }

        echo "<br>4. Clientes menores de edad:<br>";
        foreach ($menoresEdad as $menor) {
            echo "- " . $menor->obtNombre() . " (" . $menor->obtEdad() . " anos)<br>";
        }

        echo "<br>5. Cliente mas joven:<br>";
        if ($masJoven !== null) {
            echo "Nombre: " . $masJoven->obtNombre() . " | Edad: " . $masJoven->obtEdad() . "<br>";
        }

        echo "<br>6. Cliente mas viejo:<br>";
        if ($masViejo !== null) {
            echo "Nombre: " . $masViejo->obtNombre() . " | Edad: " . $masViejo->obtEdad() . "<br>";
        }
    }
}