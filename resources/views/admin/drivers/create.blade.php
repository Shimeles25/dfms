@extends('adminlte::page')

@section('title', 'Add New Driver')

@section('content_header')
    <h1><i class="fas fa-user-plus"></i> Add Driver</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Driver Registration Form</h3>
        </div>
        <div class="card-body">
            <p>This page corresponds to the **Add Driver** link.</p>

            {{-- CRITICAL: Action points to the 'admin.drivers.store' route --}}
            <form action="{{ route('admin.drivers.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Driver Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="license">License Number</label>
                    <input type="text" name="license" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="vehicle_id">Assigned Vehicle</label>
                    <select name="vehicle_id" class="form-control">
                        <option value="">(Not yet assigned)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register Driver</button>
            </form>
        </div>
    </div>
@stop
