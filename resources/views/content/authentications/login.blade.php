@extends('layouts/blankLayout')

@section('title', 'Login Basic - Pages')

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
@endsection

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Register -->
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                    <!-- Logo -->
                     <div style="text-align:center;">
                     <img src="{{ asset('assets/img/brand/marenco.png') }}"
             alt="Marenco"
             width="180"
             height="68"
             style="object-fit: contain;">
                    </div>
                    <div class="app-brand justify-content-center">
                      
                        <a href="{{ url('/') }}" class="app-brand-link gap-2">
                           <!-- <span class="app-brand-logo demo">@include('_partials.macros')</span>  -->

                          <span class="app-brand-text demo text-heading fw-bold">Nóminas</span>
                        </a>
                         
                    </div>
                    <!-- /Logo -->
                    <!--<h4 class="mb-1">Welcome to {{ config('variables.templateName') }}! 👋</h4>
                    <p class="mb-6">Please sign-in to your account and start the adventure</p>-->

                   

                   <form class="mb-6" action="{{ route('login.authenticate') }}" method="POST">
    @csrf

    <div class="mb-6">
        <label for="username" class="form-label">Usuario:</label>

        <input
            type="text"
            class="form-control"
            id="username"
            name="username"
            value="{{ old('username') }}"
            placeholder="Ingrese su usuario o correo electrónico"
            autofocus
            required
        />
    </div>

    <div class="mb-6 form-password-toggle">
        <label class="form-label" for="password">Contraseña:</label>

        <div class="input-group input-group-merge">
            <input
                type="password"
                id="password"
                class="form-control"
                name="password"
                placeholder="Ingrese su contraseña"
                required
            />

            <span class="input-group-text cursor-pointer">
                <i class="icon-base bx bx-hide"></i>
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="mb-6">
        <button class="btn btn-primary d-grid w-100" type="submit">
            Ingresar
        </button>
    </div>
</form>

                  <!--  <p class="text-center">
                        <span>New on our platform?</span>
                        <a href="{{ url('auth/register-basic') }}">
                            <span>Create an account</span>
                        </a>
                    </p>  -->
                </div>
            </div>
            <!-- /Register -->
        </div>
    </div>
</div>
@endsection
