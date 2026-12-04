@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Listado de seguridad social</h5>

    <div class="card-body">

    @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_social_security" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif   

        <div class="table-responsive">
            <table id="tablaSeguridadSocial" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="text-align:center;">Código de seguridad social</th>
                        <th style="text-align:center;">Tasa de porcentaje</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($seguridadSocial as $social)
                        <tr>
                            <td>{{ $social->SosCode }}</td>
                            <td>{{ $social->Rate }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                                <!-- BOTÓN EDITAR -->
<button type="button"
        class="btn btn-sm btn-warning edit_social_security"
        data-id="{{ $social->ID }}"
        data-soscode="{{ $social->SosCode }}"
        data-rate="{{ $social->Rate }}">
    <i class="bx bx-edit"></i> Editar
</button>

<!-- BOTÓN ELIMINAR -->
<button type="button"
        class="btn btn-sm btn-danger delete_social_security"
        data-id="{{ $social->ID }}"
        data-soscode="{{ $social->SosCode }}">
    <i class="bx bx-trash"></i> Eliminar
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


<!--------------- AGREGAR SOCIAL SECURITY ---------------------->
<div class="modal fade" id="add_social_security" tabindex="-1"
     aria-labelledby="socialSecurityModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="socialSecurityModalLabel">
                        <i class="bx bx-shield-quarter mr-1"></i>
                        Agregar Seguridad Social
                    </h4>
                    <small class="text-white">
                        Configuración de seguridad social
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_social_security">

                    @csrf

                    <div class="row">

                        <!-- CÓDIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="SosCode" class="form-label">
                                Código
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="SosCode"
                                   name="SosCode"
                                   placeholder="Ej. IGSS"
                                   required>
                        </div>

                        <!-- TASA -->
                        <div class="col-md-6 mb-3">
                            <label for="Rate" class="form-label">
                                Tasa (%)
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="Rate"
                                   name="Rate"
                                   placeholder="Ej. 4.83"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   required>
                        </div>

                    </div>

                </form>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">

                <button type="button" class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button" class="btn btn-success"
                        id="guardar_social_security">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!------------------------------- EDITAR SOCIAL SECURITY -------------------->

<div class="modal fade" id="edit_social_security" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Seguridad Social
                    </h4>
                    <small class="text-white">
                        Modificar información de seguridad social
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_social_security">

                    @csrf

                    <input type="hidden" id="edit_ID" name="ID">

                    <div class="row">

                        <!-- CÓDIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_SosCode" class="form-label">
                                Código
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_SosCode"
                                   name="SosCode"
                                   placeholder="Ej. IGSS"
                                   required>
                        </div>

                        <!-- TASA -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Rate" class="form-label">
                                Tasa (%)
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="edit_Rate"
                                   name="Rate"
                                   placeholder="Ej. 4.83"
                                   step="0.01"
                                   min="0"
                                   max="100"
                                   required>
                        </div>

                    </div>

                </form>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">

                <button type="button" class="btn btn-danger"
                        data-bs-dismiss="modal">
                    <i class="bx bx-x"></i> Cancelar
                </button>

                <button type="button" class="btn btn-success"
                        id="actualizar_social_security">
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

        $('#tablaSeguridadSocial').DataTable({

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


    // ABRIR MODAL AGREGAR SOCIAL SECURITY
$(document).on('click', '.add_social_security', function(e) {

e.preventDefault();

$('#form_social_security')[0].reset();

$('#add_social_security').modal('show');

});


// GUARDAR SOCIAL SECURITY
$('#guardar_social_security').on('click', function (e) {

e.preventDefault();

let form = $('#form_social_security');

// VALIDAR FORMULARIO
if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/social-security/store') }}",
    type: "POST",
    data: formData,

    success: function (response) {

        if (response.success) {

            // CERRAR MODAL
            $('#add_social_security').modal('hide');

            // LIMPIAR FORMULARIO
            form[0].reset();

            // MENSAJE DE ÉXITO
            Swal.fire({
                icon: 'success',
                title: '¡Guardado!',
                text: response.message
            }).then(() => {
                location.reload();
            });

        }

    },

    error: function (xhr) {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message ||
                  'No fue posible guardar la seguridad social.'
        });

    }

});

});



// ABRIR MODAL EDITAR SOCIAL SECURITY
$(document).on('click', '.edit_social_security', function(e) {

e.preventDefault();

let ID = $(this).data('id');
let SosCode = $(this).data('soscode');
let Rate = $(this).data('rate');

// CARGAR DATOS
$('#edit_ID').val(ID);
$('#edit_SosCode').val(SosCode);
$('#edit_Rate').val(Rate);

// MOSTRAR MODAL
$('#edit_social_security').modal('show');

});


// ACTUALIZAR SOCIAL SECURITY
$('#actualizar_social_security').on('click', function (e) {

e.preventDefault();

let form = $('#form_edit_social_security');

// VALIDAR FORMULARIO
if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/social-security/update') }}/" + $('#edit_ID').val(),
    type: "POST",
    data: formData,

    success: function (response) {

        if (response.success) {

            $('#edit_social_security').one('hidden.bs.modal', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            });

            $('#edit_social_security').modal('hide');

        }

    },

    error: function (xhr) {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message ||
                  'No se pudo actualizar la seguridad social.'
        });

    }

});

});



// ELIMINAR SOCIAL SECURITY
$(document).on('click', '.delete_social_security', function () {

let id = $(this).data('id');
let soscode = $(this).data('soscode');

Swal.fire({

    title: '¿Está seguro?',
    text: 'Se eliminará la seguridad social: ' + soscode,
    icon: 'warning',

    showCancelButton: true,

    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',

    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'

}).then((result) => {

    if (result.isConfirmed) {

        $.ajax({

            url: "{{ url('/social-security/delete') }}/" + id,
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
                        ? 'El registro no existe o no pertenece a la empresa seleccionada.'
                        : 'No fue posible eliminar la seguridad social.'
                });

            }

        });

    }

});

});






</script>
@endpush