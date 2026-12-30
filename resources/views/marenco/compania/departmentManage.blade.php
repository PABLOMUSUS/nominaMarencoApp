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
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Nombre de Departamento</th>
                        <th style="text-align:center;">Descripción del departamento</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($departmentManage as $department)
                        <tr>
                            <td style="text-align:center;">{{ $department->DepartmentName }}</td>
                            <td style="text-align:center;">{{ $department->DepartmentDesc }}</td>
                            <td style="text-align:center;">

@if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

<!-- EDITAR -->
        <button type="button"
                class="btn btn-warning edit_department"

                data-id="{{ $department->ID }}"
                data-name="{{ $department->DepartmentName }}"
                data-description="{{ $department->DepartmentDesc }}"
                data-status="{{ $department->Status }}">

            <i class="bx bx-edit"></i>

        </button>


        <!-- ELIMINAR -->
        <button type="button"
                class="btn btn-danger delete_department"

                data-id="{{ $department->ID }}"
                data-name="{{ $department->DepartmentName }}">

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


<!-- AGREGAR DEPARTAMENTO -->
<div class="modal fade" id="add_department_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-building mr-1"></i>
                        Agregar Departamento
                    </h4>

                    <small class="text-white">
                        Configuración de departamentos del sistema
                    </small>
                </div>
            </div>

            <div class="modal-body">

                <form id="form_department">

                    @csrf

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nombre del Departamento
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="DepartmentName"
                                   placeholder="Ingrese nombre del departamento"
                                   required>
                        </div>

                        <!-- ESTADO -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>

                            <select class="form-control"
                                    name="Status"
                                    required>

                                <option value="">Seleccione estado</option>
                                <option value="Active">Active</option>
                                <option value="Banned">Banned</option>

                            </select>
                        </div>

                        <!-- DESCRIPCION -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Descripción</label>

                            <textarea class="form-control"
                                      name="DepartmentDesc"
                                      rows="3"
                                      placeholder="Ingrese descripción del departamento"></textarea>
                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-danger"
                        data-bs-dismiss="modal">

                    <i class="bx bx-x"></i> Cancelar

                </button>

                <button type="button"
                        class="btn btn-success"
                        id="guardar_departamento">

                    <i class="bx bx-save"></i> Guardar

                </button>

            </div>

        </div>
    </div>
</div>


<!-- EDITAR DEPARTAMENTO -->
<div class="modal fade" id="edit_department_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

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

            <div class="modal-body">

                <form id="form_edit_department">

                    @csrf

                    <input type="hidden"
                           name="ID"
                           id="edit_department_id">

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Nombre del Departamento
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="DepartmentName"
                                   id="edit_DepartmentName"
                                   required>
                        </div>

                        <!-- ESTADO -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Estado</label>

                            <select class="form-control"
                                    name="Status"
                                    id="edit_Status"
                                    required>

                                <option value="Active">Active</option>
                                <option value="Banned">Banned</option>

                            </select>
                        </div>

                        <!-- DESCRIPCION -->
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Descripción</label>

                            <textarea class="form-control"
                                      name="DepartmentDesc"
                                      id="edit_DepartmentDesc"
                                      rows="3"
                                      placeholder="Ingrese descripción"></textarea>
                        </div>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-danger"
                        data-bs-dismiss="modal">

                    <i class="bx bx-x"></i> Cancelar

                </button>

                <button type="button"
                        class="btn btn-success"
                        id="actualizar_departamento">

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

    /* ABRIR MODAL AGREGAR DEPARTAMENTO */

$(document).on('click', '.add_department', function(e) {

    e.preventDefault();

    $('#form_department')[0].reset();

    $('#add_department_model').modal('show');

});


/* GUARDAR DEPARTAMENTO */

$('#guardar_departamento').on('click', function() {

    let form = $('#form_department');

    $.ajax({

        url: "{{ route('departments.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function(response) {

            if (response.success) {

                $('#add_department_model').modal('hide');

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

        error: function(xhr) {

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
                    text: 'No fue posible guardar el departamento.'

                });

            }

        }

    });

});


/* ABRIR MODAL EDITAR DEPARTAMENTO */

$(document).on('click', '.edit_department', function() {

    let id = $(this).data('id');
    let name = $(this).data('name');
    let description = $(this).data('description');
    let status = $(this).data('status');

    $('#edit_department_id').val(id);
    $('#edit_DepartmentName').val(name);
    $('#edit_DepartmentDesc').val(description);
    $('#edit_Status').val(status);

    $('#edit_department_model').modal('show');

});


/* ACTUALIZAR DEPARTAMENTO */

$('#actualizar_departamento').on('click', function() {

    let id = $('#edit_department_id').val();

    $.ajax({

        url: "{{ url('/departments/update') }}/" + id,
        type: "PUT",
        data: $('#form_edit_department').serialize(),

        success: function(response) {

            $('#edit_department_model').one('hidden.bs.modal', function() {

                Swal.fire({

                    icon: 'success',
                    title: 'Correcto',
                    text: response.message

                }).then(() => {

                    location.reload();

                });

            });

            $('#edit_department_model').modal('hide');

        },

        error: function(xhr) {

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

            } else if (xhr.status === 404) {

                Swal.fire({

                    icon: 'error',
                    title: 'No encontrado',
                    text: 'El departamento no existe.'

                });

            } else {

                Swal.fire({

                    icon: 'error',
                    title: 'Error',
                    text: 'No fue posible actualizar el departamento.'

                });

            }

        }

    });

});


/* ELIMINAR DEPARTAMENTO */

$(document).on('click', '.delete_department', function() {

    let id = $(this).data('id');
    let name = $(this).data('name');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará el departamento: ' + name,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/departments/delete') }}/" + id,
                type: "DELETE",

                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },

                success: function(response) {

                    Swal.fire({

                        icon: 'success',
                        title: 'Eliminado',
                        text: response.message

                    }).then(() => {

                        location.reload();

                    });

                },

                error: function(xhr) {

                    Swal.fire({

                        icon: 'error',
                        title: 'Error',
                        text: xhr.status === 404
                            ? 'El departamento no existe.'
                            : 'No fue posible eliminar el departamento.'

                    });

                }

            });

        }

    });

});

</script>
@endpush


<style>
.swal2-container {
    z-index: 99999 !important;
}
</style>    