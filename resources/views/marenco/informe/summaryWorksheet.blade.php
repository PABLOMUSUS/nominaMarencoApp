@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')

<div class="card">

    <div class="card-header">

        <h5 class="mb-0">Resumen de Nómina por Empleado</h5>

    </div>

    <div class="card-body">

        {{-- FILTROS --}}

        <div class="row">

            {{-- Empleado --}}
            <div class="col-md-4">

                <div class="form-group">

                    <label>Empleado</label>

                    <select id="employee_payroll_summary_id"
                            class="select2 form-control">

                        <option value="">
                            Todos los empleados
                        </option>

                        @foreach($employees as $employee)

                            <option value="{{ $employee->Emp_ID }}">

                                {{ $employee->Firstname }}
                                {{ $employee->Lastname }}
                                ({{ $employee->Emp_ID }})

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- Año --}}
            <div class="col-md-2">

                <div class="form-group">

                    <label>Año</label>

                    <select id="summary_year"
                            class="select2 form-control">

                        <option value="">
                            Seleccionar año
                        </option>

                        @foreach($years as $year)

                            <option value="{{ $year }}"
                                {{ $defaultYear == $year ? 'selected' : '' }}>

                                {{ $year }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            {{-- Mes --}}
            <div class="col-md-3">

                <div class="form-group">

                    <label>Mes</label>

                    <select id="summary_month"
                            class="select2 form-control"
                            disabled>

                        <option value="">
                            Seleccionar mes
                        </option>

                    </select>

                </div>

            </div>


            {{-- Buscar --}}
            <div class="col-md-3">

                <div class="form-group">

                    <label>&nbsp;</label>

                    <button type="button"
                            id="payroll_summary_search_apply_btn"
                            class="btn btn-info btn-block">

                        <i class="fa fa-search"></i>
                        Consultar resumen

                    </button>

                </div>

            </div>

        </div>


        <hr>


        {{-- TABLA --}}

        <div class="table-responsive">

            <table id="load_each_employee_payroll_summary_table"
                   class="table table-striped table-bordered table-hover nowrap"
                   style="width:100%">

                <thead>

                    <tr>

                        <th>Empleado</th>

                        <th>Nombre</th>

                        <th>Departamento</th>

                        <th>Salario básico</th>

                        <th>Hora extra 1</th>

                        <th>Hora extra 2</th>

                        <th>Ordinario</th>

                        <th>Bonificación</th>

                        <th>Comisión</th>

                        <th>Asignaciones</th>

                        <th>Otros ingresos</th>

                        <th>Salario bruto</th>

                        <th>Seguridad social</th>

                        <th>Asociación</th>

                        <th>Impuesto</th>

                        <th>Préstamo</th>

                        <th>Evaluación</th>

                        <th>Otras deducciones</th>

                        <th>Total deducciones</th>

                        <th>Salario neto</th>

                        <th>Fecha</th>

                        <th>Estado</th>

                    </tr>

                </thead>

                <tbody></tbody>

                <tfoot>

                    <tr>

                        @for($i = 0; $i < 22; $i++)

                            <th></th>

                        @endfor

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>


<div class="modal fade" id="view_emp_details" tabindex="-1"
     aria-labelledby="employeeModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-primary">
                <div>
                    <h4 class="modal-title text-white" id="employeeModalLabel">
                        <i class="bx bx-user-circle mr-1"></i>
                        Employee Information
                    </h4>
                    <small class="text-white">
                        Employee ID: <strong id="emp_id"></strong>
                    </small>
                </div>

                
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <!-- EMPLOYEE PROFILE -->
                <div class="card border mb-2">
                    <div class="card-body">
                        <div class="row align-items-center">

                            <div class="col-md-3 text-center">
                                <div id="image" class="mb-1"></div>
                            </div>

                            <div class="col-md-9">
                                <h3 class="mb-1">
                                    <span id="firstname"></span>
                                    <span id="lastname"></span>
                                </h3>

                                <p class="text-muted mb-1">
                                    <i class="bx bx-briefcase"></i>
                                    <span id="position"></span>
                                </p>

                                <p class="mb-0">
                                    <i class="bx bx-envelope"></i>
                                    <span id="email_view"></span>
                                </p>

                                <div class="mt-2">
                                    <span class="badge badge-success" id="status"></span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PERSONAL INFORMATION -->
                <div class="card border mb-2">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-user text-primary"></i>
                            Personal Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Gender</small>
                                <h6 id="gender"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Country</small>
                                <h6 id="country"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">City / State</small>
                                <h6 id="state"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Address</small>
                                <h6 id="address_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Civil Status</small>
                                <h6 id="marital_status"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Number of Kids</small>
                                <h6 id="kids"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Account Number</small>
                                <h6 id="account_number"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Vacation Days</small>
                                <h6 id="vacation_days"></h6>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- EMPLOYMENT INFORMATION -->
                <div class="card border mb-2">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-building text-primary"></i>
                            Employment Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Branch</small>
                                <h6 id="branch_name_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Department</small>
                                <h6 id="department_name_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Position</small>
                                <h6 id="position"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Contract Date</small>
                                <h6 id="start_date"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Contract End Date</small>
                                <h6 id="end_date"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Register Date</small>
                                <h6 id="created_date"></h6>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- PAYMENT INFORMATION -->
                <div class="card border mb-2">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bx bx-wallet text-primary"></i>
                            Payment Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Payment Type</small>
                                <h6 id="payment_type"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Salary</small>
                                <h6 id="salary_id_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Currency</small>
                                <h6 id="currencies_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Social Security Rate</small>
                                <h6 id="social_security"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Association Rate</small>
                                <h6 id="association_view"></h6>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted">Tax Rate</small>
                                <h6 id="tax"></h6>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <!-- FOOTER -->
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary"
        data-bs-dismiss="modal">
    <i class="bx bx-x"></i> Close
</button>
            </div>

        </div>
    </div>
</div>


@endsection

@push('datatable-scripts')

<script>


$(document).ready(function () {

  /*
$('.select2').select2({
    width: '100%'
});*/

const defaultYear = @json($defaultYear);

const defaultMonth = @json($defaultMonth);

const monthsUrl = "{{ route('payroll.summary.months') }}";

const dataUrl = "{{ route('payroll.summary.data') }}";

let summaryTable = null;


/*
|--------------------------------------------------------------------------
| LIMPIAR SELECTOR
|--------------------------------------------------------------------------
*/

function resetMonth() {

    $('#summary_month').empty();

    $('#summary_month').append(
        new Option('Seleccionar mes', '')
    );

    $('#summary_month').prop('disabled', true);

    $('#summary_month').trigger('change.select2');

}


/*
|--------------------------------------------------------------------------
| CARGAR MESES DISPONIBLES
|--------------------------------------------------------------------------
*/

function loadSummaryMonths(year, selectedMonth = null) {

    resetMonth();

    if (!year) {
        return $.Deferred().resolve().promise();
    }

    $('#summary_month').append(
        new Option('Cargando meses...', '')
    );

    return $.ajax({

        url: monthsUrl,

        type: 'GET',

        dataType: 'json',

        data: {
            year: year
        },

        success: function (response) {

            resetMonth();

            $.each(response, function (index, item) {

                let monthName =
                    item.name.charAt(0).toUpperCase() +
                    item.name.slice(1);

                let option = new Option(
                    monthName,
                    item.value
                );

                if (selectedMonth == item.value) {

                    option.selected = true;

                }

                $('#summary_month').append(option);

            });

            $('#summary_month').prop('disabled', false);

            $('#summary_month').trigger('change.select2');

        },

        error: function (xhr) {

            console.error(
                'Error cargando meses:',
                xhr.responseText
            );

            resetMonth();

            toastr.error(
                'No fue posible cargar los meses.'
            );

        }

    });

}


/*
|--------------------------------------------------------------------------
| DATATABLES
|--------------------------------------------------------------------------
*/

function initializeSummaryTable() {

    if ($.fn.DataTable.isDataTable(
        '#load_each_employee_payroll_summary_table'
    )) {

        $('#load_each_employee_payroll_summary_table')
            .DataTable()
            .destroy();

    }

    summaryTable = $(
        '#load_each_employee_payroll_summary_table'
    ).DataTable({

        processing: true,

        serverSide: true,

        searching: false,

        scrollX: true,

        autoWidth: false,

        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ],

        order: [],

        dom: 'Bfrtip',

        buttons: [

            'excelHtml5',

            'csvHtml5',

            'copy',

            'print',

            {
                extend: 'pdfHtml5',
                download: 'open',
                orientation: 'landscape',
                pageSize: 'LEGAL'
            }

        ],

        ajax: {

            url: dataUrl,

            type: 'GET',

            data: function (d) {

                d.employee_id =
                    $('#employee_payroll_summary_id').val();

                d.year =
                    $('#summary_year').val();

                d.month =
                    $('#summary_month').val();

            },

            error: function (xhr) {

                console.error(
                    'Error consultando resumen:',
                    xhr.responseText
                );

            }

        },

        columns: [

            {
                data: 'employee',
                orderable: false
            },

            {
                data: 'name'
            },

            {
                data: 'department'
            },

            {
                data: 'basic_salary'
            },

            {
                data: 'extra1'
            },

            {
                data: 'extra2'
            },

            {
                data: 'ordinary'
            },

            {
                data: 'bonus'
            },

            {
                data: 'commission'
            },

            {
                data: 'allowance'
            },

            {
                data: 'other_earning'
            },

            {
                data: 'gross_salary'
            },

            {
                data: 'social_security'
            },

            {
                data: 'association'
            },

            {
                data: 'tax'
            },

            {
                data: 'loan'
            },

            {
                data: 'assessment'
            },

            {
                data: 'other_deduction'
            },

            {
                data: 'total_deduction'
            },

            {
                data: 'net_salary'
            },

            {
                data: 'date'
            },

            {
                data: 'actions',
                orderable: false
            }

        ],

        /*
        |--------------------------------------------------------------------------
        | TOTALES DE LA PÁGINA ACTUAL
        |--------------------------------------------------------------------------
        */

        footerCallback: function (row, data, start, end, display) {

            let api = this.api();

            let intVal = function (value) {

                if (typeof value === 'number') {
                    return value;
                }

                return parseFloat(
                    String(value)
                        .replace(/,/g, '')
                ) || 0;

            };

            let columnsToSum = [
                3, 7, 8, 9, 10, 11,
                12, 13, 14, 15, 16, 17, 18, 19
            ];

            let formatter = new Intl.NumberFormat(
                'en-US',
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );

            // Identificar que estos son totales de la página
            $(api.column(0).footer()).html(
                'Totales de página'
            );

            columnsToSum.forEach(function (columnIndex) {

                let total = api
                    .column(columnIndex, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function (a, b) {

                        return intVal(a) + intVal(b);

                    }, 0);

                $(api.column(columnIndex).footer()).html(
                    formatter.format(total)
                );

            });

        },

        language: {

            processing: 'Procesando información...',

            search: 'Buscar:',

            lengthMenu: 'Mostrar _MENU_ registros',

            zeroRecords: 'No se encontraron registros',

            emptyTable: 'No hay registros disponibles',

            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',

            infoEmpty: 'Mostrando 0 registros',

            infoFiltered: '(filtrado de _MAX_ registros)',

            paginate: {

                first: 'Primero',

                last: 'Último',

                next: 'Siguiente',

                previous: 'Anterior'

            }

        }

    });

}


/*
|--------------------------------------------------------------------------
| CAMBIO DE AÑO
|--------------------------------------------------------------------------
*/

$('#summary_year').on('change', function () {

    let year = $(this).val();

    loadSummaryMonths(year);

});


/*
|--------------------------------------------------------------------------
| BOTÓN CONSULTAR
|--------------------------------------------------------------------------
*/

$('#payroll_summary_search_apply_btn').on('click', function () {

    let employee = $('#employee_payroll_summary_id').val();

    let year = $('#summary_year').val();

    let month = $('#summary_month').val();

    if (!year || !month) {

        toastr.info(
            'Selecciona el año y el mes que deseas consultar.',
            'Información'
        );

        return;

    }

    if (summaryTable) {

        summaryTable.ajax.reload();

    }

});


/*
|--------------------------------------------------------------------------
| CARGA INICIAL
|--------------------------------------------------------------------------
*/

if (defaultYear && defaultMonth) {

    loadSummaryMonths(defaultYear, defaultMonth)

        .always(function () {

            initializeSummaryTable();

        });

} else {

    initializeSummaryTable();

}

});


