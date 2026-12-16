
@extends('layouts/contentNavbarLayout')

@section('title', 'Employee Completion')

@section('content')

<div class="card">

    <h5 class="card-header">Employee Completion Report</h5>

    <div class="card-body">

        <div class="row">

            <div class="col-md-3">
                <label>Empleado</label>

                <select id="employeeid"
                        class="select2 form-control"
                        required>

                    <option value="" selected disabled>
                        Seleccionar Empleado
                    </option>

                    @foreach($employees as $employee)

                        <option value="{{ $employee->Emp_ID }}">
                            {{ $employee->Firstname }} {{ $employee->Lastname }}
                        </option>

                    @endforeach

                </select>
            </div>

            <div class="col-md-3">
                <label>Fecha de finalización</label>

                <input type="date"
                       id="employee_endingdate"
                       class="form-control"
                       required>
            </div>

            <div class="col-md-3">
                <label>Tipo de despido</label>

                <select id="employee_rights"
                        class="select2 form-control"
                        required>

                    <option value="" selected disabled>
                        Seleccionar tipo
                    </option>

                    <option value="Right">
                        Firing With Right
                    </option>

                    <option value="No">
                        Firing Without Right
                    </option>

                    <option value="Decision">
                        Employee Decision
                    </option>

                </select>
            </div>

            <div class="col-md-3">
                <label>&nbsp;</label>

                <button type="button"
                        id="employee_completion_id"
                        class="btn btn-info btn-block">
                    Generar Reporte
                </button>
            </div>

        </div>

        <hr>

        <div id="employee_completion_fetching_result"></div>

    </div>

</div>

@endsection

@push('datatable-scripts')

<script>

$(document).ready(function () {

    $('#employee_completion_id').on('click', function () {

        let employeeid = $('#employeeid').val();

        let endingDate = $('#employee_endingdate').val();

        let employeeRights = $('#employee_rights').val();

        if (!employeeid || !endingDate || !employeeRights) {

            toastr.info(
                'Por favor selecciona todos los filtros.',
                'Mensaje'
            );

            return;
        }

        $('#employee_completion_fetching_result').html(
            '<div class="text-center p-3">' +
            'Generando reporte de liquidación...' +
            '</div>'
        );

        $.ajax({

            url: "{{ route('employee.completion.search') }}",

            type: "POST",

            data: {

                employeeid: employeeid,

                employee_endingdate: endingDate,

                employee_rights: employeeRights,

                _token: "{{ csrf_token() }}"

            },

            success: function (response) {

                $('#employee_completion_fetching_result').html(response);

            },

            error: function (xhr) {

                let message = 'Error al generar el reporte.';

                if (xhr.responseJSON && xhr.responseJSON.error) {

                    message = xhr.responseJSON.error;

                } else if (xhr.responseJSON && xhr.responseJSON.message) {

                    message = xhr.responseJSON.message;

                }

                $('#employee_completion_fetching_result').html(
                    '<div class="alert alert-danger">' +
                    message +
                    '</div>'
                );

                console.log(xhr.responseText);

            }

        });

    });

});



function printCompletionReport() {

const report = document.getElementById('invoice-template');

if (!report) {
    alert('No se encontró el reporte.');
    return;
}

const printWindow = window.open(
    '',
    '_blank',
    'width=900,height=700'
);

if (!printWindow) {
    alert('Permite las ventanas emergentes para imprimir.');
    return;
}

printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
        <title>Employee Completion Report</title>

        <style>

            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                color: black;
            }

            .row {
                display: flex;
                flex-wrap: wrap;
            }

            .col-md-4 {
                width: 33.333%;
            }

            .col-md-6 {
                width: 50%;
            }

            .col-md-8 {
                width: 66.666%;
            }

            .col-md-12 {
                width: 100%;
            }

            .offset-md-8 {
                margin-left: 66.666%;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th, td {
                border: 1px solid #ddd;
                padding: 6px;
                text-align: left;
            }

            .text-center {
                text-align: center;
            }

            .no-print {
                display: none !important;
            }

            input, select, textarea {
                border: 1px solid #ccc;
                padding: 6px;
            }

            tr {
                break-inside: avoid;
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

        // Respaldo para navegadores que no ejecutan afterprint
        printWindow.addEventListener('focus', function() {
            setTimeout(closePrintWindow, 500);
        });

    };

}


</script>

@endpush
