@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de departamentos</h5>

    <div class="card-body">

    @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_department" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif     

        <div class="table-responsive">
            <table id="tablaDepartmentManage" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th style="text-align:center;">Nombre de Departamento</th>
                        <th style="text-align:center;">Descripción del departamento</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($departmentManage as $department)
                        <tr>
                            <td>{{ $department->DepartmentName }}</td>
                            <td>{{ $department->DepartmentDesc }}</td>
                            <td style="text-align:center;">

                             @if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

                                <!-- BOTÓN EDITAR -->
<button type="button"
        class="btn btn-sm btn-warning edit_department"
        data-id="{{ $department->ID }}"
        data-department-name="{{ $department->DepartmentName }}"
        data-department-desc="{{ $department->DepartmentDesc }}"
        data-status="{{ $department->Status }}">
    <i class="bx bx-edit"></i> Editar
</button>

<!-- BOTÓN ELIMINAR -->
<button type="button"
        class="btn btn-sm btn-danger delete_department"
        data-id="{{ $department->ID }}"
        data-department-name="{{ $department->DepartmentName }}">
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


<!--------------- AGREGAR DEPARTAMENTO ---------------------->

<div class="modal fade" id="add_department" tabindex="-1"
     aria-labelledby="departmentModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="departmentModalLabel">
                        <i class="bx bx-building mr-1"></i>
                        Agregar Departamento
                    </h4>
                    <small class="text-white">
                        Configuración de departamentos
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_department">

                    @csrf

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label for="DepartmentName" class="form-label">
                                Nombre del Departamento
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="DepartmentName"
                                   name="DepartmentName"
                                   placeholder="Ej. Recursos Humanos"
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

                        <!-- DESCRIPCIÓN -->
                        <div class="col-md-12 mb-3">
                            <label for="DepartmentDesc" class="form-label">
                                Descripción del Departamento
                            </label>

                            <textarea class="form-control"
                                      id="DepartmentDesc"
                                      name="DepartmentDesc"
                                      rows="3"
                                      placeholder="Ingrese una descripción del departamento"></textarea>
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
                        id="guardar_department">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>

<!--------------- EDITAR DEPARTAMENTO ---------------------->

<div class="modal fade" id="edit_department" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-warning">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Departamento
                    </h4>
                    <small class="text-white">
                        Modificar información del departamento
                    </small>
                </div>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <form id="form_edit_department">

                    @csrf

                    <input type="hidden" id="edit_ID_department" name="ID">

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_DepartmentName" class="form-label">
                                Nombre del Departamento
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="edit_DepartmentName"
                                   name="DepartmentName"
                                   required>
                        </div>

                        <!-- ESTADO -->
                        <div class="col-md-6 mb-3">
                            <label for="edit_Status" class="form-label">
                                Estado
                            </label>

                            <select class="form-select"
                                    id="edit_Status"
                                    name="Status"
                                    required>
                                <option value="">Seleccione un estado</option>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>

                        <!-- DESCRIPCIÓN -->
                        <div class="col-md-12 mb-3">
                            <label for="edit_DepartmentDesc" class="form-label">
                                Descripción del Departamento
                            </label>

                            <textarea class="form-control"
                                      id="edit_DepartmentDesc"
                                      name="DepartmentDesc"
                                      rows="3"
                                      placeholder="Ingrese una descripción del departamento"></textarea>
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
                        id="actualizar_department">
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

        $('#tablaDepartmentManage').DataTable({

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


    // ABRIR MODAL AGREGAR DEPARTAMENTO
$(document).on('click', '.add_department', function(e) {

e.preventDefault();

$('#form_department')[0].reset();

$('#Status').val('1');

$('#add_department').modal('show');

});


// GUARDAR DEPARTAMENTO
$('#guardar_department').on('click', function (e) {

e.preventDefault();

let form = $('#form_department');

if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/department/store') }}",
    type: "POST",
    data: formData,

    success: function (response) {

        if (response.success) {

            $('#add_department').modal('hide');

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
                  'No fue posible guardar el departamento.'
        });

    }

});

});

// ABRIR MODAL EDITAR DEPARTAMENTO
$(document).on('click', '.edit_department', function(e) {

e.preventDefault();

let ID = $(this).data('id');
let DepartmentName = $(this).attr('data-department-name');
let DepartmentDesc = $(this).attr('data-department-desc');
let Status = $(this).attr('data-status');

// CARGAR DATOS
$('#edit_ID_department').val(ID);
$('#edit_DepartmentName').val(DepartmentName);
$('#edit_DepartmentDesc').val(DepartmentDesc);
$('#edit_Status').val(String(Status));

$('#edit_department').modal('show');

});


// ACTUALIZAR DEPARTAMENTO
$('#actualizar_department').on('click', function (e) {

e.preventDefault();

let form = $('#form_edit_department');

if (!form[0].checkValidity()) {
    form[0].reportValidity();
    return;
}

let formData = form.serialize();

$.ajax({

    url: "{{ url('/department/update') }}/" + $('#edit_ID_department').val(),
    type: "POST",
    data: formData,

    success: function (response) {

        if (response.success) {

            $('#edit_department').one('hidden.bs.modal', function () {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message
                }).then(() => {
                    location.reload();
                });

            });

            $('#edit_department').modal('hide');

        }

    },

    error: function (xhr) {

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: xhr.responseJSON?.message ||
                  'No se pudo actualizar el departamento.'
        });

    }

});

});

// ELIMINAR DEPARTAMENTO
$(document).on('click', '.delete_department', function () {

let id = $(this).data('id');
let departmentName = $(this).attr('data-department-name');

Swal.fire({

    title: '¿Está seguro?',
    text: 'Se eliminará el departamento: ' + departmentName,
    icon: 'warning',

    showCancelButton: true,

    confirmButtonColor: '#d33',
    cancelButtonColor: '#6c757d',

    confirmButtonText: 'Sí, eliminar',
    cancelButtonText: 'Cancelar'

}).then((result) => {

    if (result.isConfirmed) {

        $.ajax({

            url: "{{ url('/department/delete') }}/" + id,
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
                        ? 'El departamento no existe o no pertenece a la empresa seleccionada.'
                        : 'No fue posible eliminar el departamento.'
                });

            }

        });

    }

});

});


</script>
@endpush