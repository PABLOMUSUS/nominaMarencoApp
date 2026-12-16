
@extends('layouts/contentNavbarLayout')

@section('title', 'Employee Payment Proof')

@section('content')

<div class="card">

    <h5 class="card-header">Employee Payment Proof</h5>

    <div class="card-body">

        <div class="row">

            {{-- EMPLOYEE --}}
            <div class="col-md-3">

                <label>Empleado</label>

                <select id="Employee"
                        class="select2 form-control">

                    <option value="" selected disabled>
                        Seleccionar Empleado
                    </option>

                    @foreach($employees as $employee)

                        <option value="{{ $employee->Emp_ID }}">

                            {{ $employee->Firstname }}
                            {{ $employee->Lastname }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- YEAR --}}
            <div class="col-md-3">

                <label>Año</label>

                <select id="Year"
                        class="form-control"
                        disabled>

                    <option value="">
                        Seleccionar Año
                    </option>

                </select>

            </div>


            {{-- MONTH --}}
            <div class="col-md-3">

                <label>Mes</label>

                <select id="Month"
                        class="form-control"
                        disabled>

                    <option value="">
                        Seleccionar Mes
                    </option>

                </select>

            </div>


            {{-- PERIOD --}}
            <div class="col-md-3">

                <label>Período</label>

                <select id="Period"
                        class="form-control"
                        disabled>

                    <option value="">
                        Seleccionar Período
                    </option>

                </select>

            </div>

        </div>

        <hr>

        <div class="row">

            <div class="col-md-12 text-right">

                <button type="button"
                        id="payment_proof_btn"
                        class="btn btn-info">

                    <i class="bx bx-search"></i>
                    Generar Comprobante

                </button>

            </div>

        </div>

        <hr>

        {{-- REPORTE --}}
        <div id="employee_payment_proof_record"></div>

    </div>

</div>

@endsection

@push('datatable-scripts')

<script>

$(document).ready(function () {

    const months = [
        'Enero',
        'Febrero',
        'Marzo',
        'Abril',
        'Mayo',
        'Junio',
        'Julio',
        'Agosto',
        'Septiembre',
        'Octubre',
        'Noviembre',
        'Diciembre'
    ];


    // Cargar años
    $.ajax({

        url: "{{ route('payment.proof.years') }}",

        type: "GET",

        success: function (response) {

            let options = '<option value="">Seleccionar Año</option>';

            $.each(response, function (index, year) {

                options +=
                    '<option value="' + year + '">' +
                    year +
                    '</option>';

            });

            $('#Year').html(options).prop('disabled', false);

        },

        error: function (xhr) {

            console.log(xhr.responseText);

        }

    });


    // Seleccionar año
    $('#Year').on('change', function () {

        let year = $(this).val();

        $('#Month').html(
            '<option value="">Seleccionar Mes</option>'
        ).prop('disabled', true);

        $('#Period').html(
            '<option value="">Seleccionar Período</option>'
        ).prop('disabled', true);

        $('#employee_payment_proof_record').html('');

        if (!year) return;


        $.ajax({

            url: "{{ route('payment.proof.months') }}",

            type: "POST",

            data: {

                year: year,

                _token: "{{ csrf_token() }}"

            },

            success: function (response) {

                let options =
                    '<option value="">Seleccionar Mes</option>';

                $.each(response, function (index, month) {

                    options +=
                        '<option value="' + month + '">' +
                        months[month - 1] +
                        '</option>';

                });

                $('#Month')
                    .html(options)
                    .prop('disabled', false);

            },

            error: function (xhr) {

                console.log(xhr.responseText);

            }

        });

    });


    // Seleccionar mes
    $('#Month').on('change', function () {

        let year = $('#Year').val();

        let month = $(this).val();

        $('#Period').html(
            '<option value="">Seleccionar Período</option>'
        ).prop('disabled', true);

        $('#employee_payment_proof_record').html('');

        if (!year || !month) return;


        $.ajax({

            url: "{{ route('payment.proof.periods') }}",

            type: "POST",

            data: {

                year: year,

                month: month,

                _token: "{{ csrf_token() }}"

            },

            success: function (response) {

                let options =
                    '<option value="">Seleccionar Período</option>';

                $.each(response, function (index, period) {

                    options +=
                        '<option value="' + period.id + '">' +
                        formatDate(period.start_date) +
                        ' - ' +
                        formatDate(period.end_date) +
                        '</option>';

                });

                $('#Period')
                    .html(options)
                    .prop('disabled', false);

            },

            error: function (xhr) {

                console.log(xhr.responseText);

            }

        });

    });


    // Generar comprobante
    $('#payment_proof_btn').on('click', function () {

        let employeeId = $('#Employee').val();

        let period = $('#Period').val();

        if (!employeeId || !period) {

            toastr.info(
                'Seleccione empleado y período.',
                'Mensaje'
            );

            return;
        }

        $('#employee_payment_proof_record').html(
            '<div class="text-center p-3">' +
            'Generando comprobante de pago...' +
            '</div>'
        );

        $.ajax({

            url: "{{ route('payment.proof.search') }}",

            type: "POST",

            data: {

                employee_id: employeeId,

                period: period,

                _token: "{{ csrf_token() }}"

            },

            success: function (response) {

                $('#employee_payment_proof_record').html(response);

            },

            error: function (xhr) {

                let message = 'Error al generar el comprobante.';

                if (xhr.responseJSON && xhr.responseJSON.error) {

                    message = xhr.responseJSON.error;

                } else if (xhr.responseJSON && xhr.responseJSON.message) {

                    message = xhr.responseJSON.message;

                }

                $('#employee_payment_proof_record').html(

                    '<div class="alert alert-danger">' +
                    message +
                    '</div>'

                );

                console.log(xhr.responseText);

            }

        });

    });

});


