@extends('layouts.app')

@section('content')
<div class="container">
    <div class="alert alert-success">
        Bienvenido a <strong>Maglares</strong>, {{ Auth::user()->name }}.
    </div>
    <p>Aquí podrás gestionar especies, reportes y monitoreo de los manglares.</p>
</div>
@endsection
