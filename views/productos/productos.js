function init() {
  $("#form_productos").on("submit", (e) => {
    guardarEditarProducto(e); 
  });
}

const rutaProductos = "../../controllers/productos.controllers.php?op=";
const rutaProveedores = "../../controllers/proveedores.controllers.php?op=";

$(() => {
  cargaListaProductos(); 
});

var cargaListaProductos = () => { 
  var html = "";
  $.get(rutaProductos + "todos", (ListaProductos) => { 
    ListaProductos = JSON.parse(ListaProductos);
    $.each(ListaProductos, (index, producto) => { 
      html += `<tr>
            <td>${index + 1}</td>
            <td>${producto.nombre}</td>
            <td>${producto.codigo}</td>
            <td>${producto.precio_unitario}</td> 
            <td>${producto.proveedor_nombre}</td>
            <td>
            <button class='btn btn-sm' style="background-color: #389C20; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#ModalProductos" onclick='uno(${producto.id_producto})'>Editar</button>
            </td>
          </tr>`; 
    });
    $("#ListaProductos").html(html); 
  });
};

var guardarEditarProducto = (e) => { 
  e.preventDefault();
  var DatosFormulario = new FormData($("#form_productos")[0]);
  var accion = "";
  var id_producto = $("#id_producto").val();

  if (id_producto > 0) {
    accion = rutaProductos + "actualizar";
  } else {
    accion = rutaProductos + "insertar";
  }

  $.ajax({
    url: accion,
    type: "post",
    data: DatosFormulario,
    processData: false,
    contentType: false,
    cache: false,
    success: (respuesta) => {
      
      if (respuesta.includes("ok")) {

        limpiarCajasProducto();

        Swal.fire({
          title: 'Guardado',
          text: 'El producto se guardó con éxito.', 
          icon: 'success',
          confirmButtonText: 'OK'
        }).then((result) => {
          if (result.isConfirmed) 
          {
            cargaListaProductos();
          }
        });

      } else {

        Swal.fire('Error', 'Respuesta del servidor: ' + respuesta, 'error');
      }
    },
  });
};

var uno = async (id_producto) => { 
  await cargarProveedores(); 

  $("#tituloModalProducto").html("Editar Producto"); 
  $.post(rutaProductos + "uno", { id_producto: id_producto }, (producto) => { 
    producto = JSON.parse(producto);
    $("#id_producto").val(producto.id_producto);
    $("#nombre").val(producto.nombre);
    $("#codigo").val(producto.codigo);
    $("#precio_unitario").val(producto.precio_unitario);
    $("#id_proveedor").val(producto.id_proveedor);
  });
};

var cargarProveedores = () => { 
  return new Promise((resolve, reject) => {
    var html = `<option value="0">Seleccione un Proveedor</option>`; 
    $.get(rutaProveedores + "todos", (ListaProveedores) => { 
      ListaProveedores = JSON.parse(ListaProveedores);
      $.each(ListaProveedores, (index, proveedor) => { 
        html += `<option value="${proveedor.id_proveedor}">${proveedor.nombre_empresa}</option>`;
      });
      $("#id_proveedor").html(html); 
      resolve();
    }).fail((error) => {
      reject(error);
    });
  });
};

var limpiarCajasProducto = () => { 
  $("#id_producto").val("");
  $("#nombre").val("");
  $("#codigo").val("");
  $("#precio_unitario").val("");
  $("#id_proveedor").val("0");
  $("#tituloModalProducto").html("Nuevo Producto");
  $("#ModalProductos").modal("hide");
};

init();