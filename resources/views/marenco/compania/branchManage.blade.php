@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de sucursales</h5>

    <div class="card-body">

          @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_branch" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif 

        <div class="table-responsive">
            <table id="tablaBranchManage" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">Sucursal</th>
                        <th style="text-align:center;">Dirección de la sucursal</th>
                        <th style="text-align:center;">Télefono 1 de la sucursal</th>
                        <th style="text-align:center;">Télefono 2 de la sucursal</th>
                        <th style="text-align:center;">Email de la sucursal</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($branchManage as $branch)
                        <tr>
                            <td style="text-align:center;">{{ $branch->BranchName }}</td>
                            <td style="text-align:center;">{{ $branch->BranchAddress }}</td>
                            <td style="text-align:center;">{{ $branch->BranchPhone1 }}</td>
                            <td style="text-align:center;">{{ $branch->BranchPhone2 }}</td>
                            <td style="text-align:center;">{{ $branch->BranchEmail }}</td>
                            <td style="text-align:center;">

@if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

<button type="button"
                class="btn btn-warning edit_branch"

                data-id="{{ $branch->ID }}"
                data-name="{{ $branch->BranchName }}"
                data-address="{{ $branch->BranchAddress }}"
                data-phone1="{{ $branch->BranchPhone1 }}"
                data-phone2="{{ $branch->BranchPhone2 }}"
                data-email="{{ $branch->BranchEmail }}"
                data-status="{{ $branch->Status }}">

            <i class="bx bx-edit"></i>
        </button>

<button type="button"
                class="btn btn-danger delete_branch"

                data-id="{{ $branch->ID }}"
                data-name="{{ $branch->BranchName }}">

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

<!-- AGREGAR SUCURSAL -->
<div class="modal fade" id="add_branch_model" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-buildings mr-1"></i>
                        Agregar Sucursal
                    </h4>

                    <small class="text-white">
                        Configuración de sucursales del sistema
                    </small>
                </div>
            </div>

            <div class="modal-body">

                <form id="form_branch">

                    @csrf

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre de Sucursal</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchName"
                                   placeholder="Ingrese nombre"
                                   required>
                        </div>

                        <!-- DIRECCION -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Dirección</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchAddress"
                                   placeholder="Ingrese dirección"
                                   required>
                        </div>

                        <!-- TELEFONO 1 -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono 1</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchPhone1"
                                   placeholder="Ingrese teléfono principal"
                                   required>
                        </div>

                        <!-- TELEFONO 2 -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono 2</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchPhone2"
                                   placeholder="Ingrese teléfono secundario">
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                   class="form-control"
                                   name="BranchEmail"
                                   placeholder="Ingrese correo electrónico"
                                   required>
                        </div>

                        <!-- STATUS -->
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
                        id="guardar_sucursal">
                    <i class="bx bx-save"></i> Guardar
                </button>

            </div>

        </div>
    </div>
</div>

<!-- EDITAR SUCURSAL -->
<div class="modal fade" id="edit_branch_model" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">

                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Sucursal
                    </h4>

                    <small class="text-white">
                        Modificar información de la sucursal
                    </small>
                </div>

            </div>

            <div class="modal-body">

                <form id="form_edit_branch">

                    @csrf

                    <input type="hidden"
                           name="ID"
                           id="edit_branch_id">

                    <div class="row">

                        <!-- NOMBRE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre de Sucursal</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchName"
                                   id="edit_BranchName"
                                   required>
                        </div>

                        <!-- DIRECCION -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Dirección</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchAddress"
                                   id="edit_BranchAddress"
                                   required>
                        </div>

                        <!-- TELEFONO 1 -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono 1</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchPhone1"
                                   id="edit_BranchPhone1"
                                   required>
                        </div>

                        <!-- TELEFONO 2 -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono 2</label>

                            <input type="text"
                                   class="form-control"
                                   name="BranchPhone2"
                                   id="edit_BranchPhone2">
                        </div>

                        <!-- EMAIL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>

                            <input type="email"
                                   class="form-control"
                                   name="BranchEmail"
                                   id="edit_BranchEmail"
                                   required>
                        </div>

                        <!-- STATUS -->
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
                        id="actualizar_sucursal">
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

        $('#tablaBranchManage').DataTable({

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


    /* ABRIR MODAL AGREGAR SUCURSAL */

$(document).on('click', '.add_branch', function(e) {

    e.preventDefault();

    $('#form_branch')[0].reset();

    $('#add_branch_model').modal('show');

});


/* GUARDAR SUCURSAL */

$('#guardar_sucursal').on('click', function() {

    let form = $('#form_branch');

    $.ajax({

        url: "{{ route('branches.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function(response) {

            if (response.success) {

                $('#add_branch_model').modal('hide');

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
                    text: 'No fue posible guardar la sucursal.'
                });

            }

        }

    });

});


/* ABRIR MODAL EDITAR SUCURSAL */

$(document).on('click', '.edit_branch', function() {

    let id = $(this).data('id');
    let name = $(this).data('name');
    let address = $(this).data('address');
    let phone1 = $(this).data('phone1');
    let phone2 = $(this).data('phone2');
    let email = $(this).data('email');
    let status = $(this).data('status');

    $('#edit_branch_id').val(id);
    $('#edit_BranchName').val(name);
    $('#edit_BranchAddress').val(address);
    $('#edit_BranchPhone1').val(phone1);
    $('#edit_BranchPhone2').val(phone2);
    $('#edit_BranchEmail').val(email);
    $('#edit_Status').val(status);

    $('#edit_branch_model').modal('show');

});


/* ACTUALIZAR SUCURSAL */

$('#actualizar_sucursal').on('click', function() {

    let id = $('#edit_branch_id').val();

    $.ajax({

        url: "{{ url('/branches/update') }}/" + id,
        type: "PUT",
        data: $('#form_edit_branch').serialize(),

        success: function(response) {

            $('#edit_branch_model').one('hidden.bs.modal', function() {

                Swal.fire({
                    icon: 'success',
                    title: 'Correcto',
                    text: response.message

                }).then(() => {

                    location.reload();

                });

            });

            $('#edit_branch_model').modal('hide');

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
                    text: 'La sucursal no existe.'

                });

            } else {

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No fue posible actualizar la sucursal.'

                });

            }

        }

    });

});


/* ELIMINAR SUCURSAL */

$(document).on('click', '.delete_branch', function() {

    let id = $(this).data('id');
    let name = $(this).data('name');

    Swal.fire({

        title: '¿Está seguro?',
        text: 'Se eliminará la sucursal: ' + name,
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/branches/delete') }}/" + id,
                type: "DELETE",

                data: {
                    _token: "{{ csrf_token() }}"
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
                            ? 'La sucursal no existe.'
                            : 'No fue posible eliminar la sucursal.'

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