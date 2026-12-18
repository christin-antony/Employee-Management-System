@extends('layouts.app')

@section('title', 'Employees - Employee Management System')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0 fw-bold">
            Employees
            <span class="badge bg-primary fs-6 align-middle ms-1">{{ $employees->total() }}</span>
        </h1>
        <p class="text-muted small mb-0">Manage employee records, search, and filter by department</p>
    </div>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">+ Register Employee</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('employees.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Search by name, email, phone, or department..."
                >
            </div>
            <div class="col-md-3">
                <select name="department_id" class="form-select">
                    <option value="">All Departments</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}" {{ (string) $departmentId === (string) $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Search</button>
                @if ($search !== '' || $departmentId)
                    <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Phone Number</th>
                    <th>Age</th>
                    <th>Date of Birth</th>
                    <th>Department Name</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($employee->profile_photo_url)
                                    <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="avatar-thumb">
                                @else
                                    <span class="avatar-initials">
                                        {{ strtoupper(substr($employee->name, 0, 1)) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ $employee->name }}</div>
                                    <div class="text-muted small">{{ $employee->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $employee->phone_number }}</td>
                        <td>{{ $employee->age }} yrs</td>
                        <td>{{ $employee->date_of_birth->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $employee->department?->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-secondary">View</a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Delete employee ' . $employee->name . '?') }});">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            No employees found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($employees->total() > 0)
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} of {{ $employees->total() }} employees
            </div>
            <div>
                {{ $employees->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
