<?php
error_reporting(0);
require_once("../models/proveedores.models.php");
$Proveedores = new proveedores;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Proveedores->todos();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
    case 'uno':
        $id_proveedor = $_POST["id_proveedor"];
        $datos = $Proveedores->uno($id_proveedor);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
    case 'insertar':
        $nombre_empresa = $_POST["nombre_empresa"];
        $representante = $_POST["representante"];
        $telefono = $_POST["telefono"];
        $datos = $Proveedores->Insertar($nombre_empresa, $representante, $telefono);
        echo json_encode($datos);
        break;
    case 'actualizar':
        $id_proveedor = $_POST["id_proveedor"];
        $nombre_empresa = $_POST["nombre_empresa"];
        $representante = $_POST["representante"];
        $telefono = $_POST["telefono"];
        $datos = $Proveedores->Actualizar($id_proveedor, $nombre_empresa, $representante, $telefono);
        echo json_encode($datos);
        break;
    case 'eliminar':
        $id_proveedor = $_POST["id_proveedor"];
        $datos = $Proveedores->Eliminar($id_proveedor);
        echo json_encode($datos);
        break;
}
?>