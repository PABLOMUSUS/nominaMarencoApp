@extends('layouts/contentNavbarLayout')

@section('title', 'Without navbar - Layouts')

@section('content')

<div style="
    width: 100%;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
">
    <img
        src="{{ asset('assets/img/backgrounds/2.jpg') }}"
        alt="Marenco"
        style="
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
        "
    >
</div>

@endsection
