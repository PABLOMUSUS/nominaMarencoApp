@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista Divisas</h5>

    <div class="card-body">

        @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_currency" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif   

        <div class="table-responsive">
            <table id="tablaMonedas" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <!--<th style="text-align:center;">ID</th>-->
                        <th style="text-align:center;">Nombre</th>
                        <th style="text-align:center;">Signo</th>
                        <th style="text-align:center;">Formato</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($monedas as $moneda)
                        <tr>
                            <!--<td style="text-align:center;">{{ $moneda->ID }}</td>-->
                            <td style="text-align:center;">{{ $moneda->Name }}</td>
                            <td style="text-align:center;">{{ $moneda->Curreny }}</td>
                            <td style="text-align:center;">{{ $moneda->Format }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                                 <button type="button"
        class="btn btn-warning edit_currency"
        data-id="{{ $moneda->ID }}"
        data-curreny="{{ $moneda->Curreny }}"
        data-format="{{ $moneda->Format }}"
        data-name="{{ $moneda->Name }}"
        data-status="{{ $moneda->Status }}">
    <i class="bx bx-edit"></i>
</button>

<button type="button"
        class="btn btn-danger delete_currency"
        data-id="{{ $moneda->ID }}"
        data-curreny="{{ $moneda->Curreny }}">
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


<div class="d-flex justify-content-center mt-3">
    {{ $monedas->links() }}
</div>



<!--------------- AGREGAR CURRENCY ---------------------->
<div class="modal fade" id="add_currency" tabindex="-1"
     aria-labelledby="currencyModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="currencyModalLabel">
                        <i class="bx bx-dollar-circle mr-1"></i>
                        Agregar Moneda
                    </h4>
                    <small class="text-white">
                        Configuración de monedas
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_currency">

                    @csrf

                    <div class="row">

                        <!-- MONEDA -->
                        <div class="col-md-6 mb-3">
                            <label for="Curreny" class="form-label">
                                Moneda
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Curreny"
                                   name="Curreny"
                                   placeholder="Ej. USD, GTQ, EUR"
                                   required>
                        </div>

                        <!-- FORMATO -->
                        <div class="col-md-6 mb-3">
                            <label for="Format" class="form-label">
                                Formato
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Format"
                                   name="Format"
                                   placeholder="Ej. $#,##0.00"
                                   required>
                        </div>

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label for="Name" class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Name"
                                   name="Name"
                                   placeholder="Ej. Dólar estadounidense"
                                   required>
                        </div>

                        <!-- ESTADO -->
                        <div class="col-md-6 mb-3">
                            <label for="Status" class="form-label">
                                Estado
                            </label>

                            <select class="form-select"
                                    id="Status"
                                    name="Status"
                                    required>
                                <option value="">Seleccione un estado</option>
                                <option value="1" selected>Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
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
                        id="guardar_currency">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>



<!-------------------------------EDITAR -------------------->

<div class="modal fade" id="edit_currency" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Moneda
                    </h4>
                    <small class="text-white">
                        Modificar información de la moneda
                    </small>
                </div>

               <!-- <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>  -->
            </div>

            <div class="modal-body">

                <form id="form_edit_currency">

                    @csrf

                    <input type="hidden" id="edit_ID" name="ID">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="edit_Curreny" class="form-label">
                                Moneda
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Curreny"
                                   name="Curreny"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_Format" class="form-label">
                                Formato
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Format"
                                   name="Format"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_Name" class="form-label">
                                Nombre
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Name"
                                   name="Name"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_Status" class="form-label">
                                Estado
                            </label>

                            <select class="form-select"
                                    id="edit_Status"
                                    name="Status"
                                    required>
                                <option value="">Seleccione un estado</option>
                                <option value="Active">Activo</option>
                                <option value="Inactive">Inactivo</option>
                            </select>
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
                        id="actualizar_currency">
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

    $('#tablaMonedas').DataTable({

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

// ABRIR MODAL EDITAR CURRENCY
$(document).on('click', '.edit_currency', function () {

    let ID      = $(this).data('id');
    let Curreny = $(this).data('curreny');
    let Format  = $(this).data('format');
    let Name    = $(this).data('name');
    let Status  = $(this).data('status');

    $('#edit_ID').val(ID);
    $('#edit_Curreny').val(Curreny);
    $('#edit_Format').val(Format);
    $('#edit_Name').val(Name);
    $('#edit_Status').val(Status);

    $('#edit_currency').modal('show');

});


// ACTUALIZAR CURRENCY
$('#actualizar_currency').on('click', function (e) {

    e.preventDefault();

    let formData = $('#form_edit_currency').serialize();

    $.ajax({
        url: "{{ url('/currency/update') }}/" + $('#edit_ID').val(),
        type: "POST",
        data: formData,

        success: function (response) {

            if (response.success) {

                $('#edit_currency').one('hidden.bs.modal', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            });

            $('#edit_currency').modal('hide');

            }

        },

        error: function (xhr) {

            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: xhr.responseJSON?.message || 'No se pudo actualizar la moneda.'
            });

        }

    });

});



$(document).on('click', '.delete_currency', function () {

    let id = $(this).data('id');
    let curreny = $(this).data('curreny');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará la moneda: ' + curreny,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/currency/delete') }}/" + id,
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
                            ? 'La moneda no existe o no pertenece a la empresa seleccionada.'
                            : 'No fue posible eliminar la moneda.'
                    });

                }

            });

        }

    });

});

$(document).on('click', '.add_currency', function(e) {

    e.preventDefault();

    $('#form_currency')[0].reset();

    $('#add_currency').modal('show');
   
});


$('#guardar_currency').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_currency');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let formData = form.serialize();

    $.ajax({

        url: "{{ url('/currency/store') }}",
        type: "POST",
        data: formData,

        success: function (response) {

            if (response.success) {

                $('#add_currency').modal('hide');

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
                      'No fue posible guardar la moneda.'
            });

        }

    });

});




</script>
@endpush