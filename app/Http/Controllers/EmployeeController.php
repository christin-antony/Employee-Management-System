<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    /**
     * Display a searchable, paginated list of employees.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $departmentId = $request->integer('department_id') > 0
            ? $request->integer('department_id')
            : null;

        $employees = Employee::query()
            ->with('department')
            ->search($search)
            ->when($departmentId, fn ($query) => $query->where('department_id', $departmentId))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $departments = Department::orderBy('name')->get(['id', 'name']);

        return view('employees.index', compact('employees', 'departments', 'search', 'departmentId'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create(): View
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $genders = Employee::GENDERS;

        return view('employees.create', compact('departments', 'genders'));
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(EmployeeRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);

        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('employees', 'public');
        }

        Employee::create($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee registered successfully.');
    }

    /**
     * Display the specified employee record.
     */
    public function show(Employee $employee): View
    {
        $employee->load('department');

        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee): View
    {
        $departments = Department::orderBy('name')->get(['id', 'name']);
        $genders = Employee::GENDERS;

        return view('employees.edit', compact('employee', 'departments', 'genders'));
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(EmployeeRequest $request, Employee $employee): RedirectResponse
    {
        $data = $request->safe()->except(['profile_photo', 'remove_photo']);

        if ($request->hasFile('profile_photo')) {
            $this->deleteProfilePhoto($employee->profile_photo);
            $data['profile_photo'] = $request->file('profile_photo')->store('employees', 'public');
        } elseif ($request->boolean('remove_photo') && $employee->profile_photo) {
            $this->deleteProfilePhoto($employee->profile_photo);
            $data['profile_photo'] = null;
        }

        $employee->update($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified employee and clean up their profile photo.
     */
    public function destroy(Employee $employee): RedirectResponse
    {
        $this->deleteProfilePhoto($employee->profile_photo);
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }

    /**
     * Delete an employee profile photo from the public disk if it exists.
     */
    private function deleteProfilePhoto(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
