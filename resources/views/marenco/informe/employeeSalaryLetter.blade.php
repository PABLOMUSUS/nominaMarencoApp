@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Carta de Salario</h5>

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

</div>

<hr>

        {{-- Aquí aparecerá la constancia --}}
        <div id="salaryLetterContainer"></div>

    </div>
</div>


@endsection

@push('datatable-scripts')
<script>
$(document).ready(function () {

$('#EmployeeID').change(function () {

    let employeeID = $(this).val();

    $('#salaryLetterContainer').html('');

    if (!employeeID) {
        return;
    }

    $.ajax({
        url: "{{ route('employee.salary.letter') }}",
        type: "POST",
        data: {
            employee_salary_letter_id: employeeID,
            _token: "{{ csrf_token() }}"
        },
        success: function (response) {
            $('#salaryLetterContainer').html(response);
        },
        error: function (xhr) {
            $('#salaryLetterContainer').html(
                '<div class="alert alert-danger">' +
                'Error al consultar el empleado.' +
                '</div>'
            );
        }
    });

});

});
</script>
@endpush


<style>

<style>
@media print {

    @page {
        size: letter portrait;
        margin: 8mm;
    }

    body * {
        visibility: hidden !important;
    }

    #salaryLetterContainer,
    #salaryLetterContainer * {
        visibility: visible !important;
    }

    #salaryLetterContainer {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        box-sizing: border-box !important;
    }

    button,
    .btn {
        display: none !important;
    }

}

</style>    