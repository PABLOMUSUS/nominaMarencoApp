@extends('layouts/contentNavbarLayout')

@section('title', 'Registro Empleados')

@section('content')


<div class="card">
    
    <div class="card-header">
        <h5 class="card-header">Registro de Empleados</h5>
    </div>

    <div class="card-body">

        <form id="form_employee" enctype="multipart/form-data">

            @csrf

            <!-- INFORMACION PERSONAL -->

            <h5 class="text-primary">
                <i class="bx bx-user"></i>
                Información Personal
            </h5>

            <hr>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Número de Identificación *</label>
                    <input type="text" class="form-control"
                           name="id_number"
                           placeholder="Ingrese número de identificación"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Nombre del Empleado *</label>
                    <input type="text" class="form-control"
                           name="name_of_employee"
                           placeholder="Ingrese nombre"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Apellidos del Empleado *</label>
                    <input type="text" class="form-control"
                           name="employee_lastname"
                           placeholder="Ingrese apellidos"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Género *</label>
                    <select class="form-control"
                            name="employee_gender" required>
                        <option value="">Seleccione género</option>
                        <option value="Male">Masculino</option>
                        <option value="Female">Femenino</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>País de Residencia *</label>
                    <select class="form-control"
                            name="countryId" required>
                        <option value="">Seleccione país</option>
                        <option value="Costa Rica">Costa Rica</option>
                        <option value="Extranjero">Extranjero</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Provincia / Ciudad *</label>
                    <select class="form-control"
                            name="stateId" required>
                        <option value="">Seleccione provincia</option>
                        <option value="San Jose">San José</option>
                        <option value="Alajuela">Alajuela</option>
                        <option value="Heredia">Heredia</option>
                        <option value="Cartago">Cartago</option>
                        <option value="Limon">Limón</option>
                        <option value="Puntarenas">Puntarenas</option>
                        <option value="Guanacaste">Guanacaste</option>
                        <option value="Fuera de CR">Fuera de Costa Rica</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Dirección de Residencia *</label>
                    <textarea class="form-control"
                              name="employee_direction"
                              rows="2"
                              placeholder="Ingrese dirección"
                              required></textarea>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Tipo de Licencia *</label>
                    <input type="text" class="form-control"
                           name="type_of_license"
                           placeholder="Ingrese tipo de licencia"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Estado Civil *</label>
                    <select class="form-control"
                            name="civil_status" required>

                        <option value="">Seleccione estado civil</option>

                        @foreach($maritalStatuses as $marital)
                            <option value="{{ $marital->Married_Value }}">
                                {{ $marital->Married }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Número de Hijos *</label>
                    <select class="form-control"
                            name="number_of_children" required>

                        <option value="">Seleccione cantidad de hijos</option>

                        @foreach($childrenOptions as $child)
                            <option value="{{ $child->Kid_Value }}">
                                {{ $child->Kids_nos }} hijos
                            </option>
                        @endforeach

                    </select>
                </div>

            </div>


            <!-- INFORMACION LABORAL -->

            <h5 class="text-primary mt-4">
                <i class="bx bx-briefcase"></i>
                Información Laboral
            </h5>

            <hr>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Fecha de Contratación *</label>
                    <input type="date" class="form-control"
                           name="hiring_date" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Fecha de Finalización</label>
                    <input type="date" class="form-control"
                           name="end_date">
                </div>

                <div class="col-md-4 mb-3">
                    <label>Correo Electrónico *</label>
                    <input type="email" class="form-control"
                           name="email_address"
                           placeholder="Ingrese correo electrónico"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Tipo de Pago *</label>
                    <select class="form-control"
                            name="payment_type" required>

                        <option value="">Seleccione tipo de pago</option>
                        <option value="30">Mensual</option>
                        <option value="15">Quincenal</option>
                        <option value="7">Semanal</option>

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Sucursal *</label>
                    <select class="form-control"
                            name="branch" required>

                        <option value="">Seleccione sucursal</option>

                        @foreach($branches as $branch)
                            <option value="{{ $branch->BranchName }}">
                                {{ $branch->BranchName }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Departamento *</label>
                    <select class="form-control"
                            name="department" required>

                        <option value="">Seleccione departamento</option>

                        @foreach($departments as $department)
                            <option value="{{ $department->DepartmentName }}">
                                {{ $department->DepartmentName }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Puesto de Trabajo *</label>
                    <input type="text" class="form-control"
                           name="position"
                           placeholder="Ingrese puesto de trabajo"
                           required>
                </div>

            </div>


            <!-- DEDUCCIONES -->

            <h5 class="text-primary mt-4">
                <i class="bx bx-calculator"></i>
                Administración de Deducciones
            </h5>

            <hr>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Porcentaje de Seguridad Social *</label>
                    <select class="form-control"
                            name="social_security" required>

                        <option value="">Seleccione porcentaje</option>

                        @foreach($socialSecurities as $social)
                            <option value="{{ $social->ID }}">
                                {{ $social->Rate }}%
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Porcentaje de Asociación</label>
                    <select class="form-control"
                            name="association">

                        <option value="">Seleccione porcentaje</option>

                        @foreach($associations as $association)
                            <option value="{{ $association->ID }}">
                                {{ $association->Association_rate }}%
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Moneda *</label>
                    <select class="form-control"
                            name="currency" required>

                        <option value="">Seleccione moneda</option>

                        @foreach($currencies as $currency)
                            <option value="{{ $currency->ID }}">
                                {{ $currency->Name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Salario Mensual *</label>
                    <input type="number" step="0.01" min="0.01"
                           class="form-control"
                           name="monthly_salary"
                           placeholder="Ingrese salario mensual"
                           required>
                </div>

            </div>


            <!-- INFORMACION ADICIONAL -->

            <h5 class="text-primary mt-4">
                <i class="bx bx-folder"></i>
                Información Adicional
            </h5>

            <hr>

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label>Fotografía del Empleado</label>
                    <input type="file"
                           class="form-control"
                           name="employee_photo"
                           accept=".jpg,.jpeg,.png,.gif">

                    <small class="text-muted">
                        Formatos permitidos: JPG, JPEG, PNG y GIF. Máximo 2 MB.
                    </small>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Días de Vacaciones Anuales *</label>
                    <select class="form-control"
                            name="vacation_days" required>

                        <option value="">Seleccione días de vacaciones</option>

                        @foreach($vacations as $vacation)
                            <option value="{{ $vacation->Vacation_Day }}">
                                {{ $vacation->Vacation_Code }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Número de Cuenta Bancaria *</label>
                    <input type="text" class="form-control"
                           name="account_number"
                           placeholder="Ingrese número de cuenta"
                           required>
                </div>

                <div class="col-md-4 mb-3">
                    <label>Contraseña de Acceso *</label>
                    <input type="password" class="form-control"
                           name="password"
                           placeholder="Ingrese contraseña"
                           required>
                </div>

            </div>


            <!-- BOTONES -->

            <hr>

            <div class="row">

                <div class="col-md-6 mb-2">
                    <button type="reset"
                            class="btn btn-danger btn-block">
                        <i class="bx bx-x"></i>
                        Limpiar Formulario
                    </button>
                </div>

                <div class="col-md-6 mb-2">
                    <button type="button"
                            id="add_employee_btn"
                            class="btn btn-success btn-block">

                        <i class="bx bx-save"></i>
                        Registrar

                    </button>
                </div>

            </div>

        </form>

    </div>
</div>


@endsection

@push('datatable-scripts')
<script>

/* REGISTRAR EMPLEADO */

$(document).on('click', '#add_employee_btn', function(e) {

    e.preventDefault();

    let form = $('#form_employee')[0];

    // VALIDAR CAMPOS HTML
    if (!form.checkValidity()) {

        form.reportValidity();

        return false;
    }

    let formData = new FormData(form);

    let button = $('#add_employee_btn');

    $.ajax({

        url: "{{ route('addEmployees.store') }}",

        type: "POST",

        data: formData,

        dataType: "json",

        contentType: false,

        processData: false,

        beforeSend: function() {

            button.prop('disabled', true);

            button.html(
                '<i class="bx bx-loader-alt bx-spin"></i> Registrando...'
            );

        },

        success: function(response) {

            if (response.success) {

                Swal.fire({

                    icon: 'success',

                    title: 'Correcto',

                    text: response.message,

                    confirmButtonText: 'Aceptar'

                }).then(() => {

                    form.reset();

                    location.reload();

                });

            }

        },

        error: function(xhr) {

            if (xhr.status === 422) {

                let errors = xhr.responseJSON.errors || {};

                let mensaje = Object.values(errors)
                    .flat()
                    .join('\n');

                if (xhr.responseJSON.message && !Object.keys(errors).length) {
                    mensaje = xhr.responseJSON.message;
                }

                Swal.fire({

                    icon: 'warning',

                    title: 'Verifique los datos',

                    text: mensaje

                });

            } else {

                Swal.fire({

                    icon: 'error',

                    title: 'Error',

                    text: xhr.responseJSON?.message ||
                        'No fue posible registrar el empleado.'

                });

            }

        },

        complete: function() {

            button.prop('disabled', false);

            button.html(
                '<i class="bx bx-save"></i> Register Employee'
            );

        }

    });

});

</script>
@endpush