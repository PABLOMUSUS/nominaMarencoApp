@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')



<div class="card">

    <h5 class="card-header">Reporte de Aguinaldo</h5>

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                <label>Empleado</label>

                <select id="EmployeeAguinaldoID"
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

        </div>

        <hr>

        {{-- Aquí aparecerá el reporte --}}

        <div id="aguinaldoContainer"></div>

    </div>

</div>



@endsection

@push('datatable-scripts')


<script>

$(document).ready(function () {

    $('#EmployeeAguinaldoID').on('change', function () {

        let employeeId = $(this).val();

        if (!employeeId) {
            $('#aguinaldoContainer').html('');
            return;
        }

        $('#aguinaldoContainer').html(
            '<div class="text-center p-3">Generando reporte de aguinaldo...</div>'
        );

        $.ajax({

            url: "{{ route('employee.aguinaldo.search') }}",

            type: "POST",

            data: {
                employee_id: employeeId,
                _token: "{{ csrf_token() }}"
            },

            success: function (response) {

                $('#aguinaldoContainer').html(response);

            },

            error: function (xhr) {

                let message = 'Error al generar el reporte de aguinaldo.';

                if (xhr.responseJSON && xhr.responseJSON.error) {
                    message = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                $('#aguinaldoContainer').html(
                    '<div class="alert alert-danger">' +
                    message +
                    '</div>'
                );

                console.log(xhr.responseText);

            }

        });

    });

});


/*function printAguinaldoReport() {

    window.print();

}*/


function printAguinaldoReport() {

    const report = document.getElementById('aguinaldo-invoice-template');

    const printWindow = window.open('', '_blank', 'width=900,height=700');

    if (!printWindow) {
        alert('Permite las ventanas emergentes para imprimir.');
        return;
    }

    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Comprobante de Aguinaldo</title>

            <style>
                @page {
                    size: A4 portrait;
                    margin: 10mm;
                }

                * { box-sizing: border-box; }

                html, body {
                    margin: 0;
                    padding: 0;
                    font-family: Arial, sans-serif;
                    color: black;
                    background: white;
                }

                body { font-size: 12px; }

                .text-center { text-align: center; }
                .text-right { text-align: right; }
                .text-danger { color: #dc3545; }
                .text-success { color: #198754; }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                }

                .col-md-6 { width: 50%; }
                .col-md-12, .col-sm-12 { width: 100%; }

                .px-0 { padding-left: 0; padding-right: 0; }
                .list-unstyled { list-style: none; }

                h3 { font-size: 18px; }
                h5 { font-size: 14px; }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th, td { padding: 6px; }

                .table th, .table td {
                    border-bottom: 1px solid #dee2e6;
                }

                .table-borderless td { border: none; }

                hr {
                    border: 0;
                    border-top: 1px solid #999;
                }

                @media print {
                    tr {
                        break-inside: avoid;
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

        // Respaldo para navegadores que no ejecutan afterprint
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

    /*body * {
        visibility: hidden !important;
        position: static !important;
    }*/

        html, body {
        margin: 0 !important;
        padding: 0 !important;
        height: auto !important;
        overflow: visible !important;
    }

    body * {
        visibility: hidden !important;
        position: static !important;    
    }

    #aguinaldo-invoice-template,
    #aguinaldo-invoice-template * {
        visibility: visible !important;
    }

    #aguinaldo-invoice-template {

        position: absolute  !important;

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

    #aguinaldo-invoice-template table {

        width: 100% !important;

        border-collapse: collapse !important;

    }

    #aguinaldo-invoice-template th,
    #aguinaldo-invoice-template td {

        color: black !important;

        font-size: 11px !important;

        padding: 6px !important;

    }

    #aguinaldo-invoice-template tr {

        page-break-inside: avoid !important;

    }

    .no-print {
        display: none !important;
    }

     #aguinaldo-invoice-template input[type="hidden"] {
        display: none !important;
    }
}



</style>    