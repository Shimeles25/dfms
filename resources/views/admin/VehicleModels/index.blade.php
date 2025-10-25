@extends('adminlte::page')

@section('title', 'View Car Models')

@section('content_header')
    <h1><i class="fas fa-list"></i> Car Models</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Standardized Car Models</h3>
            <div class="card-tools">
                <a href="{{ route('admin.VehicleModels.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Add New Model
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>This page lists all defined car makes and models used in your fleet.</p>

            {{-- Updated Table Placeholder --}}
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Make</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>Ford</td>
                    <td>Transit Van</td>
                    <td>2022</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                {{-- 🌟 ADDED MODELS BELOW 🌟 --}}
                <tr>
                    <td>2</td>
                    <td>Toyota</td>
                    <td>Hilux Pickup</td>
                    <td>2023</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Isuzu</td>
                    <td>D-MAX Truck</td>
                    <td>2021</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Mercedes-Benz</td>
                    <td>Sprinter Cargo</td>
                    <td>2024</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop
