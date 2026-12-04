@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Estado Civil</h5>

    <div class="card-body">

        @if(Auth::user()->Account_Type == 'Admin')

            <div class="mb-3 text-end">
                <a class="btn btn-primary add_estado_civil" href="#">
                    <i class="bx bx-plus"></i> Agregar
                </a>
            </div>        
    
        @endif 


        <div class="table-responsive">
            <table id="tablaEstadoCivil" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="text-align:center;">ID</th>
                        <th style="text-align:center;">Estado Civil</th>
                        <th style="text-align:center;">Valor del Estado Civil</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($estadoCivil as $civil)
                        <tr>
                            <td style="text-align:center;">{{ $civil->ID }}</td>
                            <td style="text-align:center;">{{ $civil->Married }}</td>
                            <td style="text-align:center;">{{ $civil->Married_Value }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                                 <button type="button"
                        class="btn btn-sm btn-warning edit_estado_civil"
                        data-id="{{ $civil->ID }}"
                        data-married="{{ $civil->Married }}"
                        data-value="{{ $civil->Married_Value }}">
                    <i class="bx bx-edit"></i> Editar
                </button>

                <button type="button"
                        class="btn btn-sm btn-danger delete_estado_civil"
                        data-id="{{ $civil->ID }}"
                        data-married="{{ $civil->Married }}">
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


<!---------------AGREGAR ESTADO CIVIL---------------------->
<div class="modal fade" id="add_estado_civil" tabindex="-1"
     aria-labelledby="estadoCivilModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="estadoCivilModalLabel">
                        <i class="bx bx-heart mr-1"></i>
                        Agregar Estado Civil
                    </h4>
                    <small class="text-white">
                        Configuración de estados civiles
                    </small>
                </div>

                <!--<button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal" aria-label="Close"></button>-->
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_estado_civil">

                    @csrf

                    <div class="row">

                        <!-- ESTADO CIVIL -->
                        <div class="col-md-6 mb-3">
                            <label for="Married" class="form-label">
                                Estado Civil
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="Married"
                                   name="Married"
                                   placeholder="Ej. Casado"
                                   required>
                        </div>

                        <!-- VALOR ESTADO CIVIL -->
                        <div class="col-md-6 mb-3">
                            <label for="Married_Value" class="form-label">
                                Valor del Estado Civil
                            </label>

                            <input type="text"
                                   step="any"
                                   class="form-control"
                                   id="Married_Value"
                                   name="Married_Value"
                                   placeholder="Ingrese el valor"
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
                        id="guardar_estado_civil">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>



<div class="modal fade" id="edit_estado_civil" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Estado Civil
                    </h4>
                    <small class="text-white">
                        Modificar información del estado civil
                    </small>
                </div>

               <!-- <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>  -->
            </div>

            <div class="modal-body">

                <form id="form_edit_estado_civil">

                    @csrf

                    <input type="hidden" id="edit_ID" name="ID">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="edit_Married" class="form-label">
                                Estado Civil
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_Married"
                                   name="Married"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_Married_Value" class="form-label">
                                Valor del Estado Civil
                            </label>

                            <input type="text"
                                   step="any"
                                   class="form-control"
                                   id="edit_Married_Value"
                                   name="Married_Value"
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
                        id="actualizar_estado_civil">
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

        $('#tablaEstadoCivil').DataTable({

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


$(document).on('click', '.add_estado_civil', function(e) {

    e.preventDefault();

    $('#form_estado_civil')[0].reset();

    $('#add_estado_civil').modal('show');
   
});


$('#guardar_estado_civil').on('click', function () {

    let form = $('#form_estado_civil');

    $.ajax({
        url: "{{ route('estado_civil.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function (response) {

            if (response.success) {

                $('#add_estado_civil').modal('hide');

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
                    text: 'No fue posible guardar el estado civil.'
                });
            }
        }
    });

});


// ABRIR MODAL EDITAR
$(document).on('click', '.edit_estado_civil', function () {

    let id = $(this).data('id');
    let married = $(this).data('married');
    let value = $(this).data('value');

    $('#edit_ID').val(id);
    $('#edit_Married').val(married);
    $('#edit_Married_Value').val(value);

    $('#edit_estado_civil').modal('show');

});


// ACTUALIZAR ESTADO CIVIL
$('#actualizar_estado_civil').on('click', function () {

    let id = $('#edit_ID').val();

    $.ajax({

        url: "{{ url('/estado-civil/update') }}/" + id,
        type: "PUT",
        data: $('#form_edit_estado_civil').serialize(),

        success: function (response) {

            $('#edit_estado_civil').one('hidden.bs.modal', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            });

            $('#edit_estado_civil').modal('hide');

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
                    text: 'No fue posible actualizar el estado civil.'
                });

            }

        }

    });

});



$(document).on('click', '.delete_estado_civil', function () {

    let id = $(this).data('id');
    let married = $(this).data('married');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el estado civil: ' + married,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/estado-civil/delete') }}/" + id,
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
                            ? 'El estado civil no existe o no pertenece a la empresa seleccionada.'
                            : 'No fue posible eliminar el estado civil.'
                    });

                }

            });

        }

    });

});

</script>
@endpush