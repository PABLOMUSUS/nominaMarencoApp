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
                <thead  class="table-dark">
                    <tr>
                        <th style="text-align:center;">Código de seguridad social</th>
                        <th style="text-align:center;">Tasa de porcentaje</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($seguridadSocial as $social)
                        <tr>
                            <td style="text-align:center;">{{ $social->SosCode }}</td>
                            <td style="text-align:center;">{{ $social->Rate }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                             
<!-- EDITAR -->
<button type="button"
        class="btn btn-warning edit_social_security"
        data-id="{{ $social->ID }}"
        data-code="{{ $social->SosCode }}"
        data-rate="{{ $social->Rate }}">
    <i class="bx bx-edit"></i>
</button>

<!-- ELIMINAR -->
<button type="button"
        class="btn btn-danger delete_social_security"
        data-id="{{ $social->ID }}"
        data-code="{{ $social->SosCode }}">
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


<!--------------- AGREGAR SEGURIDAD SOCIAL ---------------------->

<div class="modal fade" id="add_social_security" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-shield-quarter mr-1"></i>
                        Agregar Seguridad Social
                    </h4>
                    <small class="text-white">
                        Configuración de Seguridad Social
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_social_security">

                    @csrf

                    <div class="row">

                        <!-- CODIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="SosCode" class="form-label">
                                Código de Seguridad Social
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="SosCode"
                                   name="SosCode"
                                   placeholder="Ej. IGSS"
                                   required>
                        </div>

                        <!-- RATE -->
                        <div class="col-md-6 mb-3">
                            <label for="Rate" class="form-label">
                                Tasa de Seguridad Social
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Rate"
                                   name="Rate"
                                   placeholder="Ingrese la tasa"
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


<!--------------- EDITAR SEGURIDAD SOCIAL ---------------------->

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
                        Modificar información de Seguridad Social
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_social_security">

                    @csrf

                    <input type="hidden"
                           id="edit_social_security_ID"
                           name="ID">

                    <div class="row">

                        <!-- CODIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_SosCode" class="form-label">
                                Código de Seguridad Social
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_SosCode"
                                   name="SosCode"
                                   required>
                        </div>

                        <!-- RATE -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Rate" class="form-label">
                                Tasa de Seguridad Social
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Rate"
                                   name="Rate"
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

                <button type="button" class="btn btn-warning"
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

    


    
// ABRIR MODAL AGREGAR SEGURIDAD SOCIAL
$(document).on('click', '.add_social_security', function(e) {

    e.preventDefault();

    $('#form_social_security')[0].reset();

    $('#add_social_security').modal('show');

});


// ABRIR MODAL EDITAR SEGURIDAD SOCIAL
$(document).on('click', '.edit_social_security', function () {

    let id   = $(this).data('id');
    let code = $(this).data('code');
    let rate = $(this).data('rate');

    $('#edit_social_security_ID').val(id);
    $('#edit_SosCode').val(code);
    $('#edit_Rate').val(rate);

    $('#edit_social_security').modal('show');

});


// GUARDAR SEGURIDAD SOCIAL
$('#guardar_social_security').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_social_security');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    $.ajax({

        url: "{{ route('social_security.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_social_security').modal('hide');

                form[0].reset();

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

            let mensaje = 'No fue posible guardar la Seguridad Social.';

            if (xhr.status === 422) {

                mensaje = Object.values(xhr.responseJSON.errors)
                    .flat().join('\n');

            } else if (xhr.responseJSON?.message) {

                mensaje = xhr.responseJSON.message;

            }

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: mensaje
            });

        }

    });

});


// ACTUALIZAR SEGURIDAD SOCIAL
$('#actualizar_social_security').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_edit_social_security');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let id = $('#edit_social_security_ID').val();

    $.ajax({

        url: "{{ route('social_security.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#edit_social_security').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: '¡Actualizado!',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            }

        },

        error: function (xhr) {

            let mensaje = 'No se pudo actualizar la Seguridad Social.';

            if (xhr.status === 404) {

                mensaje = 'El registro no existe o no pertenece a la empresa seleccionada.';

            } else if (xhr.status === 422) {

                mensaje = Object.values(xhr.responseJSON.errors)
                    .flat().join('\n');

            } else if (xhr.responseJSON?.message) {

                mensaje = xhr.responseJSON.message;

            }

            Swal.fire({
                icon: 'error',
                title: 'Error al actualizar',
                text: mensaje
            });

        }

    });

});


// ELIMINAR SEGURIDAD SOCIAL
$(document).on('click', '.delete_social_security', function () {

    let id = $(this).data('id');
    let code = $(this).data('code');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el registro de Seguridad Social: ' + code,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ route('social_security.destroy', ':id') }}".replace(':id', id),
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
                            : 'No fue posible eliminar el registro de Seguridad Social.'
                    });

                }

            });

        }

    });

});


</script>
@endpush