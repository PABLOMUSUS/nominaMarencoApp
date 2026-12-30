@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')



                        <div class="card">
                            <h5 class="card-header">Informe de salario mensual del empleado</h5> 

                            <div class="card-content collapse show">
                                <div class="card-body">

                                    <form method="GET" action="{{ route('salary-report.index') }}">

    <div class="row">

        {{-- FILTRO DE AÑO --}}
        <div class="col-md-3">

            <fieldset class="form-group">

                <label for="salary_report_year">Seleccionar año</label>

                <select
                    class="form-control select2"
                    name="year"
                    id="salary_report_year"
                    onchange="this.form.month.value=''; this.form.submit()">

                    @foreach($years as $availableYear)

                        <option
                            value="{{ $availableYear }}"
                            {{ $year == $availableYear ? 'selected' : '' }}>

                            {{ $availableYear }}

                        </option>

                    @endforeach

                </select>

            </fieldset>

        </div>

        {{-- FILTRO DE MES --}}
        <div class="col-md-3">

            <fieldset class="form-group">

                <label for="salary_report_month">Seleccionar mes</label>

                <select
                    class="form-control select2"
                    name="month"
                    id="salary_report_month"
                    onchange="this.form.submit()">

                    @foreach($months as $availableMonth)

                        <option
                            value="{{ $availableMonth }}"
                            {{ $month == $availableMonth ? 'selected' : '' }}>

                            {{ \Carbon\Carbon::createFromDate($year, $availableMonth, 1)->locale('es')->translatedFormat('F') }}

                        </option>

                    @endforeach

                </select>

            </fieldset>

        </div>

    </div>

</form>

<br>
<br>
<div class="table-responsive">
<table
    class="table table-hover table-bordered"
    id="load_employee_monthly_salary_report_table">

    <thead class="table-dark">
        <tr>
            <th style="text-align:center;">Identificación del empleado</th>
            <th style="text-align:center;">Nombre completo</th>
            <th style="text-align:center;">Seguro social</th>
            <th style="text-align:center;">Asociación</th>
            <th style="text-align:center;">Moneda</th>
            <th style="text-align:center;">Salario bruto</th>
            <th style="text-align:center;">Mes</th>
            <th style="text-align:center;">Estado</th>
        </tr>
    </thead>

    <tbody>

        @foreach($employeeSalaryReport as $employee)

            <tr>

                <td style="text-align:center;">{!! $employee->ViewButton !!}</td>

                <td style="text-align:center;">{{ $employee->FullName }}</td>

                <td style="text-align:center;">{{ $employee->SocialSecurity }}</td>

                <td style="text-align:center;">{{ $employee->Association }}</td>

                <td style="text-align:center;">{{ $employee->Currency }}</td>

                <td style="text-align:center;">{{ number_format($employee->GrossSalary, 2) }}</td>

                <td style="text-align:center;">{{ $employee->Date }}</td>

                <td style="text-align:center;">{!! $employee->StatusLabel !!}</td>

            </tr>

        @endforeach

    </tbody>

    <tfoot>
        <tr>
            <th colspan="5">Total general</th>
            <th>
                {{ number_format($employeeSalaryReport->sum('GrossSalary'), 2) }}
            </th>
            <th colspan="2"></th>
        </tr>
    </tfoot>

</table>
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

    $('#tablaEmployeeSalaryReport').DataTable({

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
        ],

        footerCallback: function () {

            var api = this.api();

            var total = api
                .column(5, { search: 'applied' })
                .data()
                .reduce(function (a, b) {

                    var value = function (i) {

                        return parseFloat(
                            String(i).replace(/,/g, '')
                        ) || 0;

                    };

                    return value(a) + value(b);

                }, 0);

            $(api.column(5).footer()).html(
                total.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })
            );

        }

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

</script>

@endpush
