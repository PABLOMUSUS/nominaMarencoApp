@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Email List</h5>

    <div class="card-body">

    @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_company_email" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif 

        <div class="table-responsive">
            <table id="tablaEmailManagement" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Email Address</th>
                        <th style="text-align:center;">SMTP Password</th>
                        <th style="text-align:center;">Host Server</th>
                        <th style="text-align:center;">SMTP Secure</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($emailManagement as $emailList)
                        <tr>
                            <td style="text-align:center;">{{ $emailList->Company_Email }}</td>
                            <td style="text-align:center;">{{ $emailList->Company_Email_Password }}</td>
                            <td style="text-align:center;">{{ $emailList->Host_Server }}</td>
                            <td style="text-align:center;">SSL</td>
                            <td style="text-align:center;">

@if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

<button type="button"
            class="btn btn-warning edit_company_email"
            data-id="{{ $emailList->ID }}"
            data-email="{{ $emailList->Company_Email }}"
            data-password="{{ $emailList->Company_Email_Password }}"
            data-host="{{ $emailList->Host_Server }}">

        <i class="bx bx-edit"></i> 

    </button>

<button type="button"
        class="btn btn-danger delete_company_email"
        data-id="{{ $emailList->ID }}"
        data-email="{{ $emailList->Company_Email }}">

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


<!-- AGREGAR CONFIGURACIÓN DE CORREO -->
<div class="modal fade" id="add_company_email" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-envelope mr-1"></i>
                        Agregar Correo Electrónico
                    </h4>
                    <small class="text-white">
                        Configuración del servidor de correo
                    </small>
                </div>
            </div>

            <div class="modal-body">

                <form id="form_company_email">

                    @csrf

                    <div class="row">

                        <!-- CORREO -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Correo Electrónico
                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="Company_Email"
                                   id="Company_Email"
                                   placeholder="ejemplo@empresa.com"
                                   required>

                        </div>

                        <!-- CONTRASEÑA -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Contraseña
                            </label>

                            <input type="password"
                                   class="form-control"
                                   name="Company_Email_Password"
                                   id="Company_Email_Password"
                                   placeholder="Ingrese la contraseña"
                                   required>

                        </div>

                        <!-- HOST -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Servidor SMTP
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Host_Server"
                                   id="Host_Server"
                                   placeholder="smtp.gmail.com"
                                   required>

                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button" class="btn btn-success"
                        id="guardar_company_email">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!-- EDITAR CONFIGURACIÓN DE CORREO -->
<div class="modal fade" id="edit_company_email" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">

                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Correo Electrónico
                    </h4>

                    <small class="text-white">
                        Modificar configuración del servidor de correo
                    </small>
                </div>

            </div>

            <div class="modal-body">

                <form id="form_edit_company_email">

                    @csrf

                    <input type="hidden" name="ID" id="edit_email_ID">

                    <div class="row">

                        <!-- CORREO -->
                        <div class="col-md-12 mb-3">

                            <label class="form-label">
                                Correo Electrónico
                            </label>

                            <input type="email"
                                   class="form-control"
                                   name="Company_Email"
                                   id="edit_Company_Email"
                                   required>

                        </div>

                        <!-- CONTRASEÑA -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Contraseña
                            </label>

                            <input type="password"
                                   class="form-control"
                                   name="Company_Email_Password"
                                   id="edit_Company_Email_Password"
                                   required>

                        </div>

                        <!-- HOST -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Servidor SMTP
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Host_Server"
                                   id="edit_Host_Server"
                                   required>

                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button" class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button" class="btn btn-success"
                        id="actualizar_company_email">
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

        $('#tablaEmailManagement').DataTable({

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


    $(document).on('click', '.add_company_email', function(e) {

e.preventDefault();

$('#form_company_email')[0].reset();

$('#add_company_email').modal('show');

});


$('#guardar_company_email').on('click', function () {

let form = $('#form_company_email');

$.ajax({

    url: "{{ route('company_email.store') }}",
    type: "POST",
    data: form.serialize(),

    success: function (response) {

        if (response.success) {

            $('#add_company_email').modal('hide');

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

    error: function (xhr) {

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
                text: 'No fue posible guardar la configuración del correo.'
            });

        }

    }

});

});



$(document).on('click', '.edit_company_email', function () {

let id = $(this).data('id');
let email = $(this).data('email');
let password = $(this).data('password');
let host = $(this).data('host');

$('#edit_email_ID').val(id);

$('#edit_Company_Email').val(email);

$('#edit_Company_Email_Password').val(password);

$('#edit_Host_Server').val(host);

$('#edit_company_email').modal('show');

});



$('#actualizar_company_email').on('click', function () {

let id = $('#edit_email_ID').val();

$.ajax({

    url: "{{ url('/company-email/update') }}/" + id,
    type: "PUT",

    data: $('#form_edit_company_email').serialize(),

    success: function (response) {

        $('#edit_company_email').one('hidden.bs.modal', function () {

            Swal.fire({
                icon: 'success',
                title: 'Correcto',
                text: response.message
            }).then(() => {

                location.reload();

            });

        });

        $('#edit_company_email').modal('hide');

    },

    error: function (xhr) {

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
                text: 'No fue posible actualizar la configuración del correo.'
            });

        }

    }

});

});


// ELIMINAR CONFIGURACIÓN DE CORREO
$(document).on('click', '.delete_company_email', function () {

let id = $(this).data('id');
let email = $(this).data('email');

Swal.fire({

    title: '¿Está seguro?',
    text: 'Se eliminará la configuración del correo: ' + email,
    icon: 'warning',

    showCancelButton: true,

    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',

    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'

}).then((result) => {

    if (result.isConfirmed) {

        $.ajax({

            url: "{{ url('/company-email/delete') }}/" + id,
            type: "DELETE",

            data: {
                _token: "{{ csrf_token() }}"
            },

            success: function (response) {

                Swal.fire({
                    icon: 'success',
                    title: 'Eliminado',
                    text: response.message
                }).then(() => {

                    location.reload();

                });

            },

            error: function (xhr) {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: xhr.status === 404
                        ? 'La configuración no existe o no pertenece a la empresa seleccionada.'
                        : 'No fue posible eliminar la configuración del correo.'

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