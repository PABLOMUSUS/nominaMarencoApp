@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Association</h5>

    <div class="card-body">

        @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_association" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif 

        <div class="table-responsive">
            <table id="tablaAssociation" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Association Code</th>
                        <th style="text-align:center;">Tasa de porcentaje %</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($associationSettings as $association)
                        <tr>
                            <td style="text-align:center;">{{ $association->Association_code }}</td>
                            <td style="text-align:center;">{{ $association->Association_rate }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                             
<!-- EDITAR -->
<button type="button"
        class="btn btn-warning edit_association"
        data-id="{{ $association->ID }}"
        data-code="{{ $association->Association_code }}"
        data-rate="{{ $association->Association_rate }}">
    <i class="bx bx-edit"></i>
</button>

<!-- ELIMINAR -->
<button type="button"
        class="btn btn-danger delete_association"
        data-id="{{ $association->ID }}"
        data-code="{{ $association->Association_code }}">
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


<!--------------- AGREGAR ASOCIACION ---------------------->

<div class="modal fade" id="add_association" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-group mr-1"></i>
                        Agregar Asociación
                    </h4>

                    <small class="text-white">
                        Configuración de Asociación
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_association">

                    @csrf

                    <div class="row">

                        <!-- CODIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="Association_code" class="form-label">
                                Código de Asociación
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Association_code"
                                   name="Association_code"
                                   placeholder="Ej. ASO001"
                                   required>
                        </div>

                        <!-- RATE -->
                        <div class="col-md-6 mb-3">
                            <label for="Association_rate" class="form-label">
                                Tasa de Asociación
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Association_rate"
                                   name="Association_rate"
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
                        id="guardar_association">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>

<!--------------- EDITAR ASOCIACION ---------------------->

<div class="modal fade" id="edit_association" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Asociación
                    </h4>

                    <small class="text-white">
                        Modificar información de Asociación
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_association">

                    @csrf

                    <input type="hidden"
                           id="edit_association_ID"
                           name="ID">

                    <div class="row">

                        <!-- CODIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Association_code" class="form-label">
                                Código de Asociación
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Association_code"
                                   name="Association_code"
                                   required>
                        </div>

                        <!-- RATE -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Association_rate" class="form-label">
                                Tasa de Asociación
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Association_rate"
                                   name="Association_rate"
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
                        id="actualizar_association">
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

        $('#tablaAssociation').DataTable({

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


    
// ABRIR MODAL AGREGAR ASOCIACION
$(document).on('click', '.add_association', function(e) {

    e.preventDefault();

    $('#form_association')[0].reset();

    $('#add_association').modal('show');

});


// ABRIR MODAL EDITAR ASOCIACION
$(document).on('click', '.edit_association', function () {

    let id   = $(this).data('id');
    let code = $(this).data('code');
    let rate = $(this).data('rate');

    $('#edit_association_ID').val(id);
    $('#edit_Association_code').val(code);
    $('#edit_Association_rate').val(rate);

    $('#edit_association').modal('show');

});


// GUARDAR ASOCIACION
$('#guardar_association').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_association');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    $.ajax({

        url: "{{ route('association.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_association').modal('hide');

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

            let mensaje = 'No fue posible guardar la Asociación.';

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


// ACTUALIZAR ASOCIACION
$('#actualizar_association').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_edit_association');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let id = $('#edit_association_ID').val();

    $.ajax({

        url: "{{ route('association.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#edit_association').modal('hide');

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

            let mensaje = 'No se pudo actualizar la Asociación.';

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


// ELIMINAR ASOCIACION
$(document).on('click', '.delete_association', function () {

    let id = $(this).data('id');
    let code = $(this).data('code');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el registro de Asociación: ' + code,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ route('association.destroy', ':id') }}".replace(':id', id),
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
                            : 'No fue posible eliminar el registro de Asociación.'
                    });

                }

            });

        }

    });

});



</script>
@endpush