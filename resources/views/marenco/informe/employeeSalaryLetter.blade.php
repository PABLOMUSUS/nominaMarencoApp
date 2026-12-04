@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')


<div class="card">
    <h5 class="card-header">Lista de días de Vacaciones</h5>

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

    </div>
</div>


@endsection
