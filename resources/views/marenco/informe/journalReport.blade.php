
@extends('layouts/contentNavbarLayout')

@section('title', 'Journal Report')

@section('content')

<div class="card">

    <h5 class="card-header">Journal Report</h5>

    <div class="card-body">

        <div class="row">

            {{-- AÑO --}}
            <div class="col-md-3">

                <label for="Year">Año</label>

                <select id="Year" class="form-control">

                    <option value="">Seleccionar Año</option>

                    @foreach($years as $year)

                        <option value="{{ $year }}">
                            {{ $year }}
                        </option>

                    @endforeach

                </select>

            </div>


            {{-- MES --}}
            <div class="col-md-3">

                <label for="Month">Mes</label>

                <select id="Month" class="form-control" disabled>

                    <option value="">Seleccionar Mes</option>

                </select>

            </div>


            {{-- PERIODO --}}
            <div class="col-md-3">

                <label for="Period">Periodo</label>

                <select id="Period" class="form-control" disabled>

                    <option value="">Seleccionar Periodo</option>

                </select>

            </div>

        </div>

        <hr>

        {{-- REPORTE CONTABLE --}}

        <div id="payroll_journal_report"></div>

    </div>

</div>

@endsection


@push('datatable-scripts')

<script>

$(document).ready(function () {


    /*
    |--------------------------------------------------------------------------
    | Seleccionar año
    |--------------------------------------------------------------------------
    */

    $('#Year').on('change', function () {

        let year = $(this).val();

        // Limpiar selectores dependientes
        $('#Month')
            .html('<option value="">Seleccionar Mes</option>')
            .prop('disabled', true);

        $('#Period')
            .html('<option value="">Seleccionar Periodo</option>')
            .prop('disabled', true);

        $('#payroll_journal_report').html('');


        if (!year) {
            return;
        }


        $('#Month').html(
            '<option value="">Cargando meses...</option>'
        );


        $.ajax({

            url: "{{ route('journal.report.months') }}",

            type: "GET",

            data: {
                year: year
            },

            success: function (response) {

                let options = '<option value="">Seleccionar Mes</option>';

                $.each(response, function (index, month) {

                    options +=
                        '<option value="' + month.id + '">' +
                        month.name +
                        '</option>';

                });

                $('#Month')
                    .html(options)
                    .prop('disabled', false);

            },

            error: function (xhr) {

                $('#Month').html(
                    '<option value="">Error al cargar meses</option>'
                );

                console.log(xhr.responseText);

            }

        });

    });



    /*
    |--------------------------------------------------------------------------
    | Seleccionar mes
    |--------------------------------------------------------------------------
    */

    $('#Month').on('change', function () {

        let year = $('#Year').val();

        let month = $(this).val();


        // Limpiar período y reporte
        $('#Period')
            .html('<option value="">Seleccionar Periodo</option>')
            .prop('disabled', true);

        $('#payroll_journal_report').html('');


        if (!year || !month) {
            return;
        }


        $('#Period').html(
            '<option value="">Cargando períodos...</option>'
        );


        $.ajax({

            url: "{{ route('journal.report.periods') }}",

            type: "GET",

            data: {
                year: year,
                month: month
            },

            
success: function (response) {

    let options =
        '<option value="">Seleccionar Periodo</option>';

    $.each(response, function (index, period) {

        let startFormatted = formatDate(period.start_date);

        let endFormatted = formatDate(period.end_date);

        options +=
            '<option value="' + period.id + '">' +
            startFormatted + ' - ' + endFormatted +
            '</option>';

    });

    $('#Period')
        .html(options)
        .prop('disabled', false);

},


            error: function (xhr) {

                $('#Period').html(
                    '<option value="">Error al cargar períodos</option>'
                );

                console.log(xhr.responseText);

            }

        });

    });



    /*
    |--------------------------------------------------------------------------
    | Seleccionar período y generar reporte
    |--------------------------------------------------------------------------
    */

    $('#Period').on('change', function () {

        let selectedDate = $(this).val();


        if (!selectedDate) {

            $('#payroll_journal_report').html('');

            return;
        }


        $('#payroll_journal_report').html(

            '<div class="text-center p-4">' +
                '<div class="spinner-border text-primary" role="status"></div>' +
                '<p class="mt-2">Generating Payroll Journal Report...</p>' +
            '</div>'

        );


        $.ajax({

            url: "{{ route('journal.report.search') }}",

            type: "POST",

            data: {

                date_range_journal: selectedDate,

                _token: "{{ csrf_token() }}"

            },

            success: function (response) {

                $('#payroll_journal_report').html(response);

            },

            error: function (xhr) {

                let message = 'Error generating Payroll Journal Report.';


                if (xhr.responseJSON && xhr.responseJSON.error) {

                    message = xhr.responseJSON.error;

                } else if (xhr.responseJSON && xhr.responseJSON.message) {

                    message = xhr.responseJSON.message;

                }


                $('#payroll_journal_report').html(

                    '<div class="alert alert-danger">' +
                    message +
                    '</div>'

                );


                console.log(xhr.responseText);

            }

        });

    });

});



/*
|--------------------------------------------------------------------------
| Imprimir reporte
|--------------------------------------------------------------------------
*/

function printJournalReport() {

    const report = document.getElementById('journal-report-print');


    if (!report) {

        alert('No report available for printing.');

        return;
    }


    const printWindow = window.open(
        '',
        '_blank',
        'width=1000,height=750'
    );


    if (!printWindow) {

        alert('Please allow pop-ups to print the report.');

        return;
    }


    printWindow.document.write(`

        <!DOCTYPE html>

        <html>

        <head>

            <title>Payroll Journal Report</title>

            <style>

                @page {
                    size: A4 landscape;
                    margin: 10mm;
                }

                * {
                    box-sizing: border-box;
                }

                body {
                    font-family: Arial, sans-serif;
                    font-size: 12px;
                    color: black;
                    background: white;
                }

                h4 {
                    text-align: center;
                    margin-bottom: 25px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                th, td {
                    border: 1px solid #999;
                    padding: 8px;
                }

                th {
                    background: #eee;
                }

                .text-right {
                    text-align: right;
                }

                .text-center {
                    text-align: center;
                }

                tfoot {
                    font-weight: bold;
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

function formatDate(date) {

    let parts = date.substring(0, 10).split('-');

    return parts[2] + '/' + parts[1] + '/' + parts[0];

}

</script>

@endpush
