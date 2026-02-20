<?php
require_once(__DIR__ . '/conexion.php');
class TraerDatos {
    private $db;

    public function __construct() {
        $this->db = new Conexion("localhost", "root", "marcelo_2002", "bdfibra");
        $this->db->conectar();
    }

    public function listarPlanes() {
        $query = "SELECT * FROM Planes";
        $result = $this->db->ejecutarConsulta($query);

        $planes = array();
        if ($result) {
            while ($row = $result->fetch_array()) {
                $id = $row['IdPlanes'];
                $megas = $row['Megas'];
                $precio = $row['Precio'];
                
                $planes[] = array('id' => $id ,'megas' => $megas, 'precio' => $precio);
            }
        }


        return $planes;
    }
    public function listarDocumento() {
        $query = "SELECT * FROM Tipodocumento";
        $result = $this->db->ejecutarConsulta($query);

        $documentos = array();
        if ($result) {
            while ($row = $result->fetch_array()) {
                $id = $row['IdDocumento'];
                $docum = $row['Documento'];
                
                
                $documentos[] = array('id' => $id ,'documento' => $docum);
            }
        }


        return $documentos;
    }
    public function listarZonas() {
        $query = "SELECT * FROM ZonaCobertura";
        $result = $this->db->ejecutarConsulta($query);

        $zonas = array();
        if ($result) {
            while ($row = $result->fetch_array()) {
                $id = $row['IdZona'];
                $nombre = $row['NombreZona'];
                
                
                $zonas[] = array('id' => $id ,'zona' => $nombre);
            }
        }


        return $zonas;
    }

    
}
?>