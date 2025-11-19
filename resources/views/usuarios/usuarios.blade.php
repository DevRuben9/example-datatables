@extends('layouts.template')

@section('title','Usuarios')

@section('content')


<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  Nuevo Usuario
</button>

  <table id="tablaPersonas" class="table table-striped">
      <thead>
          <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Paterno</th>
              <th>Materno</th>
              <th>CI</th>
              <th>Acciones</th>
          </tr>
      </thead>
      <tbody>
          </tbody>
  </table>

<!-- Modal crear usuario-->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Formulario Persona</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formPersona">
          @csrf
          <label for="nombre">Nombre</label>
          <input type="text" id="nombre" name="nombre" class="form-control" required>
          <label for="apellido">Apellido Paterno</label>
          <input type="text" id="paterno" name="paterno" class="form-control" required>
          <label for="apellido">Apellido Materno</label>
          <input type="text" id="materno" name="materno" class="form-control" required>
          <label for="apellido">Carnet Identidad</label>
          <input type="text" id="ci" name="ci" class="form-control" required>
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Ingresar</button>
            <button type="button" class="btn btn-danger">Cancelar</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<!-- modal editar -->
<div class="modal fade" id="ModalEditarUsuarios" data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5">Formulario Persona</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formPersona">
          @csrf
          <label for="nombre">Nombre</label>
          <input type="text" id="nombreE" name="nombreE" class="form-control" required>
          <label for="apellido">Apellido Paterno</label>
          <input type="text" id="paternoE" name="paternoE" class="form-control" required>
          <label for="apellido">Apellido Materno</label>
          <input type="text" id="maternoE" name="maternoE" class="form-control" required>
          <label for="apellido">Carnet Identidad</label>
          <input type="text" id="ciE" name="ciE" class="form-control" required>
          <div class="d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn btn-primary">Ingresar</button>
            <button type="button" class="btn btn-danger">Cancelar</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>


<script>

$(document).ready(function() {
  listarUsuarios();
});

function listarUsuarios(){
  let tableUsuarios = $('#tablaPersonas').DataTable({
      "processing": false,
      "serverSide": false,
      "responsive": true,
      "ajax": {
          "url": "{{ route('usuarios.show') }}", // Ruta a tu controlador de DataTables
          "type": "POST",
          "headers": {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      },
      "columns": [
          { "data": "idPersona", "name": "idPersona" },
          { "data": "nombre", "name": "nombre" },
          { "data": "paterno", "name": "apellidoP" },
          { "data": "materno", "name": "apellidoM" },
          { "data": "ci", "name": "ci" },
          {
            "data": null, 
            "render": function (data, type, row) {
                return `
                    <button class="btn btn-sm btn-info" onclick="verDetalles(${row.idPersona})"><i class="fas fa-eye"></i>ver</button>
                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ModalEditarUsuarios" onclick=editar(${row.idPersona}) title="Editar Usuarios">editar<i class="fas fa-edit"></i></button>
                    <button class="btn btn-sm btn-danger" onclick="eliminar(${row.idPersona})"><i class="fas fa-trash-alt"></i>Eliminar</button>
                `;
            },
            "orderable": false,
            "searchable": true
          }
      ],
      "order": [[0, "asc"]],
  });
}

$('#formPersona').submit(function(e){
  e.preventDefault();
  let datos = new FormData($('#formPersona')[0]);
  $.ajax({
    type: 'POST',
    url: "{{ route('saveUsers') }}",
    data: datos,
    "headers": {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    processData: false,
    contentType: false,
    success: function(res){
      console.log(res);
    },
    complete: function(){
      $('#tablaPersonas').DataTable().ajax.reload(null, false);
      $('#staticBackdrop').modal('hide');
    }

  });
 
});

function eliminar(id){
  $.ajax({
    type: 'DELETE',
    url: '/personas/'+id,
    "headers": {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function(res){
      console.log(res);
      $('#tablaPersonas').DataTable().ajax.reload(null, false);
    },
  })
}

function editar(id){
  console.log(id);
}

</script>



@endsection