@extends('adminlte::page')

@section('title', 'System Users List')

@section('content_header')
    <h1><i class="fas fa-users-cog"></i> Users List</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">All Registered Users</h3>
            <div class="card-tools">
                <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Register New User
                </a>
            </div>
        </div>
        <div class="card-body">
            <p>This page is linked from the **Users List** in the sidebar. This is where you would integrate a Datatable to show user records.</p>
            {{-- Example Table Placeholder --}}
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>John Doe</td>
                    <td>john@example.com</td>
                    <td>Admin</td>
                    <td><a href="#" class="btn btn-xs btn-default"><i class="fas fa-edit"></i></a></td>
                </tr>
                </tbody>
            </table>
            {{-- End Example Table Placeholder --}}
        </div>
    </div>
@stop
