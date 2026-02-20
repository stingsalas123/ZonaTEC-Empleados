<?php 
require_once(__DIR__ . '/conexion.php');
class Pedido
{
    protected $conexion;

    public function __construct()
    {
        $this->conexion = new Conexion("localhost", "root", "marcelo_2002", "bdfibra");
        $this->conexion->conectar();
    }

    public function RegistarPedido($nombre, $apellido, $idDoc, $numIdent, $direccion, $celular, $correo, $estado, $IdZona, $planes, $EstadoIns, $EstaPedido, $fechareg)
    {
        $sql1 = "INSERT INTO persona(Nombre, Apellido, IdDocumento, NumIdent, Direccion, NumContacto, Correo, EstadoP, IdZona) VALUES ('$nombre','$apellido','$idDoc','$numIdent','$direccion','$celular','$correo','$estado','$IdZona')";      
        if ($this->conexion->ejecutarConsulta($sql1) === TRUE) {
            // Paso 1: Recuperar el ID de la persona insertada
            $IdPersona = mysqli_insert_id($this->conexion->obtenerConexion());

            // Paso 2: Inserción en la tabla "Pedido"
            $sql2 = "INSERT INTO Pedido (IdPlanes, IdPersona, IdEstadoPer, IdEstadoIns, FechaHora) VALUES ('$planes','$IdPersona','$EstadoIns','$EstaPedido','$fechareg')";
            $resultado = $this->conexion->ejecutarConsulta($sql2);
            return $resultado;
        } else {
            return FALSE;
        }
    }
}