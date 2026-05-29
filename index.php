<?php

require_once 'modelo/persona.php';
require_once 'modelo/direccion.php';


$d = new Direccion();
$d->Calle = 'San Martin';
$d->Numero = '1234';
$d->Ciudad = 'Rosario';


$p = new Persona();
$p->Nombre = 'Juan';
$p->Apellido = 'Perez';
$p->Documento = '40123456';
$p->Direccion = $d;

$p->ImprimirInformacion();