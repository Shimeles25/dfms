@extends('adminlte::page')

@section('title', 'Manage Drivers')

@section('content_header')
    <h1><i class="fas fa-list-alt"></i> Manage Drivers</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">List of all Drivers</h3>
            <div class="card-tools">
                <a href="{{ route('admin.drivers.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Add New Driver
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>This page is linked from the **Manage Drivers** sidebar item. You can integrate a data table here.</p>
            {{-- Table Placeholder --}}
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>License No.</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>Jane Smith</td>
                    <td>A123B456C789</td>
                    <td>Active</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Jane Smith</td>
                    <td>A123B456C789</td>
                    <td>Active</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Jane Smith</td>
                    <td>A123B456C789</td>
                    <td>Active</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Jane Smith</td>
                    <td>A123B456C789</td>
                    <td>Active</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Jane Smith</td>
                    <td>A123B456C789</td>
                    <td>Active</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@stop