$(document).on('click', '.view_emp_details', function(e) {

e.preventDefault();

var employee_id = $(this).attr("id");

$.ajax({

    type: "POST",
    url: "{{ route('employee.details') }}",
    dataType: 'json',

    data: {
        view_emp_details: employee_id,
        _token: $('meta[name="csrf-token"]').attr('content')
    },

    success: function(json) {

        $('#emp_id').html(json.emp_id);
        $('#firstname').html(json.firstname);
        $('#lastname').html(json.lastname);
        $('#gender').html(json.gender);
        $('#country').html(json.country);
        $('#state').html(json.state);
        $('#address_view').html(json.address);
        $('#license').html(json.license);
        $('#marital_status').html(json.marital_status);
        $('#kids').html(json.kids + ' Kids');
        $('#start_date').html(json.start_date);
        $('#end_date').html(json.end_date);
        $('#payment_type').html(json.payment_type);
        $('#social_security').html(json.social_security + '%');
        $('#association_view').html(json.association + '%');
        $('#tax').html(json.tax + '%');
        $('#salary_id_view').html(json.salary_id);
        $('#currencies_view').html(json.currencies);
        $('#branch_name_view').html(json.branch_name);
        $('#department_name_view').html(json.department_name);
        $('#position').html(json.position);
        $('#email_view').html(json.email);

        $('#image').html(
            '<img class="img-thumbnail img-fluid" ' +
            'style="width:90px;height:90px;" src="' + json.image + '">'
        );

        $('#vacation_days').html(json.vacation_days + ' Days');
        $('#account_number').html(json.account_number);
        $('#status').html(json.status);
        $('#created_date').html(json.created_date);

        var modal = bootstrap.Modal.getOrCreateInstance(
            document.getElementById('view_emp_details')
        );

        modal.show();
    },

    error: function(xhr) {
        console.log(xhr.responseText);
        alert('Error retrieving employee information.');
    }
});
});


</script>  

@endpush