<?php
require_once('../config/conexion.php');

class proveedores
{
    public function todos(){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM proveedores";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    public function uno($id_proveedor){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM proveedores WHERE id_proveedor = $id_proveedor";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    public function Insertar($nombre_empresa, $representante, $telefono){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "INSERT INTO proveedores(nombre_empresa, representante, telefono) VALUES ('$nombre_empresa', '$representante', '$telefono')";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'Error al insertar en la base de datos';
        }
        $con->close();
    }

    public function Actualizar($id_proveedor, $nombre_empresa, $representante, $telefono){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "UPDATE proveedores SET nombre_empresa='$nombre_empresa', representante='$representante', telefono='$telefono' WHERE id_proveedor= $id_proveedor";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'error al actualizar el registro';
        }
        $con->close();
    }

    public function Eliminar($id_proveedor){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "DELETE FROM proveedores WHERE id_proveedor = $id_proveedor";
        if (mysqli_query($con, $cadena)) {
            return 'ok';
        } else {
            return false;
        }
        $con->close();
    }
    
    public function totalProveedores(){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT count(*) as TOTAL FROM proveedores";
        $datos = mysqli_query($con, $cadena);
        $resultado = mysqli_fetch_assoc($datos);
        return $resultado['TOTAL'];
        $con->close();
    }
}
?>