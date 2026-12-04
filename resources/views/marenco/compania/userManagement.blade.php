@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">User List</h5>

    <div class="card-body">
        <div class="table-responsive">
            <table id="tablaUserManagement" class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email de la Sucursal</th>
                        <th>User Type</th>
                        <th>Estatus</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($userManagement as $userList)
                        <tr>
                            <td>{{ $userList->Username }}</td>
                            <td>{{ $userList->Email }}</td>
                            <td>{{ $userList->Account_Type }}</td>
                            <td>{{ $userList->Status }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No hay registros disponibles.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection

@push('datatable-scripts')
<script>
    $(document).ready(function () {

        $('#tablaUserManagement').DataTable({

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
</script>
@endpush