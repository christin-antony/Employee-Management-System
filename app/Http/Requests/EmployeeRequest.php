<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $employee = $this->route('employee');

        return [
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('employees', 'email')->ignore($employee),
            ],
            'phone_number' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,25}$/'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1920-01-01'],
            'gender' => ['required', Rule::in(Employee::GENDERS)],
            'address' => ['required', 'string', 'max:1000'],
            'profile_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Get custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'department_id.required' => 'Please select a department.',
            'department_id.exists' => 'The selected department is invalid.',
            'phone_number.regex' => 'Phone number must be 7 to 25 characters and contain only digits, spaces, +, -, or parentheses.',
            'date_of_birth.before' => 'Date of birth must be in the past.',
            'profile_photo.mimes' => 'Profile photo must be a JPG, JPEG, PNG, or WebP file.',
            'profile_photo.max' => 'Profile photo must not exceed 2 MB.',
        ];
    }
}
