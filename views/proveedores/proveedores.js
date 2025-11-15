function init() {
  $("#form_proveedores").on("submit", (e) => { 
    guardarEditarProveedor(e); 
  });
}

const rutaProveedores = "../../controllers/proveedores.controllers.php?op=";

$(() => {
  cargaListaProveedores(); 
});

var cargaListaProveedores = () => { 
  var html = "";
  $.get(rutaProveedores + "todos", (ListaProveedores) => { 
    ListaProveedores = JSON.parse(ListaProveedores);
    $.each(ListaProveedores, (index, proveedor) => { 
      html += `<tr>
            <td>${index + 1}</td>
            <td>${proveedor.nombre_empresa}</td>
            <td>${proveedor.representante}</td>
            <td>${proveedor.telefono}</td> 
            <td>
                <button class='btn btn-sm' style="background-color: #389C20; color: white; border: none;" data-bs-toggle="modal" data-bs-target="#ModalProveedores" onclick='uno(${proveedor.id_proveedor})'>Editar</button>
                <button class='btn btn-sm btn-danger' onclick='eliminar(${proveedor.id_proveedor})'>Eliminar</button>
            </td>
          </tr>`; 
    });
    $("#ListaProveedores").html(html);
  });
};

var guardarEditarProveedor = (e) => {
  e.preventDefault();
  var DatosFormulario = new FormData($("#form_proveedores")[0]);
  var accion = "";
  var id_proveedor = $("#id_proveedor").val(); 

  if (id_proveedor > 0) {
    accion = rutaProveedores + "actualizar";
  } else {
    accion = rutaProveedores + "insertar";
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

        limpiarCajasProveedor(); 

        Swal.fire({
          title: 'Guardado',
          text: 'El proveedor se guardó con éxito.',
          icon: 'success',
          confirmButtonText: 'OK'
        }).then((result) => {
          if (result.isConfirmed) {
            cargaListaProveedores(); 
          }
        });

      } else {
        Swal.fire('Error', 'Respuesta del servidor: ' + respuesta, 'error');
      }
    },
  });
};

var uno = (id_proveedor) => { 
  $("#tituloModalProveedor").html("Editar Proveedor"); 
  $.post(rutaProveedores + "uno", { id_proveedor: id_proveedor }, (proveedor) => { 
    proveedor = JSON.parse(proveedor);
    $("#id_proveedor").val(proveedor.id_proveedor);
    $("#nombre_empresa").val(proveedor.nombre_empresa);
    $("#representante").val(proveedor.representante);
    $("#telefono").val(proveedor.telefono);
  });
};


var eliminar = (id_proveedor) => { 
  Swal.fire({
    title: '¿Estás seguro?',
    text: "No podrás revertir esto.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      $.post(rutaProveedores + "eliminar", { id_proveedor: id_proveedor }, (respuesta) => {
        if (respuesta.includes("ok")) {
          Swal.fire('Eliminado', 'El proveedor ha sido eliminado.', 'success');
          cargaListaProveedores();
        } else {
          Swal.fire('Error', 'No se pudo eliminar el proveedor.', 'error');
        }
      });
    }
  });
};

var limpiarCajasProveedor = () => {
  $("#id_proveedor").val("");
  $("#nombre_empresa").val("");
  $("#representante").val("");
  $("#telefono").val("");
  $("#tituloModalProveedor").html("Nuevo Proveedor");
  $("#ModalProveedores").modal("hide");
};

init();