@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">User List</h5>

    <div class="card-body">

    @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_user" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif 

        <div class="table-responsive">
            <table id="tablaUserManagement" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Username</th>
                        <th style="text-align:center;">Email de la Sucursal</th>
                        <th style="text-align:center;">User Type</th>
                        <th style="text-align:center;">Estatus</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($userManagement as $userList)
                        <tr>
                            <td style="text-align:center;">{{ $userList->Username }}</td>
                            <td style="text-align:center;">{{ $userList->Email }}</td>
                            <td style="text-align:center;">{{ $userList->Account_Type }}</td>
                            <td style="text-align:center;">{{ $userList->Status }}</td>
                            <td style="text-align:center;">

@if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

<button type="button"
        class="btn btn-warning edit_user"
        data-id="{{ $userList->ID }}"
        data-username="{{ $userList->Username }}"
        data-email="{{ $userList->Email }}"
        data-type="{{ $userList->Account_Type }}"
        data-status="{{ $userList->Status }}">

    <i class="bx bx-edit"></i>
</button>

<button type="button"
        class="btn btn-danger delete_user"
        data-id="{{ $userList->ID }}"
        data-username="{{ $userList->Username }}">

    <i class="bx bx-trash"></i>
</button>

@endif 

</td>
                        </tr>
                   
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



<!-- AGREGAR USUARIO -->
<div class="modal fade" id="add_user_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-user mr-1"></i>
                        Agregar Usuario
                    </h4>

                    <small class="text-white">
                        Configuración de usuarios del sistema
                    </small>
                </div>
            </div>

            <div class="modal-body">

                <form id="form_user">

                    @csrf

                    <div class="row">

                        <!-- USERNAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>

                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   id="username"
                                   placeholder="Ingrese username"
                                   required>
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                   class="form-control"
                                   name="user_email"
                                   id="user_email"
                                   placeholder="Ingrese correo electrónico"
                                   required>
                        </div>

                        <!-- USER TYPE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo de Usuario</label>

                            <select class="form-control"
                                    name="user_type"
                                    id="user_type"
                                    required>

                                <option value="">Seleccione tipo</option>
                                <option value="Admin">Administrator</option>
                                <option value="Operator">Operator</option>
                                <option value="Inquiry">Inquiry</option>

                            </select>
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Contraseña</label>

                            <input type="password"
                                   class="form-control"
                                   name="user_password"
                                   id="user_password"
                                   placeholder="Ingrese contraseña"
                                   required>
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>

                            <select class="form-control"
                                    name="user_status"
                                    id="user_status"
                                    required>

                                <option value="">Seleccione estado</option>
                                <option value="Active">Active</option>
                                <option value="Banned">Banned</option>

                            </select>
                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button"
                        class="btn btn-success"
                        id="guardar_usuario">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>



<!-- EDITAR USUARIO -->
<div class="modal fade" id="edit_user_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">

                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Usuario
                    </h4>

                    <small class="text-white">
                        Modificar información del usuario
                    </small>
                </div>

            </div>

            <div class="modal-body">

                <form id="form_edit_user">

                    @csrf

                    <input type="hidden"
                           name="user_id"
                           id="edit_user_id">

                    <div class="row">

                        <!-- USERNAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>

                            <input type="text"
                                   class="form-control"
                                   name="username"
                                   id="edit_username"
                                   required>
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                   class="form-control"
                                   name="user_email"
                                   id="edit_user_email"
                                   required>
                        </div>

                        <!-- USER TYPE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipo de Usuario</label>

                            <select class="form-control"
                                    name="user_type"
                                    id="edit_user_type"
                                    required>

                                <option value="Admin">Administrator</option>
                                <option value="Operator">Operator</option>
                                <option value="Inquiry">Inquiry</option>

                            </select>
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nueva Contraseña
                            </label>

                            <input type="password"
                                   class="form-control"
                                   name="user_password"
                                   id="edit_user_password"
                                   placeholder="Dejar vacío para conservar actual">
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>

                            <select class="form-control"
                                    name="user_status"
                                    id="edit_user_status"
                                    required>

                                <option value="Active">Active</option>
                                <option value="Banned">Banned</option>

                            </select>
                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button"
                        class="btn btn-success"
                        id="actualizar_usuario">
                    <i class="bx bx-save"></i> Actualizar
                </button>

            </div>

        </div>
    </div>
</div>


@endsection

