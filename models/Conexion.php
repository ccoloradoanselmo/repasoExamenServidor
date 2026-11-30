<?php
require_once '../configdb.php';
class Conexion {
    public $db;
   public function __construct(){
        $db = new mysqli(SERVIDOR, USUARIO, PASSWORD, BD);
    }
}