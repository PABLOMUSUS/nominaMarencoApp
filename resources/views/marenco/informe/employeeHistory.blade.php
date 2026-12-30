@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')

<div class="card">

    <h5 class="card-header">
        Historial de Nómina por Empleado
    </h5>

    <div class="card-body">

        <div class="row">

            {{-- Empleado --}}
            <div class="col-md-4">

                <label>Empleado</label>

                <select id="employee_earning_history_id"
                        class="select2 form-control">

                    <option value="">
                        Todos los empleados
                    </option>

                    @foreach($employees as $employee)

                        <option value="{{ $employee->Emp_ID }}">

                            {{ $employee->Firstname }}
                            {{ $employee->Lastname }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Año --}}
            <div class="col-md-3">

                <label>Año</label>

                <select id="history_year"
                        class="select2 form-control">

                    <option value="">
                        Seleccionar año
                    </option>

                    @foreach($years as $year)

                        <option value="{{ $year }}"
                            {{ (string)$selectedYear === (string)$year ? 'selected' : '' }}>

                            {{ $year }}

                        </option>

                    @endforeach

                </select>

            </div>


            {{-- Mes --}}
            <div class="col-md-3">

                <label>Mes</label>

                <select id="history_month"
                        class="select2 form-control"
                        disabled>

                    <option value="">
                        Seleccionar mes
                    </option>

                </select>

            </div>


            {{-- Buscar --}}
            <div class="col-md-2">

                <label>&nbsp;</label>

                <button type="button"
                        id="employee_history_search_apply_btn"
                        class="btn btn-info form-control">

                    Buscar

                </button>

            </div>

        </div>

        <br>

        <div class="table-responsive">

            <table id="load_employee_history_list_table"
                   class="table table-striped table-bordered table-hover"
                   width="100%">

                <thead class="table-dark">

                    <tr>

                        <th style="text-align:center;">Empleado</th>

                        <th style="text-align:center;">Nombre</th>

                        <th style="text-align:center;">Bonificación</th>

                        <th style="text-align:center;">Comisión</th>

                        <th style="text-align:center;">Asignaciones</th>

                        <th style="text-align:center;">Otros ingresos</th>

                        <th style="text-align:center;">Hora extra 1</th>

                        <th style="text-align:center;">Hora extra 2</th>

                        <th style="text-align:center;">Ordinario</th>

                        <th style="text-align:center;">Préstamo</th>

                        <th style="text-align:center;">Evaluación</th>

                        <th style="text-align:center;">Salario bruto</th>

                        <th style="text-align:center;">Otras deducciones</th>

                        <th style="text-align:center;">Salario básico</th>

                        <th style="text-align:center;">Salario neto</th>

                        <th style="text-align:center;">Fecha</th>

                        <th style="text-align:center;">Estado</th>

                    </tr>

                </thead>

                <tbody></tbody>

            </table>

        </div>

    </div>

</div>



@endsection

@push('datatable-scripts')

<script>


$(document).ready(function () {

// Inicializar Select2
/*$('#employee_earning_history_id, #history_year, #history_month').select2({
    width: '100%'
});
*/

let historyTable = null;


// Cargar meses disponibles
function loadHistoryMonths(year, selectedMonth = '') {

    const monthSelect = $('#history_month');

    monthSelect
        .prop('disabled', true)
        .html('<option value="">Cargando meses...</option>');

    if (!year) {

        monthSelect.html(
            '<option value="">Seleccionar mes</option>'
        );

        return;
    }

    $.ajax({

        url: "{{ route('employeeHistory.months') }}",

        type: 'GET',

        data: {
            year: year
        },

        success: function (months) {

            monthSelect.empty();

            monthSelect.append(
                '<option value="">Seleccionar mes</option>'
            );

            $.each(months, function (index, month) {

                const selected =
                    String(month.id) === String(selectedMonth)
                        ? 'selected'
                        : '';

                monthSelect.append(
                    `<option value="${month.id}" ${selected}>
                        ${month.name}
                    </option>`
                );

            });

            monthSelect.prop('disabled', false);

            monthSelect.trigger('change.select2');

        },

        error: function (xhr) {

            console.error(xhr.responseText);

            monthSelect.html(
                '<option value="">Error al cargar meses</option>'
            );

        }

    });

}


// Cargar tabla
function loadEmployeeHistory() {

    const year = $('#history_year').val();

    const month = parseInt($('#history_month').val());

    const employee = $('#employee_earning_history_id').val();

    if (!year || !month) {

        toastr.info(
            'Seleccione un año y un mes para consultar el historial.',
            'Información'
        );

        return;
    }

    if ($.fn.DataTable.isDataTable(
        '#load_employee_history_list_table'
    )) {

        $('#load_employee_history_list_table')
            .DataTable()
            .destroy();

    }

    historyTable = $('#load_employee_history_list_table').DataTable({

        processing: true,

        serverSide: true,

        searching: false,

        autoWidth: false,

        scrollX: true,

        paging: true,

        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ],

        order: [],

        ajax: {

            url: "{{ route('employeeHistory.data') }}",

            type: 'GET',

            data: function (d) {

                // Enviar únicamente los filtros necesarios
                return {

                    draw: d.draw,

                    start: d.start,

                    length: d.length,

                    year: year,

                    month: month,

                    employee_id: employee

                };

            },

            error: function (xhr) {

                console.error(xhr.responseText);

                toastr.error(
                    'No fue posible cargar el historial.',
                    'Error'
                );

            }

        },

        columns: [

            { data: 'employee_id' },

            { data: 'name' },

            { data: 'bonus' },

            { data: 'commission' },

            { data: 'allowance' },

            { data: 'other_earning' },

            { data: 'extra1' },

            { data: 'extra2' },

            { data: 'ordinary' },

            { data: 'loan' },

            { data: 'assessment' },

            { data: 'gross_salary' },

            { data: 'other_deduction' },

            { data: 'basic_salary' },

            { data: 'net_salary' },

            { data: 'date' },

            {
                data: 'status',
                orderable: false
            }

        ],

        columnDefs: [

            {
                targets: [16],
                orderable: false
            }

        ],

        language: {

            processing: 'Procesando...',

            lengthMenu: 'Mostrar _MENU_ registros',

            zeroRecords: 'No se encontraron registros',

            emptyTable: 'No hay registros disponibles',

            info: 'Mostrando _START_ a _END_ de _TOTAL_ registros',

            infoEmpty: 'Mostrando 0 registros',

            infoFiltered: '(filtrado de _MAX_ registros)',

            search: 'Buscar:',

            paginate: {

                first: 'Primero',

                last: 'Último',

                next: 'Siguiente',

                previous: 'Anterior'

            }

        }

    });

}


// Cuando cambia el año
$('#history_year').on('change', function () {

    loadHistoryMonths($(this).val());

});


// Botón buscar
$('#employee_history_search_apply_btn').on('click', function () {

    loadEmployeeHistory();

});


// Carga inicial del último período disponible
const initialYear = $('#history_year').val();

const initialMonth = "{{ $selectedMonth }}";

if (initialYear) {

    loadHistoryMonths(initialYear, initialMonth);

    // Esperar a que los meses estén disponibles
    // antes de consultar DataTables.
    $('#history_month').one('change.select2', function () {

        if ($(this).val()) {
            loadEmployeeHistory();
        }

    });

}

});


</script>  

@endpush