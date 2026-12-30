@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Journal List</h5>

    <div class="card-body">

         @if(Auth::user()->Account_Type == 'Admin')

<div class="mb-3 text-end">
    <a class="btn btn-primary add_journal" href="#">
        <i class="bx bx-plus"></i> Agregar
    </a>
</div>        

@endif 

        <div class="table-responsive">
            <table id="tablaJournalManage" class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th style="text-align:center;">S/N</th>
                        <th style="text-align:center;">Accounting Name</th>
                        <th style="text-align:center;">Accounting Code</th>
                        <th style="text-align:center;">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($journalManage as $journal)
                        <tr>
                            <td style="text-align:center;">{{ $journal->ID }}</td>
                            <td style="text-align:center;">{{ $journal->Account_Description }}</td>
                            <td style="text-align:center;">{{ $journal->Accounting_Code }}</td>
                            <td style="text-align:center;">

@if(Auth::user()->Account_Type == 'Admin' || Auth::user()->Account_Type == 'Operator')

<!-- EDITAR -->
        <button type="button"
                class="btn btn-warning edit_journal"

                data-id="{{ $journal->ID }}"
                data-code="{{ $journal->Accounting_Code }}"
                data-description="{{ $journal->Account_Description }}">

            <i class="bx bx-edit"></i>

        </button>


        <!-- ELIMINAR -->
        <button type="button"
                class="btn btn-danger delete_journal"

                data-id="{{ $journal->ID }}"
                data-code="{{ $journal->Accounting_Code }}">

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


<!-- AGREGAR CUENTA CONTABLE -->
<div class="modal fade" id="add_journal_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-primary">

                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-book mr-1"></i>
                        Agregar Cuenta Contable
                    </h4>

                    <small class="text-white">
                        Configuración del catálogo de cuentas contables
                    </small>
                </div>

            </div>

            <div class="modal-body">

                <form id="form_journal">

                    @csrf

                    <div class="row">

                        <!-- CODIGO CONTABLE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Código Contable
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Accounting_Code"
                                   id="Accounting_Code"
                                   placeholder="Ingrese código contable"
                                   required>

                        </div>


                        <!-- DESCRIPCION -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Descripción de Cuenta
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Account_Description"
                                   id="Account_Description"
                                   placeholder="Ingrese descripción de cuenta"
                                   required>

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
                        id="guardar_journal">

                    <i class="bx bx-save"></i> Guardar

                </button>

            </div>

        </div>
    </div>
</div>

<!-- EDITAR CUENTA CONTABLE -->
<div class="modal fade" id="edit_journal_model" tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-warning">

                <div>
                    <h4 class="modal-title text-white">
                        <i class="bx bx-edit"></i>
                        Editar Cuenta Contable
                    </h4>

                    <small class="text-white">
                        Modificar información de la cuenta contable
                    </small>
                </div>

            </div>

            <div class="modal-body">

                <form id="form_edit_journal">

                    @csrf

                    <input type="hidden"
                           name="ID"
                           id="edit_journal_id">

                    <div class="row">

                        <!-- CODIGO CONTABLE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Código Contable
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Accounting_Code"
                                   id="edit_Accounting_Code"
                                   required>

                        </div>


                        <!-- DESCRIPCION -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">
                                Descripción de Cuenta
                            </label>

                            <input type="text"
                                   class="form-control"
                                   name="Account_Description"
                                   id="edit_Account_Description"
                                   required>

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
                        id="actualizar_journal">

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

        $('#tablaJournalManage').DataTable({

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

    /* ABRIR MODAL AGREGAR CUENTA CONTABLE */

$(document).on('click', '.add_journal', function(e) {

    e.preventDefault();

    $('#form_journal')[0].reset();

    $('#add_journal_model').modal('show');

});


/* GUARDAR CUENTA CONTABLE */

$('#guardar_journal').on('click', function() {

    let form = $('#form_journal');

    $.ajax({

        url: "{{ route('journal_reports.store') }}",
        type: "POST",
        data: form.serialize(),

        success: function(response) {

            if (response.success) {

                $('#add_journal_model').modal('hide');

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
                    text: 'No fue posible guardar la cuenta contable.'

                });

            }

        }

    });

});


/* ABRIR MODAL EDITAR CUENTA CONTABLE */

$(document).on('click', '.edit_journal', function() {

    let id = $(this).data('id');
    let code = $(this).data('code');
    let description = $(this).data('description');

    $('#edit_journal_id').val(id);
    $('#edit_Accounting_Code').val(code);
    $('#edit_Account_Description').val(description);

    $('#edit_journal_model').modal('show');

});


/* ACTUALIZAR CUENTA CONTABLE */

$('#actualizar_journal').on('click', function() {

    let id = $('#edit_journal_id').val();

    $.ajax({

        url: "{{ url('/journal-reports/update') }}/" + id,
        type: "PUT",
        data: $('#form_edit_journal').serialize(),

        success: function(response) {

            $('#edit_journal_model').one('hidden.bs.modal', function() {

                Swal.fire({

                    icon: 'success',
                    title: 'Correcto',
                    text: response.message

                }).then(() => {

                    location.reload();

                });

            });

            $('#edit_journal_model').modal('hide');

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
                    text: 'La cuenta contable no existe.'

                });

            } else {

                Swal.fire({

                    icon: 'error',
                    title: 'Error',
                    text: 'No fue posible actualizar la cuenta contable.'

                });

            }

        }

    });

});


/* ELIMINAR CUENTA CONTABLE */

$(document).on('click', '.delete_journal', function() {

    let id = $(this).data('id');
    let code = $(this).data('code');

    Swal.fire({

        title: '¿Está seguro?',

        text: 'Se eliminará la cuenta contable: ' + code,

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({

                url: "{{ url('/journal-reports/delete') }}/" + id,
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
                            ? 'La cuenta contable no existe.'
                            : 'No fue posible eliminar la cuenta contable.'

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