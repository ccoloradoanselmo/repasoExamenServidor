<?php
require_once './Conexion.php';
class ProfesorModelo extends Conexion{
    public function __construct(){
        parent::__construct();
    }


    public function profesores(){
        $sql = "SELECT * from profesores";
        $resultado = $this->db->query($sql);
        return $resultado->fetch_assoc();
    }
}