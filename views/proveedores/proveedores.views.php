<?php 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/config/sesiones.php'); 
require_once($_SERVER['DOCUMENT_ROOT'] . '/inventario_productos/views/html/head.php'); 
?>
<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Gestión /</span> Proveedores</h4>

<div class="card">
    <h5 class="card-header">Lista de Proveedores</h5>
    <div class="card-body"> 
        
        <button type="button" 
        class="btn btn-outline-primary mb-3" 
        style="background-color: #008E8F; color: white; border: none;"
        data-bs-toggle="modal" 
        data-bs-target="#ModalProveedores"> Nuevo Proveedor
        </button>
        
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Empresa</th>
                        <th>Representante</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0" id="ListaProveedores">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalProveedores" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalProveedor">Nuevo Proveedor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="form_proveedores" method="post">
                <input type="hidden" name="id_proveedor" id="id_proveedor">
                
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="nombre_empresa">Nombre Empresa</label>
                        <input type="text" name="nombre_empresa" id="nombre_empresa" class="form-control" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="representante">Representante</label>
                        <input type="text" name="representante" id="representante" class="form-control">
                    </div>
                    <div class="form-group mb-3">
                        <label for="telefono">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control">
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
<script src="./proveedores.js"></script>