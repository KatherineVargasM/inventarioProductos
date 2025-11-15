<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/config/sesiones.php'); 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/views/html/head.php'); 
?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Gestión /</span> Inventario</h4>

<div class="card">
    <h5 class="card-header">Stock de Productos</h5>
    <div class="card-body">
        
        <button type="button" 
        class="btn btn-outline-primary mb-3" 
        style="background-color: #008E8F; color: white; border: none;"
        onclick="cargarProductosSinInv();" data-bs-toggle="modal" 
        data-bs-target="#ModalInventario">
            Añadir Stock a Producto 
        </button>
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Producto</th>
                        <th>Proveedor</th>
                        <th>Stock</th>
                        <th>Ubicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0" id="ListaInventario">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalInventario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalInventario"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="form_inventario" method="post">
                <input type="hidden" name="id_inventario" id="id_inventario">
                <div class="modal-body">
                
                    <div id="divSelectProducto" class="form-group mb-3">
                        <label for="id_producto">Producto (nuevo sin stock)</label>
                        <select id="id_producto" name="id_producto" class="form-select" required>
                        </select>
                    </div>
                    
                    <div id="divInfoProducto" class="form-group mb-3" style="display:none;">
                            <label>Producto</label>
                            <input type="text" id="nombre_producto_editar" class="form-control" disabled>
                    </div>

                    <div class="form-group mb-3">
                        <label for="stock">Stock</label>
                        <input type="number" name="stock" id="stock" class="form-control" required min="0">
                    </div>
                    <div class="form-group">
                        <label for="ubicacion">Ubicación</label>
                        <input type="text" name="ubicacion" id="ubicacion" class="form-control">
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
<script src="./inventario.js"></script>