<?php 

require_once 'modelo/actor.php';
require_once 'modelo/pelicula.php';

$actor = new Actor();
$actor->Nombre = 'Alfredo James ';
$actor->Apellido = 'Al Pacino';
$actor->Edad = '86';
$actor->MostrarActor();

$pelicula = new Pelicula();
$pelicula->Nombre = 'El Padrino';
$pelicula->Genero = 'Drama';
$pelicula->Duracion = 175;
$pelicula->MostrarPelicula();

?>      
