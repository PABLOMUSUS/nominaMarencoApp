<!DOCTYPE html>
<html lang="en"
    class="layout-menu-fixed layout-compact"
    data-assets-path="{{ asset('/assets') . '/' }}"
    dir="ltr"
    data-skin="default"
    data-base-url="{{ url('/') }}"
    data-framework="laravel"
    data-bs-theme="light"
    data-template="vertical-menu-template">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>
        @yield('title') |
        {{ config('variables.templateName') ?? 'TemplateName' }}
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <link rel="icon" type="image/x-icon"
        href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Estilos Sneat -->
    @include('layouts/sections/styles')

    <!-- Estilos DataTables -->
    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet"
        href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    @include('layouts/sections/scriptsIncludes')

</head>

<body>

    @yield('layoutContent')

    <!-- Scripts Sneat -->
    @include('layouts/sections/scripts')

    
    <!-- Scripts DataTables -->
    @stack('datatable-scripts')

</body>
</html>