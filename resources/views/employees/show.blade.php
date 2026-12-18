@extends('layouts.app')

@section('title', $employee->name . ' - Employee Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h1 class="h5 mb-0 fw-bold">Employee Details</h1>
                <div class="d-flex gap-2">
                    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this employee record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4 pb-4 mb-4 border-bottom">
                    @if ($employee->profile_photo_url)
                        <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="profile-photo-lg">
                    @else
                        <div class="profile-initials-lg">
                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <h2 class="h4 fw-bold mb-1">{{ $employee->name }}</h2>
                        <span class="badge bg-primary mb-2">{{ $employee->department?->name ?? 'N/A' }}</span>
                        <div class="text-muted small">{{ $employee->email }}</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Phone Number</div>
                        <div class="fw-semibold">{{ $employee->phone_number }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Gender</div>
                        <div class="fw-semibold">{{ $employee->gender }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Date of Birth</div>
                        <div class="fw-semibold">{{ $employee->date_of_birth->format('d M Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Age</div>
                        <div class="fw-semibold">{{ $employee->age }} years</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Address</div>
                        <div class="fw-semibold">{{ $employee->address }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Registered On</div>
                        <div class="text-muted small">{{ $employee->created_at?->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Last Updated</div>
                        <div class="text-muted small">{{ $employee->updated_at?->format('d M Y, h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
