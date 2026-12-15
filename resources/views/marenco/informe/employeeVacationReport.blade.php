@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Reporte de Vacaciones</h5>

    <div class="card-body">
        

<div class="row">

    <div class="col-md-4">
        <label>Empleado</label>

        <select id="EmployeeID" class="form-control">
            <option value="">Seleccionar Empleado</option>

            @foreach($employees as $employee)
                <option value="{{ $employee->Emp_ID }}">
                    {{ $employee->Firstname . ' ' . $employee->Lastname }}
                </option>
            @endforeach

        </select>
    </div>

</div>

<hr>

        {{-- Aquí aparecerá el reporte --}}
        <div id="vacationReportContainer"></div>

    </div>
</div>


@endsection

@push('datatable-scripts')


<script>

$(document).ready(function () {

    $('#EmployeeID').on('change', function () {

        let employeeId = $(this).val();

        if (employeeId == '') {
            $('#vacationReportContainer').html('');
            return;
        }

        $('#vacationReportContainer').html(
            '<div class="text-center p-3">Cargando reporte...</div>'
        );

        $.ajax({

            url: "{{ route('vacation.report.search') }}",

            type: "POST",

            data: {
                employee_id: employeeId,
                _token: "{{ csrf_token() }}"
            },

            success: function (response) {

                $('#vacationReportContainer').html(response);

            },

            error: function (xhr) {

                $('#vacationReportContainer').html(
                    '<div class="alert alert-danger">' +
                    'Error al generar el reporte.' +
                    '</div>'
                );

                console.log(xhr.responseText);

            }

        });

    });

});

/*function printVacationReport() {

    window.print();

}*/


function printVacationReport() {

    const report = document.getElementById('invoice-template');

    if (!report) {
        alert('No se encontró el reporte de vacaciones.');
        return;
    }

    const printWindow = window.open('', '_blank', 'width=900,height=700');

    if (!printWindow) {
        alert('Permite las ventanas emergentes para imprimir.');
        return;
    }

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>

            <title>Acción de Personal - Vacaciones</title>

            <style>

                @page {
                    size: A4 portrait;
                    margin: 10mm;
                }

                * {
                    box-sizing: border-box;
                }

                html, body {
                    margin: 0;
                    padding: 0;
                    width: 100%;
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    color: black;
                    background: white;
                }

                .text-center {
                    text-align: center;
                }

                .text-right {
                    text-align: right;
                }

                .text-left {
                    text-align: left;
                }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                    width: 100%;
                }

                .col-md-6 {
                    width: 50%;
                }

                .col-md-7 {
                    width: 58.333333%;
                }

                .col-md-5 {
                    width: 41.666667%;
                }

                .col-md-12,
                .col-sm-12 {
                    width: 100%;
                }

                .px-0 {
                    padding-left: 0;
                    padding-right: 0;
                }

                .pt-2 {
                    padding-top: 8px;
                }

                .list-unstyled {
                    list-style: none;
                }

                ul {
                    margin-top: 0;
                    margin-bottom: 16px;
                }

                hr {
                    border: 0;
                    border-top: 1px solid #999;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th, td {
                    padding: 6px;
                    vertical-align: top;
                }

                .table th,
                .table td {
                    border-bottom: 1px solid #dee2e6;
                }

                .table-borderless th,
                .table-borderless td {
                    border: none;
                }

                .table-sm th,
                .table-sm td {
                    padding: 4px;
                }

                .table-responsive {
                    width: 100%;
                    overflow: visible;
                }

                @media print {

                    body {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }

                    tr {
                        break-inside: avoid;
                        page-break-inside: avoid;
                    }

                }

            </style>

        </head>

        <body>

            ${report.innerHTML}

        </body>
        </html>
    `);

    printWindow.document.close();

    let closed = false;

    function closePrintWindow() {

        if (!closed) {
            closed = true;
            printWindow.close();
        }

    }

    printWindow.addEventListener('afterprint', closePrintWindow);

    printWindow.onload = function() {

        printWindow.focus();

        printWindow.print();

        printWindow.addEventListener('focus', function() {

            setTimeout(closePrintWindow, 500);

        });

    };

}

</script>


@endpush


<style>


@media print {

    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    /* Ocultar toda la página visualmente */
    body * {
        visibility: hidden !important;
        position: static !important; 
    }

    /* Mostrar únicamente el reporte */
    #invoice-template,
    #invoice-template * {
        visibility: visible !important;
    }

    /* Posicionar el reporte */
    #invoice-template {
        position: absolute !important;
        left: 0 !important;
        top: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: white !important;
        color: black !important;
        box-shadow: none !important;
    }

    /* Tablas */
    #invoice-template table {
        width: 100% !important;
        border-collapse: collapse !important;
    }

    #invoice-template th,
    #invoice-template td {
        color: black !important;
        font-size: 11px !important;
        padding: 6px !important;
    }

    #invoice-template tr {
        page-break-inside: avoid !important;
    }

    /* Ocultar botones */
    button,
    .no-print {
        display: none !important;
    }

    /* Eliminar estilos de Bootstrap */
    #invoice-template .card {
        border: none !important;
        box-shadow: none !important;
    }

}



</style>    