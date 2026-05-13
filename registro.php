<?php

$nombres = "Anaiz Rocio";
$apellidos = "Llano Espinoza";
$fechaNacimiento = "2005-07-28";

$edad = date("Y") - date("Y", strtotime($fechaNacimiento));

$caracteres = strlen($apellidos);

$separar = explode(" ", $apellidos);

$codigo = strtoupper(substr($separar[0],0,1)) .
           strtoupper(substr($separar[1],0,1)) .
           date("Y");

$frutas = ["Manzana","Uva","Fresa","Mango","Piña"];

echo "<h2>Registro del Alumno</h2>";

echo "Nombres: $nombres <br>";
echo "Apellidos: $apellidos <br>";
echo "Fecha de nacimiento: $fechaNacimiento <br>";
echo "Edad: $edad años <br>";
echo "Caracteres: $caracteres <br>";
echo "Código: $codigo <br>";

echo "<h3>Frutas favoritas</h3>";

foreach($frutas as $f){
    echo $f . "<br>";
}

?>