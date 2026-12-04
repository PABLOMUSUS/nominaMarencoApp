@extends('layouts/blankLayout')

@section('title', 'Seleccionar empresa')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <div class="text-center mb-5">
        <h3>Selecciona tu empresa</h3>

        <p class="text-muted">
            Selecciona la empresa con la que deseas trabajar.
        </p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="row g-4 justify-content-center">

        @foreach($companies as $company)

            <div class="col-md-4 col-lg-3">

                <div class="card h-100">

                    <div class="card-body text-center">

                        @if($company->logo)
                            <img
                                src="{{ asset('storage/'.$company->logo) }}"
                                class="mb-3 rounded"
                                style="width:80px;height:80px;object-fit:contain;"
                                alt="{{ $company->name }}"
                            >
                        @else
                            <div class="avatar avatar-xl mx-auto mb-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="bx bx-buildings fs-2"></i>
                                </span>
                            </div>
                        @endif

                        <h5 class="card-title">
                            {{ $company->Company_Name }}
                        </h5>

                        <p class="text-muted">
                            Cédula Jurídica: {{ $company->Company_ID ?? 'No registrado' }}
                        </p>

                        <form
                            action="{{ route('company.store') }}"
                            method="POST"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="company_id"
                                value="{{ $company->ID }}"
                            >

                            <button
                                type="submit"
                                class="btn btn-primary w-100"
                            >
                                <i class="bx bx-log-in-circle me-1"></i>
                                Ingresar
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection