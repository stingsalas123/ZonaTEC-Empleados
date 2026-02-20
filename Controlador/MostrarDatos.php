<?php
require_once(__DIR__ . '/../Modelo/TraerDatos.php');
class MostarDatos {

    private $model;

    public function __construct() {
        $this->model = new TraerDatos();
    }

    public function listarPlanes() {
        return $this->model->listarPlanes();
    }
    public function listarDocumento() {
        return $this->model->listarDocumento();
    }
    public function listarZonas() {
        return $this->model->listarZonas();
    }

}