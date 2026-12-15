@extends('layouts/contentNavbarLayout')

@section('title', 'Lista de Filas')

@section('content')



                        <div class="card">
                            <h5 class="card-header">Lista de Filas</h5> 

                            <div class="card-content collapse show">
                                <div class="card-body">


<div class="row">

    <div class="col-12">

        <div class="card">

            <div class="card-header">

                <h4 class="card-title">
                    Reporte de conceptos de nómina
                </h4>

            </div>

            <div class="card-content collapse show">

                <div class="card-body card-dashboard">


                    <form action="{{ route('row-list-report.search') }}" method="GET">

    <div class="row">

        <div class="col-md-3">

            <label>Filtrar por concepto</label>

            <select class="form-control select2"
                    name="row_selected"
                    id="row_selected"
                    required>

                <option value="Bonus" {{ ($rowSelected ?? '') == 'Bonus' ? 'selected' : '' }}>Bonificación</option>
                <option value="Comission" {{ ($rowSelected ?? '') == 'Comission' ? 'selected' : '' }}>Comisión</option>
                <option value="Allowance" {{ ($rowSelected ?? '') == 'Allowance' ? 'selected' : '' }}>Asignación</option>
                <option value="OtherEarning" {{ ($rowSelected ?? '') == 'OtherEarning' ? 'selected' : '' }}>Otros ingresos</option>
                <option value="ExtraHour1" {{ ($rowSelected ?? '') == 'ExtraHour1' ? 'selected' : '' }}>Horas extras 1.5</option>
                <option value="ExtraHour2" {{ ($rowSelected ?? '') == 'ExtraHour2' ? 'selected' : '' }}>Horas extras 2.0</option>
                <option value="Ordinary" {{ ($rowSelected ?? '') == 'Ordinary' ? 'selected' : '' }}>Jornada ordinaria</option>
                <option value="Tax" {{ ($rowSelected ?? '') == 'Tax' ? 'selected' : '' }}>Impuesto</option>
                <option value="GrossSalary" {{ ($rowSelected ?? '') == 'GrossSalary' ? 'selected' : '' }}>Salario bruto</option>
                <option value="FamilyTax" {{ ($rowSelected ?? '') == 'FamilyTax' ? 'selected' : '' }}>Información familiar</option>
                <option value="SOS" {{ ($rowSelected ?? '') == 'SOS' ? 'selected' : '' }}>Seguro social</option>
                <option value="Association" {{ ($rowSelected ?? '') == 'Association' ? 'selected' : '' }}>Asociación</option>
                <option value="Loan" {{ ($rowSelected ?? '') == 'Loan' ? 'selected' : '' }}>Préstamo</option>
                <option value="Assessment" {{ ($rowSelected ?? '') == 'Assessment' ? 'selected' : '' }}>Evaluación</option>
                <option value="OtherDeduction" {{ ($rowSelected ?? '') == 'OtherDeduction' ? 'selected' : '' }}>Otras deducciones</option>

            </select>

        </div>

        <div class="col-md-4">

            <label>Seleccionar fechas</label>

            <div class="input-group">

                <input type="date"
                       name="date_range_from"
                       class="form-control"
                       value="{{ request('date_range_from') }}"
                       required>

                <span class="input-group-text">Hasta</span>

                <input type="date"
                       name="date_range_to"
                       class="form-control"
                       value="{{ request('date_range_to') }}"
                       required>

            </div>

        </div>

        <div class="col-md-2">

            <label style="opacity:0">Buscar</label>

            <button type="submit" class="btn btn-info btn-block">

                <i class="la la-search"></i>
                Buscar

            </button>

        </div>

    </div>

