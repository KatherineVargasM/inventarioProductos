<?php
error_reporting(0);
require_once("../models/productos.models.php");
$Productos = new productos;

switch ($_GET["op"]) {
    case 'todos':
        $datos = array();
        $datos = $Productos->todos();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;
    case 'uno':
        $id_producto = $_POST["id_producto"];
        $datos = $Productos->uno($id_producto);
        $res = mysqli_fetch_assoc($datos);
        echo json_encode($res);
        break;
    case 'insertar':
        $nombre = $_POST["nombre"];
        $codigo = $_POST["codigo"];
        $precio_unitario = $_POST["precio_unitario"];
        $id_proveedor = $_POST["id_proveedor"];
        $datos = $Productos->Insertar($nombre, $codigo, $precio_unitario, $id_proveedor);
        echo json_encode($datos);
        break;
    case 'actualizar':
        $id_producto = $_POST["id_producto"];
        $nombre = $_POST["nombre"];
        $codigo = $_POST["codigo"];
        $precio_unitario = $_POST["precio_unitario"];
        $id_proveedor = $_POST["id_proveedor"];
        $datos = $Productos->Actualizar($id_producto, $nombre, $codigo, $precio_unitario, $id_proveedor);
        echo json_encode($datos);
        break;
}
?>