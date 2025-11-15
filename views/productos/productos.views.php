<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/config/sesiones.php'); 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/views/html/head.php'); 
?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Gestión /</span> Productos</h4>

<div class="card">
    <h5 class="card-header">Lista de Productos</h5>
    <div class="card-body"> 
        
        <button type="button" 
        class="btn btn-outline-primary mb-3" 
        style="background-color: #008E8F; color: white; border: none;"
        onclick="cargarProveedores();" data-bs-toggle="modal" 
        data-bs-target="#ModalProductos"> Nuevo Producto
        </button>
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Código</th>
                        <th>Precio Unitario</th> 
                        <th>Proveedor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0" id="ListaProductos">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalProductos" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalProducto">Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="form_productos" method="post">
                <input type="hidden" name="id_producto" id="id_producto">
                
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="nombre">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="codigo">Código</label>
                        <input type="text" name="codigo" id="codigo" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="precio_unitario">Precio Unitario</label>
                        <input type="number" name="precio_unitario" id="precio_unitario" class="form-control" placeholder="Ej: 450000.00" required step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label for="id_proveedor">Proveedor</label>
                        <select id="id_proveedor" name="id_proveedor" class="form-select" required>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/views/html/scripts.php'); 
?>
<script src="./productos.js"></script>