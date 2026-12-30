@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de Impuestos Familiares</h5>

    <div class="card-body">
        
        @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_family_tax" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif   

        <div class="table-responsive">
            <table id="tablaImpuestoFamiliar" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Número de Niños</th>
                        <th style="text-align:center;">Importe del Impuesto</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($impuestoFamiliar as $familiar)
                        <tr>
                            <td style="text-align:center;">{{ $familiar->Kids_nos }}</td>
                            <td style="text-align:center;">{{ $familiar->Kid_Value }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                             
<!-- EDITAR -->
<button type="button"
        class="btn btn-warning edit_family_tax"
        data-id="{{ $familiar->ID }}"
        data-kids="{{ $familiar->Kids_nos }}"
        data-value="{{ $familiar->Kid_Value }}">
    <i class="bx bx-edit"></i>
</button>

<!-- ELIMINAR -->
<button type="button"
        class="btn btn-danger delete_family_tax"
        data-id="{{ $familiar->ID }}"
        data-kids="{{ $familiar->kids_nos }}">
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


<!--------------- AGREGAR IMPUESTO FAMILIAR ---------------------->

<div class="modal fade" id="add_family_tax" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-group mr-1"></i>
                        Agregar Impuesto Familiar
                    </h4>

                    <small class="text-white">
                        Configuración de cantidad y valor por hijos
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_family_tax">

                    @csrf

                    <div class="row">

                        <!-- NUMERO DE HIJOS -->
                        <div class="col-md-6 mb-3">
                            <label for="kids_nos" class="form-label">
                                Número de Hijos
                            </label>

                            <input type="number"
                                   step="1"
                                   min="0"
                                   class="form-control"
                                   id="kids_nos"
                                   name="kids_nos"
                                   placeholder="Ingrese número de hijos"
                                   required>
                        </div>

                        <!-- VALOR POR HIJO -->
                        <div class="col-md-6 mb-3">
                            <label for="Kid_Value" class="form-label">
                                Valor por Hijo
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Kid_Value"
                                   name="Kid_Value"
                                   placeholder="Ingrese valor por hijo"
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
                        id="guardar_family_tax">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!--------------- EDITAR IMPUESTO FAMILIAR ---------------------->

<div class="modal fade" id="edit_family_tax" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Impuesto Familiar
                    </h4>

                    <small class="text-white">
                        Modificar cantidad y valor por hijos
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_family_tax">

                    @csrf

                    <input type="hidden"
                           id="edit_family_tax_ID"
                           name="ID">

                    <div class="row">

                        <!-- NUMERO DE HIJOS -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_kids_nos" class="form-label">
                                Número de Hijos
                            </label>

                            <input type="number"
                                   step="1"
                                   min="0"
                                   class="form-control"
                                   id="edit_kids_nos"
                                   name="kids_nos"
                                   required>
                        </div>

                        <!-- VALOR POR HIJO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Kid_Value" class="form-label">
                                Valor por Hijo
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Kid_Value"
                                   name="Kid_Value"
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
                        id="actualizar_family_tax">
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

        $('#tablaImpuestoFamiliar').DataTable({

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


    
// ABRIR MODAL AGREGAR FAMILY TAX
$(document).on('click', '.add_family_tax', function(e) {

    e.preventDefault();

    $('#form_family_tax')[0].reset();

    $('#add_family_tax').modal('show');

});


// ABRIR MODAL EDITAR FAMILY TAX
$(document).on('click', '.edit_family_tax', function () {

    let id       = $(this).data('id');
    let kidsNos  = $(this).data('kids');
    let kidValue = $(this).data('value');

    $('#edit_family_tax_ID').val(id);
    $('#edit_kids_nos').val(kidsNos);
    $('#edit_Kid_Value').val(kidValue);

    $('#edit_family_tax').modal('show');

});


// GUARDAR FAMILY TAX
$('#guardar_family_tax').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_family_tax');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    $.ajax({

        url: "{{ route('family_tax.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_family_tax').modal('hide');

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

            let mensaje = 'No fue posible guardar el impuesto familiar.';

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


// ACTUALIZAR FAMILY TAX
$('#actualizar_family_tax').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_edit_family_tax');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let id = $('#edit_family_tax_ID').val();

    $.ajax({

        url: "{{ route('family_tax.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#edit_family_tax').modal('hide');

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

            let mensaje = 'No se pudo actualizar el impuesto familiar.';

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


// ELIMINAR FAMILY TAX
$(document).on('click', '.delete_family_tax', function () {

    let id = $(this).data('id');
    let kids = $(this).data('kids');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará la configuración para ' + kids + ' hijos.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ route('family_tax.destroy', ':id') }}".replace(':id', id),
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
                            : 'No fue posible eliminar el impuesto familiar.'
                    });

                }

            });

        }

    });

});



</script>
@endpush