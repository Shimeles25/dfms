@extends('adminlte::page')

@section('title', 'Add Car Model')

@section('content_header')
    <h1><i class="fas fa-plus-circle"></i> Add Car Model</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">New Car Model Form</h3>
        </div>
        <div class="card-body">
            <p>Define a new standardized car make and model for your fleet.</p>

            <form action="{{ route('admin.VehicleModels.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="make">Manufacturer / Make</label>
                    <input type="text" name="make" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="model">Model Name</label>
                    <input type="text" name="model" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="year">Year (e.g., 2023)</label>
                    <input type="number" name="year" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Save Car Model</button>
            </form>
        </div>
    </div>
@stop
