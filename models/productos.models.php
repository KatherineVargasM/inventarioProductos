<?php
require_once('../config/conexion.php');
class productos
{
    public function todos(){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT P.id_producto, P.nombre, P.codigo, P.precio_unitario, PR.nombre_empresa as proveedor_nombre 
                   FROM productos P
                   INNER JOIN proveedores PR ON P.id_proveedor = PR.id_proveedor";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    public function uno($id_producto){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM productos WHERE id_producto = $id_producto";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    public function Insertar($nombre, $codigo, $precio_unitario, $id_proveedor){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "INSERT INTO productos(nombre, codigo, precio_unitario, id_proveedor) 
                   VALUES ('$nombre', '$codigo', $precio_unitario, $id_proveedor)";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'Error al insertar el producto';
        }
        $con->close();
    }

    public function Actualizar($id_producto, $nombre, $codigo, $precio_unitario, $id_proveedor){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "UPDATE productos 
                   SET nombre='$nombre', codigo='$codigo', precio_unitario=$precio_unitario, id_proveedor=$id_proveedor 
                   WHERE id_producto = $id_producto";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'error al actualizar el producto';
        }
        $con->close();
    }
}
?>