</form>

                    <hr>

                    {{-- TABLA --}}
                    <div class="table-responsive">

                        <div id="load_row_list_report_table">

                            @if(isset($report))

                                @php

                                    $fieldLabels = [
                                        'value' => $rowLabels[$rowSelected]['label'],
                                        'marital' => 'Estado civil',
                                        'kids' => 'Número de hijos',
                                        'gross' => 'Salario bruto',
                                        'net' => 'Salario neto',
                                        'date' => 'Fecha',
                                    ];

                                    $fieldKeys = [
                                        'value' => 'Value',
                                        'marital' => 'Marital',
                                        'kids' => 'Kids',
                                        'gross' => 'GrossSalary',
                                        'net' => 'NetPay',
                                        'date' => 'Date',
                                    ];

                                @endphp

                                <table class="table table-striped table-bordered file_export_new">

                                    <thead>

                                        <tr>
                                            <th>Identificación</th>
                                            <th>Moneda</th>
                                            <th>Nombres</th>
                                            <th>Apellidos</th>
                                            <th>Estado</th>

                                            @foreach($rowLabels[$rowSelected]['fields'] as $field)
                                                <th>{{ $fieldLabels[$field] }}</th>
                                            @endforeach
                                        </tr>

                                    </thead>

                                    <tbody>

                                        @forelse($report as $item)

                                            <tr>

                                                <td>{{ $item['EmployeeID'] }}</td>
                                                <td>{{ $item['Currency'] }}</td>
                                                <td>{{ $item['FirstName'] }}</td>
                                                <td>{{ $item['LastName'] }}</td>

                                                <td>

                                                    @if($item['Status'] == 'Active')
                                                        <span class="badge bg-success">
                                                            Nómina activa
                                                        </span>
                                                    @elseif($item['Status'] == 'Lock')
                                                        <span class="badge bg-warning">
                                                            Nómina bloqueada
                                                        </span>
                                                    @elseif($item['Status'] == 'Inactive')
                                                        <span class="badge bg-danger">
                                                            Empleado inactivo
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">
                                                            {{ $item['Status'] }}
                                                        </span>
                                                    @endif

                                                </td>

                                                @foreach($rowLabels[$rowSelected]['fields'] as $field)

                                                    <td>

                                                        @if($field == 'date')

                                                            {{ \Carbon\Carbon::parse($item[$fieldKeys[$field]])->locale('es')->translatedFormat('d/m/Y') }}

                                                        @elseif($field == 'value' && $rowSelected == 'Ordinary')

                                                            {{ number_format($item['Ordinary'], 2) }}

                                                        @elseif($field == 'value' && in_array($rowSelected, ['ExtraHour1', 'ExtraHour2']))

                                                            {{ number_format($item['Value'], 2) }}

                                                        @else

                                                            {{ number_format((float) $item[$fieldKeys[$field]], 2) }}

                                                        @endif

                                                    </td>

                                                @endforeach

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="{{ 5 + count($rowLabels[$rowSelected]['fields']) }}"
                                                    class="text-center">
                                                    No se encontraron registros.
                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                    <tfoot>

                                        <tr>

                                            <th colspan="5">
                                                TOTALES
                                            </th>

                                            @foreach($rowLabels[$rowSelected]['fields'] as $field)

                                                <th>

                                                    @if($field == 'value')
                                                        {{ number_format($totals['value'], 2) }}
                                                    @elseif($field == 'marital')
                                                        {{ number_format($totals['marital'], 2) }}
                                                    @elseif($field == 'kids')
                                                        {{ number_format($totals['kids'], 2) }}
                                                    @elseif($field == 'gross')
                                                        {{ number_format($totals['gross'], 2) }}
                                                    @elseif($field == 'net')
                                                        {{ number_format($totals['net'], 2) }}
                                                    @endif

                                                </th>

                                            @endforeach

                                        </tr>

                                    </tfoot>

                                </table>

                            @else

                                <div class="alert alert-info">
                                    Seleccione un concepto y un rango de fechas
                                    para generar el reporte.
                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>                                

                                </div>
                            </div>

                        </div>




@endsection


@push('datatable-scripts')

<script>
/*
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

});*/



</script>

@endpush
