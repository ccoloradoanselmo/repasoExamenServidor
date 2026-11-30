<?php
require_once "./config.php";

$controller = $_POST["controller"] ?? CONTROLADOR;
$method = $_POST["method"] ?? METODO;

require "./controllers/".$controller.".php";
$obj = new $controller();

$datos = $obj->$method();
$mensaje = $obj->mensaje;
require "./views/".$obj->vista;
