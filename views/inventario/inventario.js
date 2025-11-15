function init() {
  $("#form_inventario").on("submit", (e) => {
    guardarEditarInventario(e);
  });
}

const rutaInventario = "../../controllers/inventario.controllers.php?op=";

$(() => {
  cargaListaInventario();
});

var cargaListaInventario = () => {
  var html = "";
  $.get(rutaInventario + "todos", (ListaInventario) => {
    ListaInventario = JSON.parse(ListaInventario);
    $.each(ListaInventario, (index, item) => {

      html += `<tr>
            <td>${index + 1}</td>
            <td>${item.producto_nombre}</td> 
            <td>${item.proveedor_nombre}</td> 
            <td>${item.stock}</td>
            <td>${item.ubicacion}</td>
            <td>
               <button class='btn btn-sm btn-primary' style="background-color: #389C20 !important; color: white; border-color: #389C20 !important;" data-bs-toggle="modal" data-bs-target="#ModalInventario" onclick='uno(${item.id_inventario})'>Editar Stock</button>
            </td>
           </tr>`;
    });
    $("#ListaInventario").html(html);
  });
};

var guardarEditarInventario = (e) => {
  e.preventDefault();
  var DatosFormulario = new FormData($("#form_inventario")[0]);
  var accion = "";
  var id_inventario = $("#id_inventario").val();

  if (id_inventario > 0) {
    accion = rutaInventario + "actualizar";
  } else {
    accion = rutaInventario + "insertar";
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

        limpiarCajasInventario();

        Swal.fire({
          title: 'Guardado',
          text: 'El inventario se ha actualizado con éxito.',
          icon: 'success',
          confirmButtonText: 'OK'
        }).then((result) => {
          if (result.isConfirmed) {
            cargaListaInventario();
          }
        });

      } else {

        Swal.fire('Error', 'Respuesta del servidor: ' + respuesta, 'error');
      }
    },
  });
};

var uno = (id_inventario) => {
  $("#tituloModalInventario").html("Editar Stock");
  $("#divSelectProducto").hide(); 
  $("#id_producto").removeAttr("required"); 
  $("#divInfoProducto").show(); 

  $.post(rutaInventario + "uno", { id_inventario: id_inventario }, (item) => {
    item = JSON.parse(item);
    $("#id_inventario").val(item.id_inventario);
    $("#stock").val(item.stock);
    $("#ubicacion").val(item.ubicacion);
    $("#nombre_producto_editar").val(item.producto_nombre); 
  });
};


var cargarProductosSinInv = () => {
  $("#tituloModalInventario").html("Añadir Stock");

  $("#divSelectProducto").show();
  $("#id_producto").attr("required", "required");
  $("#divInfoProducto").hide();

  return new Promise((resolve, reject) => {
    var html = `<option value="">Seleccione un Producto</option>`;

    $.get(rutaInventario + "productos_sin_inventario", (ListaProductos) => {
      ListaProductos = JSON.parse(ListaProductos);
      $.each(ListaProductos, (index, producto) => {
        html += `<option value="${producto.id_producto}">${producto.nombre}</option>`;
      });
      $("#id_producto").html(html);
      resolve();
    }).fail((error) => {
      reject(error);
    });
  });
};

var limpiarCajasInventario = () => {
  $("#id_inventario").val("");
  $("#stock").val("");
  $("#ubicacion").val("");
  $("#id_producto").val("");
  $("#ModalInventario").modal("hide");
};

init();