<?php
require_once 'modelo/persona.php'
require_once 'modelo/direccion.php'

$p=new Persona()
$p->Nombre = 'Pamela';
$p->Apellido = 'Canelo';
$p->Documento = '41057338';
$p->Direccion = '';

$d=new Direccion()
$d->Calle ='Caferatta';
$d->Numero ='2233';
$d->Ciudad ='Rosario';

$p->Direccion = $d;

$p->ImprimirInformacion();

