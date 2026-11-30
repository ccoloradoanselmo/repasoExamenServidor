<?php
require_once "../models/ProfesorModelo.php";
class ProfesorControlador {
    public string $vista;
    public string $mensaje;

    public function __construct(){
        $this->vista = "";
        $this->mensaje = "";
    }

    public function tablaProfesores(){
        $this->vista = "vprofesores.php";
        return [
            'profesores' => (new ProfesorModelo)->profesores()
        ];

    }
}