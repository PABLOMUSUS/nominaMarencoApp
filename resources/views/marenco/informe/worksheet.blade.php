@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')

<div class="card">
    <h5 class="card-header">Hoja de Trabajo de Nómina</h5>

    <div class="card-body">

<div class="row">

    {{-- Tipo de pago --}}
    <div class="col-md-3">

        <label>Tipo de pago</label>

        <select class="select2 form-control"
                id="payment_type_payroll">

            <option value="">Seleccionar tipo de pago</option>

            <option value="30">Mensual</option>

            <option value="15">Quincenal</option>

            <option value="7">Semanal</option>

        </select>

    </div>


    {{-- Año --}}
    <div class="col-md-2">

        <label>Año</label>

        <select class="select2 form-control"
                id="payroll_year">

            <option value="">Seleccionar año</option>

            @foreach($years as $year)

                <option value="{{ $year }}">
                    {{ $year }}
                </option>

            @endforeach

        </select>

    </div>


    {{-- Mes --}}
    <div class="col-md-2">

        <label>Mes</label>

        <select id="Month"
                class="select2 form-control"
                disabled>

            <option value="">Seleccionar mes</option>

        </select>

    </div>


    {{-- Período --}}
    <div class="col-md-3">

        <label>Período de nómina</label>

        <select id="Period"
                class="select2 form-control"
                disabled>

            <option value="">Seleccionar período</option>

        </select>

    </div>


    {{-- Departamento --}}
    <div class="col-md-2">

        <label>Departamento</label>

        <select class="select2 form-control"
                id="filter_by_department">

            <option value="">Todos los departamentos</option>

            @foreach($departments as $department)

                <option value="{{ $department->DepartmentName }}">

                    {{ $department->DepartmentName }}

                </option>

            @endforeach

        </select>

    </div>


    {{-- Botón --}}
    <div class="col-md-2">

        <label>&nbsp;</label>

        <button type="button"
                id="payroll_search_apply_btn"
                class="btn waves-effect waves-light btn-block btn-info">

            <i class="fa fa-search"></i> Buscar

        </button>

    </div>

</div>



