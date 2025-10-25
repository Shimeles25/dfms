@extends('adminlte::page')

@section('title', 'Manage Vehicles')

@section('content_header')
    <h1><i class="fas fa-tools"></i> Manage Vehicles</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">List of all Fleet Vehicles</h3>
            <div class="card-tools">
                <a href="{{ route('admin.vehicles.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Add New Vehicle
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>This page is linked from the **Manage Vehicles** sidebar item. It displays all vehicles in your DFMS fleet.</p>

            {{-- Table Placeholder --}}
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>Plate No.</th>
                    <th>Make & Model</th>
                    <th>Current Driver</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>DFMS-001</td>
                    <td>Ford Transit</td>
                    <td>Jane Smith</td>
                    <td>In Use</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop
