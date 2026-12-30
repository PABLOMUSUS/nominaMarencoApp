@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Impuesto Salarial</h5>

    <div class="card-body">

        @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_settings" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif   

        <div class="table-responsive">
            <table id="tablaImpuestoSalarial" class="table table-hover table-bordered">
                <thead  class="table-dark">
                    <tr>
                        <th style="text-align:center;">Rango Salarial 1</th>
                        <th style="text-align:center;">Rango Salarial 2</th>
                        <th style="text-align:center;">Impuesto</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($impuestoSalarial as $salarial)
                        <tr>
                            <td style="text-align:center;">{{ $salarial->Salary }}</td>
                            <td style="text-align:center;">{{ $salarial->Salary2 }}</td>
                            <td style="text-align:center;">{{ $salarial->TaxRate }} %</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                             
<!-- EDITAR -->
<button type="button"
        class="btn btn-warning edit_settings"
        data-id="{{ $salarial->ID }}"
        data-salary="{{ $salarial->Salary }}"
        data-salary2="{{ $salarial->Salary2 }}"
        data-taxrate="{{ $salarial->TaxRate }}">
    <i class="bx bx-edit"></i>
</button>

<!-- ELIMINAR -->
<button type="button"
        class="btn btn-danger delete_settings"
        data-id="{{ $salarial->ID }}">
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


<!--------------- AGREGAR CONFIGURACION ---------------------->

<div class="modal fade" id="add_settings" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-cog mr-1"></i>
                        Agregar Impuesto Salarial
                    </h4>

                    <small class="text-white">
                        Configuración de parámetros salariales e impuestos
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_settings">

                    @csrf

                    <div class="row">

                        <!-- SALARY -->
                        <div class="col-md-4 mb-3">
                            <label for="Salary" class="form-label">
                                Salario
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Salary"
                                   name="Salary"
                                   placeholder="Ingrese salario"
                                   required>
                        </div>

                        <!-- SALARY 2 -->
                        <div class="col-md-4 mb-3">
                            <label for="Salary2" class="form-label">
                                Segundo Salario
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Salary2"
                                   name="Salary2"
                                   placeholder="Ingrese segundo salario"
                                   required>
                        </div>

                        <!-- TAX RATE -->
                        <div class="col-md-4 mb-3">
                            <label for="TaxRate" class="form-label">
                                Tasa de Impuesto
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="TaxRate"
                                   name="TaxRate"
                                   placeholder="Ingrese tasa"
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
                        id="guardar_settings">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!--------------- EDITAR CONFIGURACION ---------------------->

<div class="modal fade" id="edit_settings" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Impuesto Salarial
                    </h4>

                    <small class="text-white">
                        Modificar parámetros salariales e impuestos
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_settings">

                    @csrf

                    <input type="hidden"
                           id="edit_settings_ID"
                           name="ID">

                    <div class="row">

                        <!-- SALARY -->
                        <div class="col-md-4 mb-3">
                            <label for="edit_Salary" class="form-label">
                                Salario
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Salary"
                                   name="Salary"
                                   required>
                        </div>

                        <!-- SALARY 2 -->
                        <div class="col-md-4 mb-3">
                            <label for="edit_Salary2" class="form-label">
                                Segundo Salario
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Salary2"
                                   name="Salary2"
                                   required>
                        </div>

                        <!-- TAX RATE -->
                        <div class="col-md-4 mb-3">
                            <label for="edit_TaxRate" class="form-label">
                                Tasa de Impuesto
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_TaxRate"
                                   name="TaxRate"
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
                        id="actualizar_settings">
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

        $('#tablaImpuestoSalarial').DataTable({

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


    
// ABRIR MODAL AGREGAR CONFIGURACION
$(document).on('click', '.add_settings', function(e) {

    e.preventDefault();

    $('#form_settings')[0].reset();

    $('#add_settings').modal('show');

});


// ABRIR MODAL EDITAR CONFIGURACION
$(document).on('click', '.edit_settings', function () {

    let id      = $(this).data('id');
    let salary  = $(this).data('salary');
    let salary2 = $(this).data('salary2');
    let taxRate = $(this).data('taxrate');

    $('#edit_settings_ID').val(id);
    $('#edit_Salary').val(salary);
    $('#edit_Salary2').val(salary2);
    $('#edit_TaxRate').val(taxRate);

    $('#edit_settings').modal('show');

});


// GUARDAR CONFIGURACION
$('#guardar_settings').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_settings');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    $.ajax({

        url: "{{ route('settings.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_settings').modal('hide');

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

            let mensaje = 'No fue posible guardar el Impuesto Salarial.';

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


// ACTUALIZAR CONFIGURACION
$('#actualizar_settings').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_edit_settings');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let id = $('#edit_settings_ID').val();

    $.ajax({

        url: "{{ route('settings.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#edit_settings').modal('hide');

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

            let mensaje = 'No se pudo actualizar el Impuesto Salarial.';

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


// ELIMINAR CONFIGURACION
$(document).on('click', '.delete_settings', function () {

    let id = $(this).data('id');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará este Impuesto Salarial.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ route('settings.destroy', ':id') }}".replace(':id', id),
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
                            : 'No fue posible eliminar el Impuesto Salarial.'
                    });

                }

            });

        }

    });

});



</script>
@endpush