{{-- Tabla de nómina --}}
<div class="row mt-4">

    <div class="col-12">

        <div class="table-responsive">

            <table id="tablaPayroll"
                   class="table table-hover table-bordered nowrap"
                   style="width:100%">

                <thead class="table-dark">

                    <tr>
                        <th style="text-align:center;">Empleado</th>
                        <th style="text-align:center;">Nombre</th>
                        <th style="text-align:center;">Departamento</th>
                        <th style="text-align:center;">Salario básico</th>
                        <th style="text-align:center;">Hora extra 1</th>
                        <th style="text-align:center;">Hora extra 2</th>
                        <th style="text-align:center;">Ordinario</th>
                        <th style="text-align:center;">Bonificación</th>
                        <th style="text-align:center;">Comisión</th>
                        <th style="text-align:center;">Asignaciones</th>
                        <th style="text-align:center;">Otros ingresos</th>
                        <th style="text-align:center;">Salario bruto</th>
                        <th style="text-align:center;">Seguridad social</th>
                        <th style="text-align:center;">Asociación</th>
                        <th style="text-align:center;">Impuesto</th>
                        <th style="text-align:center;">Préstamo</th>
                        <th style="text-align:center;">Evaluación</th>
                        <th style="text-align:center;">Otras deducciones</th>
                        <th style="text-align:center;">Total deducciones</th>
                        <th style="text-align:center;">Salario neto</th>
                        <th style="text-align:center;">Fecha</th>
                        <th style="text-align:center;">Estado</th>
                    </tr>

                </thead>

                <tbody>

                    {{-- DataTables cargará los registros mediante AJAX --}}

                </tbody>

            </table>

        </div>

    </div>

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

    // Generar años disponibles
 /*   let currentYear = new Date().getFullYear();

    for (let year = currentYear; year >= currentYear - 5; year--) {

        $('#Year').append(
            `<option value="${year}">${year}</option>`
        );

    }

    let table = $('#tablaPayroll').DataTable({

        processing: true,

        serverSide: true,

        scrollX: true,

        pageLength: 10,

        ajax: {

            url: "{{ route('worksheet.data') }}",

            type: "GET",

            data: function (d) {

d.payment_type_payroll =
    $('#payment_type_payroll').val();

d.date_range_payroll =
    $('#date_range_payroll').val();

d.filter_by_department =
    $('#filter_by_department').val();

}
        },

        columns: [

            { data: 'employee', orderable: false },

            { data: 'name' },

            { data: 'department' },

            { data: 'basic_salary' },

            { data: 'extra1' },

            { data: 'extra2' },

            { data: 'ordinary' },

            { data: 'bonus' },

            { data: 'commission' },

            { data: 'allowance' },

            { data: 'other_earning' },

            { data: 'gross_salary' },

            { data: 'social_security' },

            { data: 'association' },

            { data: 'tax' },

            { data: 'loan' },

            { data: 'assessment' },

            { data: 'other_deduction' },

            { data: 'total_deduction' },

            { data: 'net_salary' },

            { data: 'date' },

            { data: 'actions', orderable: false }

        ],

        order: [[20, 'desc']],

        language: {

            processing: "Procesando...",

            search: "Buscar:",

            lengthMenu: "Mostrar _MENU_ registros",

            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",

            infoEmpty: "Sin registros disponibles",

            emptyTable: "No hay información disponible",

            paginate: {

                first: "Primero",

                last: "Último",

                next: "Siguiente",

                previous: "Anterior"

            }

        }

    });


    // Buscar
    $('#payroll_search_apply_btn').on('click', function () {

        table.ajax.reload();

    });



    // Seleccionar año y cargar fechas
    $(document).on('change', '#payroll_year', function () {

let year = $(this).val();

let dateSelect = $('#date_range_payroll');

// Limpiar fechas anteriores
dateSelect.empty();

dateSelect.append(
    new Option('Cargando fechas...', '')
);

dateSelect.prop('disabled', true);

dateSelect.trigger('change.select2');

if (!year) {

    dateSelect.empty();

    dateSelect.append(
        new Option('Seleccionar fecha', '')
    );

    dateSelect.trigger('change.select2');

    return;
}

$.ajax({

    url: "{{ route('worksheet.dates') }}",

    type: "GET",

    dataType: "json",

    data: {
        year: year
    },

    success: function (response) {

        dateSelect.empty();

        dateSelect.append(
            new Option('Seleccionar fecha', '')
        );

        if (response.length > 0) {

            $.each(response, function (index, item) {

                dateSelect.append(
                    new Option(
                        item.Dates + ' - ' + item.EndDate,
                        item.Dates
                    )
                );

            });

        } else {

            dateSelect.append(
                new Option('No hay fechas disponibles', '')
            );

        }

        dateSelect.prop('disabled', false);

        dateSelect.trigger('change.select2');

    },

    error: function (xhr) {

        console.error('Error AJAX:', xhr.responseText);

        dateSelect.empty();

        dateSelect.append(
            new Option('Error al cargar fechas', '')
        );

        dateSelect.prop('disabled', false);

        dateSelect.trigger('change.select2');

    }

});

});


});

*/

/*
$('.select2').select2({
        width: '100%'
    });
*/
    const defaultYear = @json($defaultYear);
    const defaultMonth = @json($defaultMonth);
    const defaultPeriod = @json($defaultPeriod);

    const monthsUrl = "{{ route('worksheet.months') }}";
    const periodsUrl = "{{ route('worksheet.periods') }}";

    let table = null;

    /*
    |--------------------------------------------------------------------------
    | LIMPIAR SELECTORES
    |--------------------------------------------------------------------------
    */

    function resetSelect(selector, placeholder) {

        $(selector).empty();

        $(selector).append(
            new Option(placeholder, '')
        );

        $(selector).prop('disabled', true);

        $(selector).trigger('change.select2');

    }

    /*
    |--------------------------------------------------------------------------
    | CARGAR MESES
    |--------------------------------------------------------------------------
    */

    function loadMonths(year, selectedMonth = null) {

        let paymentType = $('#payment_type_payroll').val();

        resetSelect('#Month', 'Cargando meses...');

        resetSelect('#Period', 'Seleccionar período');

        if (!year || !paymentType) {
            return $.Deferred().resolve().promise();
        }

        return $.ajax({

            url: monthsUrl,

            type: 'GET',

            dataType: 'json',

            data: {
                year: year,
                payment_type: paymentType
            },

            success: function (response) {

                resetSelect('#Month', 'Seleccionar mes');

                $.each(response, function (index, item) {

                    let option = new Option(
                        item.name.charAt(0).toUpperCase() +
                        item.name.slice(1),
                        item.value
                    );

                    if (selectedMonth == item.value) {
                        option.selected = true;
                    }

                    $('#Month').append(option);

                });

                $('#Month').prop('disabled', false);

                $('#Month').trigger('change.select2');

            }

        });

    }

    /*
    |--------------------------------------------------------------------------
    | CARGAR PERÍODOS
    |--------------------------------------------------------------------------
    */

    function loadPeriods(year, month, selectedPeriod = null) {

        let paymentType = $('#payment_type_payroll').val();

        resetSelect('#Period', 'Cargando períodos...');

        if (!year || !month || !paymentType) {
            return $.Deferred().resolve().promise();
        }

        return $.ajax({

            url: periodsUrl,

            type: 'GET',

            dataType: 'json',

            data: {
                year: year,
                month: month,
                payment_type: paymentType
            },

            success: function (response) {

                resetSelect('#Period', 'Seleccionar período');

                $.each(response, function (index, item) {

                    let option = new Option(
                        item.Dates + ' - ' + item.EndDate,
                        item.Dates
                    );

                    if (selectedPeriod == item.Dates) {
                        option.selected = true;
                    }

                    $('#Period').append(option);

                });

                $('#Period').prop('disabled', false);

                $('#Period').trigger('change.select2');

            }

        });

    }

    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE TIPO DE PAGO
    |--------------------------------------------------------------------------
    */

    $('#payment_type_payroll').on('change', function () {

        let year = $('#payroll_year').val();

        resetSelect('#Month', 'Seleccionar mes');

        resetSelect('#Period', 'Seleccionar período');

        if (year) {
            loadMonths(year);
        }

    });

    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE AÑO
    |--------------------------------------------------------------------------
    */

    $('#payroll_year').on('change', function () {

        let year = $(this).val();

        resetSelect('#Month', 'Seleccionar mes');

        resetSelect('#Period', 'Seleccionar período');

        if (year) {
            loadMonths(year);
        }

    });

    /*
    |--------------------------------------------------------------------------
    | CAMBIO DE MES
    |--------------------------------------------------------------------------
    */

    $('#Month').on('change', function () {

        let year = $('#payroll_year').val();

        let month = $(this).val();

        resetSelect('#Period', 'Seleccionar período');

        if (year && month) {
            loadPeriods(year, month);
        }

    });

    /*
    |--------------------------------------------------------------------------
    | INICIALIZAR DATATABLES
    |--------------------------------------------------------------------------
    */

    table = $('#tablaPayroll').DataTable({

        processing: true,

        serverSide: true,

        scrollX: true,

        pageLength: 10,

        ajax: {

            url: "{{ route('worksheet.data') }}",

            type: "GET",

            data: function (d) {

                d.payment_type_payroll =
                    $('#payment_type_payroll').val();

                d.Year = $('#payroll_year').val();

                d.Month = $('#Month').val();

                d.Period = $('#Period').val();

                d.filter_by_department =
                    $('#filter_by_department').val();

            }

        },

        columns: [

            { data: 'employee', orderable: false },

            { data: 'name' },

            { data: 'department' },

            { data: 'basic_salary' },

            { data: 'extra1' },

            { data: 'extra2' },

            { data: 'ordinary' },

            { data: 'bonus' },

            { data: 'commission' },

            { data: 'allowance' },

            { data: 'other_earning' },

            { data: 'gross_salary' },

            { data: 'social_security' },

            { data: 'association' },

            { data: 'tax' },

            { data: 'loan' },

            { data: 'assessment' },

            { data: 'other_deduction' },

            { data: 'total_deduction' },

            { data: 'net_salary' },

            { data: 'date' },

            { data: 'actions', orderable: false }

        ],

        order: [[20, 'desc']],

        language: {

            processing: 'Procesando información...',

            search: 'Buscar:',

            lengthMenu: 'Mostrar _MENU_ registros',

            zeroRecords: 'No se encontraron registros',

            emptyTable: 'No hay registros disponibles',

            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',

            infoEmpty: 'Mostrando 0 registros',

            paginate: {

                first: 'Primero',

                last: 'Último',

                next: 'Siguiente',

                previous: 'Anterior'

            }

        }

    });

    /*
    |--------------------------------------------------------------------------
    | BÚSQUEDA MANUAL
    |--------------------------------------------------------------------------
    */

    $('#payroll_search_apply_btn').on('click', function () {

        table.ajax.reload();

    });

    /*
    |--------------------------------------------------------------------------
    | CARGA INICIAL DEL ÚLTIMO PERÍODO
    |--------------------------------------------------------------------------
    */

    if (defaultYear && defaultMonth && defaultPeriod) {

        loadMonths(defaultYear, defaultMonth)

            .then(function () {

                return loadPeriods(
                    defaultYear,
                    defaultMonth,
                    defaultPeriod
                );

            })

            .then(function () {

                // Buscar automáticamente el último período
                table.ajax.reload();

            });

    }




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

});

</script>

@endpush