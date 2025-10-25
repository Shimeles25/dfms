
@extends('adminlte::page')

@section('title', 'AdminLTE Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <p>Welcome to your AdminLTE-powered administrative panel.</p>

    {{-- The menu and nav bar are included automatically by the layout --}}

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Project Status</h3>
                </div>
                <div class="card-body">
                    Your side menu and navigation bar are now functional!
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    {{-- Optional: Add custom CSS here --}}
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('js')
    {{-- Optional: Add custom JS here --}}
    <script> console.log('Hi!'); </script>
@stop
