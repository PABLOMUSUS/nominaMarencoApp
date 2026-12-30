@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de Empleados</h5>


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

    <div class="col-md-3">
        <label>Año</label>
        <select id="Year" class="form-control" disabled>
            <option value="">Seleccionar Año</option>
        </select>
    </div>

    <div class="col-md-3">
        <label>Mes</label>
        <select id="Month" class="form-control" disabled>
            <option value="">Seleccionar Mes</option>
        </select>
    </div>

    <div class="col-md-3">
        <label>Periodo</label>
        <select id="Period" class="form-control" disabled>
            <option value="">Seleccionar Periodo</option>
        </select>
    </div>


    <div class="col-md-2">
        <label>&nbsp;</label>

        <button type="button" id="btnSearch" class="btn btn-primary form-control">
            Buscar
        </button>
    </div>

</div>

<br>
<br>
<br>

<div class="table-responsive">

    <table id="tablaPayroll" class="table table-hover table-bordered">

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
                <th style="text-align:center;">Acciones</th>
            </tr>
        </thead>

        <tbody></tbody>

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


$('#EmployeeID').change(function () {

    let employee = $(this).val();

    $('#Year, #Month, #Period')
        .empty()
        .prop('disabled', true);

    $('#Year').append('<option value="">Seleccionar Año</option>');

    if (!employee) return;

    $.get('/earning/date-filters', {
        EmployeeID: employee
    }, function (response) {

        let years = [...new Set(response.map(item => item.year))];

        years.forEach(year => {
            $('#Year').append(
                `<option value="${year}">${year}</option>`
            );
        });

        $('#Year').prop('disabled', false);
    });

});


$('#Year').change(function () {

    let employee = $('#EmployeeID').val();
    let year = $(this).val();

    $('#Month, #Period')
        .empty()
        .prop('disabled', true);

    $('#Month').append('<option value="">Seleccionar Mes</option>');

    if (!year) return;

    $.get('/earning/date-filters', {
        EmployeeID: employee,
        Year: year
    }, function (response) {

        response.forEach(item => {

            let monthName = new Date(2000, item.month - 1, 1)
    .toLocaleString('es-ES', { month: 'long' });

monthName = monthName.charAt(0).toUpperCase() + monthName.slice(1);

            $('#Month').append(
                `<option value="${item.month}">${monthName}</option>`
            );

        });

        $('#Month').prop('disabled', false);
    });

});


$('#Month').change(function () {

    let employee = $('#EmployeeID').val();
    let year = $('#Year').val();
    let month = $(this).val();

    $('#Period')
        .empty()
        .append('<option value="">Seleccionar Periodo</option>')
        .prop('disabled', true);

    if (!month) return;

    $.get('/earning/date-filters', {
        EmployeeID: employee,
        Year: year,
        Month: month
    }, function (response) {

        let lastDay = new Date(year, month, 0).getDate();

        let start = `${year}-${String(month).padStart(2,'0')}`;

        let periods = [
    {
        start: `${start}-01`,
        end: `${start}-15`,
        label: 'Primera quincena (01 - 15)'
    },
    {
        start: `${start}-16`,
        end: `${start}-${lastDay}`,
        label: `Segunda quincena (16 - ${lastDay})`
    },
    {
        start: `${start}-01`,
        end: `${start}-${lastDay}`,
        label: `Mensual (01 - ${lastDay})`
    }
];

        periods.forEach(item => {

            $('#Period').append(
                $('<option>', {
                    value: item.start + '|' + item.end,
                    text: item.label
                })
            );

        });

        $('#Period').prop('disabled', false);

    });

});



$('#btnSearch').click(function () {

    let employee = $('#EmployeeID').val();
    let year = $('#Year').val();
    let month = $('#Month').val();
    let period = $('#Period').val();

    if (!employee || !year || !month || !period) {

        alert('Seleccione empleado, año, mes y período.');

        return;
    }

    tablaPayroll.ajax.reload();

});



        $('#tablaEmployeeList').DataTable({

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



let tablaPayroll = $('#tablaPayroll').DataTable({

    processing: true,
    serverSide: true,

    // Evita consultar al cargar la página
    deferLoading: 0,

    ajax: {
        url: "{{ route('earning.search') }}",
        type: "POST",

        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },

        data: function (d) {

            let period = $('#Period').val();
            let dates = period ? period.split('|') : [];

            d.EmployeeID = $('#EmployeeID').val();
            d.Year = $('#Year').val();
            d.Month = $('#Month').val();

            d.Dates = dates[0] || '';
            d.EndDate = dates[1] || '';

        }
    },

    columns: [
        { data: 0 },
        { data: 1 },
        { data: 2 },
        { data: 3 },
        { data: 4 },
        { data: 5 },
        { data: 6 },
        { data: 7 },
        { data: 8 },
        { data: 9 },
        { data: 10 },
        { data: 11 },
        { data: 12 },
        { data: 13 },
        { data: 14 },
        { data: 15 },
        { data: 16 },
        { data: 17 },
        { data: 18 },
        { data: 19 },
        { data: 20 },
        { data: 21, orderable: false }
    ],

    pageLength: 10,

   language: {

    processing: "Procesando...",

    search: "Buscar:",

    lengthMenu: "Mostrar _MENU_ registros",

    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",

    infoEmpty: "Mostrando 0 a 0 de 0 registros",

    infoFiltered: "",

    loadingRecords: "Cargando...",

    zeroRecords: "No se encontraron registros",

    emptyTable: "No hay registros disponibles",

    paginate: {
        first: "Primero",
        previous: "Anterior",
        next: "Siguiente",
        last: "Último"
    }

}

});



</script>
@endpush