@extends('adminlte::page')

@section('title', 'User Roles & Permissions')

@section('content_header')
    <h1><i class="fas fa-user-tag"></i> User Roles</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Manage System Roles</h3>
            <div class="card-tools">
                {{-- Placeholder button to add a new role --}}
                <a href="#" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add New Role
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>This page is linked from the **User Roles** item in the sidebar.</p>
            <p>Here you would manage user roles (e.g., Admin, Manager, Driver) and their corresponding permissions.</p>

            {{-- Example Roles Table Placeholder --}}
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Role Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>Admin</td>
                    <td>Full access to all system features.</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-eye"></i> View Permissions</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Driver</td>
                    <td>Limited access to driver-specific routes and data.</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-eye"></i> View Permissions</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Branch manager</td>
                    <td>Full access to all system features.</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-eye"></i> View Permissions</a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>HR & OPM</td>
                    <td>Limited access to driver-specific routes and data.</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-eye"></i> View Permissions</a></td>
                </tr>
                </tbody>
            </table>
            {{-- End Table Placeholder --}}
        </div>
    </div>
@stop

{{-- Optional scripts and styles --}}
@section('css')
    {{-- <link rel="stylesheet" href="/css/admin_custom.css"> --}}
@stop

@section('js')
    {{-- <script> console.log('Hi!'); </script> --}}
@stop