@push('datatable-scripts')
<script>
    $(document).ready(function () {

        $('#tablaUserManagement').DataTable({

            pageLength: 10,

            lengthMenu: [10, 25, 50, 100],

            dom: 'Bflrtip',

            language: {
                search: "Buscar:",
                lengthMenu: "Mostrar _MENU_ registros",
                info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                infoEmpty: "Sin registros",
                zeroRecords: "No se encontraron resultados",
                emptyTable: "No hay registros disponibles",
                paginate: {
                    previous: "Anterior",
                    next: "Siguiente"
                }
            },

            buttons: [
                {
                    extend: 'excelHtml5',
                    text: 'Excel',
                    className: 'btn btn-success btn-sm'
                },
                {
                    extend: 'pdfHtml5',
                    text: 'PDF',
                    className: 'btn btn-danger btn-sm'
                },
                {
                    extend: 'csvHtml5',
                    text: 'CSV',
                    className: 'btn btn-info btn-sm'
                },
                {
                    extend: 'print',
                    text: 'Imprimir',
                    className: 'btn btn-secondary btn-sm'
                }
            ]

        });

    });


    
/* ABRIR MODAL AGREGAR USUARIO */

$(document).on('click', '.add_user', function(e) {

e.preventDefault();

$('#form_user')[0].reset();

$('#add_user_model').modal('show');

});


/* GUARDAR USUARIO */

$('#guardar_usuario').on('click', function() {

let form = $('#form_user');

$.ajax({

    url: "{{ route('users.store') }}",
    type: "POST",
    data: form.serialize(),

    success: function(response) {

        if (response.success) {

            $('#add_user_model').modal('hide');

            form[0].reset();

            Swal.fire({
                icon: 'success',
                title: 'Correcto',
                text: response.message,
                confirmButtonText: 'Aceptar'

            }).then((result) => {

                if (result.isConfirmed) {
                    location.reload();
                }

            });

        }

    },

    error: function(xhr) {

        if (xhr.status === 422) {

            let errors = xhr.responseJSON.errors;

            let mensaje = Object.values(errors)
                .flat()
                .join('\n');

            Swal.fire({
                icon: 'warning',
                title: 'Verifique los datos',
                text: mensaje
            });

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No fue posible guardar el usuario.'
            });

        }

    }

});

});


/* ABRIR MODAL EDITAR USUARIO */

$(document).on('click', '.edit_user', function() {

let id = $(this).data('id');
let username = $(this).data('username');
let email = $(this).data('email');
let type = $(this).data('type');
let status = $(this).data('status');

$('#edit_user_id').val(id);
$('#edit_username').val(username);
$('#edit_user_email').val(email);
$('#edit_user_type').val(type);
$('#edit_user_status').val(status);

// Siempre limpiar contraseña
$('#edit_user_password').val('');

$('#edit_user_model').modal('show');

});


/* ACTUALIZAR USUARIO */

$('#actualizar_usuario').on('click', function() {

let id = $('#edit_user_id').val();

$.ajax({

    url: "{{ url('/users/update') }}/" + id,
    type: "PUT",
    data: $('#form_edit_user').serialize(),

    success: function(response) {

        $('#edit_user_model').one('hidden.bs.modal', function() {

            Swal.fire({
                icon: 'success',
                title: 'Correcto',
                text: response.message

            }).then(() => {

                location.reload();

            });

        });

        $('#edit_user_model').modal('hide');

    },

    error: function(xhr) {

        if (xhr.status === 422) {

            let errors = xhr.responseJSON.errors;

            let mensaje = Object.values(errors)
                .flat()
                .join('\n');

            Swal.fire({
                icon: 'warning',
                title: 'Verifique los datos',
                text: mensaje
            });

        } else if (xhr.status === 404) {

            Swal.fire({
                icon: 'error',
                title: 'No encontrado',
                text: 'El usuario no existe.'
            });

        } else {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No fue posible actualizar el usuario.'
            });

        }

    }

});

});


/* ELIMINAR USUARIO */

$(document).on('click', '.delete_user', function() {

let id = $(this).data('id');
let username = $(this).data('username');

Swal.fire({

    title: '¿Está seguro?',
    text: 'Se eliminará el usuario: ' + username,
    icon: 'warning',

    showCancelButton: true,

    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',

    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'

}).then((result) => {

    if (result.isConfirmed) {

        $.ajax({

            url: "{{ url('/users/delete') }}/" + id,
            type: "DELETE",

            data: {
                _token: "{{ csrf_token() }}"
            },

            success: function(response) {

                Swal.fire({
                    icon: 'success',
                    title: 'Eliminado',
                    text: response.message

                }).then(() => {

                    location.reload();

                });

            },

            error: function(xhr) {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.status === 404
                        ? 'El usuario no existe.'
                        : 'No fue posible eliminar el usuario.'
                });

            }

        });

    }

});

});


</script>
@endpush

<style>
.swal2-container {
    z-index: 99999 !important;
}
</style>    