@extends('layouts.app')

@section('title', 'Departments - Employee Management System')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0 fw-bold">Departments</h1>
        <p class="text-muted small mb-0">Manage organization departments</p>
    </div>
    <a href="{{ route('departments.create') }}" class="btn btn-primary">+ Add Department</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('departments.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Search department by name..."
                >
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary">Search</button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>#</th>
                    <th>Department Name</th>
                    <th>Description</th>
                    <th>Employees</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departments as $department)
                    <tr>
                        <td>{{ ($departments->currentPage() - 1) * $departments->perPage() + $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $department->name }}</td>
                        <td class="text-muted">{{ $department->description ?: '—' }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ $department->employees_count }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('departments.destroy', $department) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this department?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No departments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($departments->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Showing {{ $departments->firstItem() }} to {{ $departments->lastItem() }} of {{ $departments->total() }} departments
            </div>
            <div>
                {{ $departments->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
