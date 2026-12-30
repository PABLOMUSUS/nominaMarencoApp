@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de días de Vacaciones</h5>

    <div class="card-body">

         @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_vacation" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif   

        <div class="table-responsive">
            <table id="tablaVacaciones" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Código de Vacaciones</th>
                        <th style="text-align:center;">Número de Días</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($vacaciones as $vacacion)
                        <tr>
                            <td style="text-align:center;">{{ $vacacion->Vacation_Code }}</td>
                            <td style="text-align:center;">{{ $vacacion->Vacation_Day }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                             
<!-- EDITAR -->
<button type="button"
        class="btn btn-warning edit_vacation"
        data-id="{{ $vacacion->ID }}"
        data-code="{{ $vacacion->Vacation_Code }}"
        data-day="{{ $vacacion->Vacation_Day }}">
    <i class="bx bx-edit"></i>
</button>

<!-- ELIMINAR -->
<button type="button"
        class="btn btn-danger delete_vacation"
        data-id="{{ $vacacion->ID }}"
        data-code="{{ $vacacion->Vacation_Code }}">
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



<!--------------- AGREGAR VACACIONES ---------------------->
<div class="modal fade" id="add_vacation" tabindex="-1"
     aria-labelledby="vacationModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="vacationModalLabel">
                        <i class="bx bx-calendar mr-1"></i>
                        Agregar Vacaciones
                    </h4>
                    <small class="text-white">
                        Configuración de días de vacaciones
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_vacation">

                    @csrf

                    <div class="row">

                        <!-- CODIGO -->
                        <div class="col-md-6 mb-3">
                            <label for="Vacation_Code" class="form-label">
                                Código de Vacaciones
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Vacation_Code"
                                   name="Vacation_Code"
                                   placeholder="Ej. VAC001"
                                   required>
                        </div>

                        <!-- DIAS -->
                        <div class="col-md-6 mb-3">
                            <label for="Vacation_Day" class="form-label">
                                Días de Vacaciones
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="Vacation_Day"
                                   name="Vacation_Day"
                                   placeholder="Ingrese los días"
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
                        id="guardar_vacation">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>


<!--------------- EDITAR VACACIONES ---------------------->
<div class="modal fade" id="edit_vacation" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Vacaciones
                    </h4>
                    <small class="text-white">
                        Modificar información de vacaciones
                    </small>
                </div>

                <!--<button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>-->
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_vacation">

                    @csrf

                    <input type="hidden" id="edit_vacation_ID" name="ID">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="edit_Vacation_Code" class="form-label">
                                Código de Vacaciones
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Vacation_Code"
                                   name="Vacation_Code"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_Vacation_Day" class="form-label">
                                Días de Vacaciones
                            </label>

                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="edit_Vacation_Day"
                                   name="Vacation_Day"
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
                        id="actualizar_vacation">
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

        $('#tablaVacaciones').DataTable({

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

   
    
// ABRIR MODAL EDITAR VACACIONES
$(document).on('click', '.edit_vacation', function () {

    let id   = $(this).data('id');
    let code = $(this).data('code');
    let day  = $(this).data('day');

    $('#edit_vacation_ID').val(id);
    $('#edit_Vacation_Code').val(code);
    $('#edit_Vacation_Day').val(day);

    $('#edit_vacation').modal('show');

});


$(document).on('click', '.add_vacation', function(e) {

    e.preventDefault();

    $('#form_vacation')[0].reset();

    $('#add_vacation').modal('show');
   
});


// GUARDAR VACACIONES
$('#guardar_vacation').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_vacation');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    $.ajax({

        url: "{{ route('vacation.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_vacation').modal('hide');

                form[0].reset();           

                 Swal.fire({
                    icon: 'success',
                    title: '!Guardado',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            }

        },

        error: function (xhr) {

            let mensaje = 'No fue posible guardar las vacaciones.';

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



// ACTUALIZAR VACACIONES
$('#actualizar_vacation').on('click', function (e) {

    e.preventDefault();

    let form = $('#form_edit_vacation');

    if (!form[0].checkValidity()) {
        form[0].reportValidity();
        return;
    }

    let id = $('#edit_vacation_ID').val();

    $.ajax({

        url: "{{ route('vacation.update', ':id') }}".replace(':id', id),
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#edit_vacation').modal('hide');

                Swal.fire({
                    icon: 'success',
                    title: '!Actualizado',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            }

        },

        error: function (xhr) {

            let mensaje = 'No se pudieron actualizar las vacaciones.';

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



// ELIMINAR VACACIONES
$(document).on('click', '.delete_vacation', function () {

    let id = $(this).data('id');
    let code = $(this).data('code');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el registro de vacaciones: ' + code,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ route('vacation.destroy', ':id') }}".replace(':id', id),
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
                            : 'No fue posible eliminar el registro de vacaciones.'
                    });

                }

            });

        }

    });

});



</script>
@endpush