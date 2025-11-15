<?php
require_once('../config/conexion.php');
class inventario
{
    public function todos(){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT I.id_inventario, I.stock, I.ubicacion, P.nombre as producto_nombre, PR.nombre_empresa as proveedor_nombre
                   FROM inventario I
                   INNER JOIN productos P ON I.id_producto = P.id_producto
                   INNER JOIN proveedores PR ON P.id_proveedor = PR.id_proveedor";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }
    
    public function uno($id_inventario){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT I.*, P.nombre as producto_nombre 
                   FROM inventario I
                   INNER JOIN productos P ON I.id_producto = P.id_producto
                   WHERE I.id_inventario = $id_inventario";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }

    public function Insertar($id_producto, $stock, $ubicacion){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "INSERT INTO inventario(id_producto, stock, ubicacion) 
                   VALUES ($id_producto, $stock, '$ubicacion')";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'Error al insertar el stock';
        }
        $con->close();
    }

    public function Actualizar($id_inventario, $stock, $ubicacion){
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "UPDATE inventario 
                   SET stock=$stock, ubicacion='$ubicacion' 
                   WHERE id_inventario = $id_inventario";
        if (mysqli_query($con, $cadena)) {
            return "ok";
        } else {
            return 'error al actualizar el stock';
        }
        $con->close();
    }

    public function productosSinInventario()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $cadena = "SELECT * FROM productos 
                   WHERE id_producto NOT IN (SELECT id_producto FROM inventario)";
        $datos = mysqli_query($con, $cadena);
        return $datos;
        $con->close();
    }
}
?>