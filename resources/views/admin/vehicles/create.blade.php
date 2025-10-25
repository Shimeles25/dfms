@extends('adminlte::page')

@section('title', 'Add New Vehicle')

@section('content_header')
    <h1><i class="fas fa-plus"></i> Add Vehicle</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Vehicle Registration Form</h3>
        </div>
        <div class="card-body">
            <p>This page corresponds to the **Add Vehicle** link.</p>

            <form action="{{ route('admin.vehicles.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="make">Make & Model</label>
                    <input type="text" name="make" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="plate">License Plate Number</label>
                    <input type="text" name="plate" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="driver_id">Current Driver</label>
                    <select name="driver_id" class="form-control">
                        <option value="">(Unassigned)</option>
                        {{-- Driver options would be populated here dynamically --}}
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register Vehicle</button>
            </form>
        </div>
    </div>
@stop