// Formato de fechas
function formatDate(date) {

    let parts = date.substring(0, 10).split('-');

    return parts[2] + '/' + parts[1] + '/' + parts[0];

}


// Imprimir comprobante
function printPaymentProof() {

    const report = document.getElementById(
        'payment-proof-invoice-template'
    );

    if (!report) {

        alert('No se encontró el comprobante.');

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

            <title>Employee Payment Proof</title>

            <style>

                @page {
                    size: A4 portrait;
                    margin: 10mm;
                }

                * {
                    box-sizing: border-box;
                }

                body {
                    margin: 0;
                    padding: 0;
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    color: #000;
                    background: white;
                }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                }

                .col-md-6 {
                    width: 50%;
                }

                .col-md-4 {
                    width: 33.333%;
                }

                .col-md-12 {
                    width: 100%;
                }

                .text-center {
                    text-align: center;
                }

                .text-right {
                    text-align: right;
                }

                .text-md-left {
                    text-align: left;
                }

                .text-md-right {
                    text-align: right;
                }

                .text-bold-800 {
                    font-weight: bold;
                }

                .media {
                    display: flex;
                    align-items: center;
                }

                .media-body {
                    flex: 1;
                }

                .px-0 {
                    padding-left: 0;
                    padding-right: 0;
                }

                .list-unstyled {
                    list-style: none;
                }

                ul {
                    padding-left: 0;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th, td {
                    padding: 7px;
                    border-bottom: 1px solid #ddd;
                }

                h2 {
                    font-size: 20px;
                }

                h3 {
                    font-size: 18px;
                }

                h4 {
                    font-size: 15px;
                }

                img {
                    object-fit: contain;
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

    html, body {

        margin: 0 !important;
        padding: 0 !important;

    }

    body * {

        visibility: hidden !important;

    }

    #payment-proof-invoice-template,
    #payment-proof-invoice-template * {

        visibility: visible !important;

    }

    #payment-proof-invoice-template {

        position: absolute !important;

        left: 0 !important;
        top: 0 !important;

        width: 100% !important;

        margin: 0 !important;
        padding: 0 !important;

        background: white !important;
        color: black !important;

    }

    #payment-proof-invoice-template table {

        width: 100% !important;

        border-collapse: collapse !important;

    }

    #payment-proof-invoice-template th,
    #payment-proof-invoice-template td {

        color: black !important;

        font-size: 11px !important;

        padding: 6px !important;

    }

    #payment-proof-invoice-template tr {

        page-break-inside: avoid !important;

    }

    .no-print {

        display: none !important;

    }

}

</style>
