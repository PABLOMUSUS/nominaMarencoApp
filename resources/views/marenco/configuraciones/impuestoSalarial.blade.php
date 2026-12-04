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
                <thead>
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
                            <td>{{ $salarial->Salary }}</td>
                            <td>{{ $salarial->Salary2 }}</td>
                            <td>{{ $salarial->TaxRate }} %</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                                 <!-- BOTÓN EDITAR -->
<button type="button"
        class="btn btn-sm btn-warning edit_settings"
        data-id="{{ $salarial->ID }}"
        data-salary="{{ $salarial->Salary }}"
        data-salary2="{{ $salarial->Salary2 }}"
        data-taxrate="{{ $salarial->TaxRate }}">
    <i class="bx bx-edit"></i> Editar
</button>

<!-- BOTÓN ELIMINAR -->
<button type="button"
        class="btn btn-sm btn-danger delete_settings"
        data-id="{{ $salarial->ID }}">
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


<!--------------- AGREGAR IMPUESTO SALARIAL ---------------------->

<div class="modal fade" id="add_settings" tabindex="-1"
     aria-labelledby="settingsModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="settingsModalLabel">
                        <i class="bx bx-calculator mr-1"></i>
                        Agregar Impuesto Salarial
                    </h4>
                    <small class="text-white">
                        Configuración del impuesto salarial
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_settings">

                    @csrf

                    <div class="row">

                        <!-- SALARIO -->
                        <div class="col-md-6 mb-3">
                            <label for="Salary" class="form-label">
                                Salario
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="Salary"
                                   name="Salary"
                                   placeholder="Ej. 3500.00"
                                   step="0.01"
                                   min="0"
                                   required>
                        </div>

                        <!-- SEGUNDO SALARIO -->
                        <div class="col-md-6 mb-3">
                            <label for="Salary2" class="form-label">
                                Segundo Salario
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="Salary2"
                                   name="Salary2"
                                   placeholder="Ej. 4500.00"
                                   step="0.01"
                                   min="0"
                                   required>
                        </div>

                        <!-- TASA DE IMPUESTO -->
                        <div class="col-md-6 mb-3">
                            <label for="TaxRate" class="form-label">
                                Tasa de Impuesto (%)
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="TaxRate"
                                   name="TaxRate"
                                   placeholder="Ej. 5.00"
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
                        id="guardar_settings">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!--------------- EDITAR IMPUESTO SALARIAL ---------------------->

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
                        Modificar información del impuesto salarial
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_settings">

                    @csrf

                    <input type="hidden" id="edit_ID" name="ID">

                    <div class="row">

                        <!-- SALARIO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Salary" class="form-label">
                                Salario
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="edit_Salary"
                                   name="Salary"
                                   step="0.01"
                                   min="0"
                                   required>
                        </div>

                        <!-- SEGUNDO SALARIO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Salary2" class="form-label">
                                Segundo Salario
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="edit_Salary2"
                                   name="Salary2"
                                   step="0.01"
                                   min="0"
                                   required>
                        </div>

                        <!-- TASA DE IMPUESTO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_TaxRate" class="form-label">
                                Tasa de Impuesto (%)
                            </label>

                            <input type="number"
                                   class="form-control"
                                   id="edit_TaxRate"
                                   name="TaxRate"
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


// ABRIR MODAL AGREGAR IMPUESTO SALARIAL
$(document).on('click', '.add_settings', function(e) {

e.preventDefault();

$('#form_settings')[0].reset();

$('#add_settings').modal('show');

});


// GUARDAR IMPUESTO SALARIAL
$('#guardar_settings').on('click', function (e) {

e.preventDefault();

let form = $('#form_settings');

if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/settings/store') }}",
    type: "POST",
    data: formData,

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

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message ||
                  'No fue posible guardar el impuesto salarial.'
        });

    }

});

});



// ABRIR MODAL EDITAR IMPUESTO SALARIAL
$(document).on('click', '.edit_settings', function(e) {

e.preventDefault();

let ID = $(this).data('id');
let Salary = $(this).data('salary');
let Salary2 = $(this).data('salary2');
let TaxRate = $(this).data('taxrate');

// CARGAR DATOS
$('#edit_ID').val(ID);
$('#edit_Salary').val(Salary);
$('#edit_Salary2').val(Salary2);
$('#edit_TaxRate').val(TaxRate);

$('#edit_settings').modal('show');

});


// ACTUALIZAR IMPUESTO SALARIAL
$('#actualizar_settings').on('click', function (e) {

e.preventDefault();

let form = $('#form_edit_settings');

if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/settings/update') }}/" + $('#edit_ID').val(),
    type: "POST",
    data: formData,

    success: function (response) {

        if (response.success) {

            $('#edit_settings').one('hidden.bs.modal', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            });

            $('#edit_settings').modal('hide');

        }

    },

    error: function (xhr) {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message ||
                  'No se pudo actualizar el impuesto salarial.'
        });

    }

});

});


// ELIMINAR IMPUESTO SALARIAL
$(document).on('click', '.delete_settings', function () {

    let id = $(this).data('id');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el registro de impuesto salarial.',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/settings/delete') }}/" + id,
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
                            ? 'El impuesto salarial no existe.'
                            : 'No fue posible eliminar el impuesto salarial.'
                    });

                }

            });

        }

    });

});


</script>
@endpush