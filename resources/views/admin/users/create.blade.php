@extends('adminlte::page')

@section('title', 'Register New User')

@section('content_header')
    <h1><i class="fas fa-user-plus"></i> Register User</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">User Registration Form</h3>
        </div>
        <div class="card-body">
            <p>This page corresponds to the **Register User** link in your sidebar.</p>

            {{-- Placeholder Form (replace with actual form code) --}}
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="role">Assign Role</label>
                    <select name="role_id" class="form-control">
                        <option value="1">Admin</option>
                        <option value="2">Driver</option>
                        <option value="3">Manager</option>
                        <option value="2">Area Manager</option>
                        <option value="3">Region Director</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register User</button>
            </form>
            {{-- End Placeholder Form --}}
        </div>
    </div>
@stop
