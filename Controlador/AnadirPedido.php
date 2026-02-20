<?php

require_once(__DIR__ . '/../Modelo/Pedido.php');

class PedidoController
{
    private $pedido;

    public function __construct()
    {
        $this->pedido = new Pedido();
    }

    public function registrarPedido()
    {
        if (isset($_POST['registro'])) {
            if (strlen($_POST['nombre']) >= 1 && strlen($_POST['apellido']) >= 1 && strlen($_POST['numdocumen']) >= 1 && strlen($_POST['documento']) >= 1 && strlen($_POST['cel']) >= 1 && strlen($_POST['direccion']) >= 1 && strlen($_POST['correo']) >= 1 && strlen($_POST['zona']) >= 1 && strlen($_POST['plan']) >= 1) {
                // Datos para la tabla "persona"
                $nombre = $_POST['nombre'];
                $apellido = $_POST['apellido'];
                $numIdent = $_POST['numdocumen'];
                $idDoc = $_POST['documento'];
                $celular = $_POST['cel'];
                $direccion = $_POST['direccion'];
                $correo = $_POST['correo'];
                $estado = 2;
                $IdZona = $_POST['zona'];

                // Datos para la tabla "Pedido"
                $planes = $_POST['plan'];
                $EstaPedido = 1;
                $EstadoIns = 1;
                date_default_timezone_set('America/Lima');
                $fechareg = date("Y-m-d H:i:s");

                $resultado = $this->pedido->RegistarPedido($nombre, $apellido, $idDoc, $numIdent, $direccion, $celular, $correo, $estado, $IdZona, $planes, $EstadoIns, $EstaPedido, $fechareg);

                if ($resultado === TRUE) {
                    $this->mostrarMensajeExitoso();
                } else {
                    $this->mostrarMensajeError();
                }
            } else {
                $this->mostrarMensajeCamposIncompletos();
            }
        }
    }

    private function mostrarMensajeExitoso()
    {
        // Mostrar mensaje de éxito en SweetAlert2
        ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Te has inscrito correctamente!',
                showConfirmButton: false,
                timer: 2000
            }).then(function () {
                
            });
        </script>
        <?php
    }

    private function mostrarMensajeError()
    {
        // Mostrar mensaje de error en SweetAlert2
        ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: '¡Ups, ha ocurrido un error, vuelve a Intentarlo!',
                showConfirmButton: false,
                timer: 2000
            }).then(function () {
                // Hacer cualquier acción adicional después del error
            });
        </script>
        <?php
    }

    private function mostrarMensajeCamposIncompletos()
    {
        // Mostrar mensaje de campos incompletos en SweetAlert2
        ?>
        <script>
            Swal.fire({
                icon: 'warning',
                title: '¡Por favor complete los campos!',
                showConfirmButton: false,
                timer: 2000
            }).then(function () {
                // Hacer cualquier acción adicional después de mostrar el mensaje
            });
        </script>
        <?php
    }
}