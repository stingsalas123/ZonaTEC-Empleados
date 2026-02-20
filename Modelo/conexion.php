<?php
class Conexion {
    private $host;
    private $usuario;
    private $contrasena;
    private $baseDatos;
    private $conexion;
 
    public function __construct($host, $usuario, $contrasena, $baseDatos) {
        $this->host = $host;
        $this->usuario = $usuario;
        $this->contrasena = $contrasena;
        $this->baseDatos = $baseDatos;
    }
 
    public function conectar() {
        $this->conexion = mysqli_connect($this->host, $this->usuario, $this->contrasena, $this->baseDatos);
 
        if (!$this->conexion) {
            echo "No se realizó la conexión a la base de datos. El error fue: " . mysqli_connect_error();
        }
    }
    
    public function ejecutarConsulta($query) {
        return mysqli_query($this->conexion, $query);
    }
    
    public function obtenerConexion() {
        return $this->conexion;
    }
}
 
