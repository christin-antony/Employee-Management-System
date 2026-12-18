@extends('layouts.app')

@section('title', 'Register Employee - Employee Management System')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0 fw-bold">Register Employee</h1>
                <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
            </div>
            <div class="card-body">
                @if ($departments->isEmpty())
                    <div class="alert alert-warning">
                        No departments exist yet. Please <a href="{{ route('departments.create') }}" class="alert-link">create a department</a> before registering an employee.
                    </div>
                @endif

                <form method="POST" action="{{ route('employees.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('employees._form')

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" {{ $departments->isEmpty() ? 'disabled' : '' }}>
                            Register Employee
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
