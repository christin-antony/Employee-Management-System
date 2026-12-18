<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Seed sample employees across existing departments.
     */
    public function run(): void
    {
        $departments = Department::pluck('id', 'name');

        $employees = [
            ['name' => 'Aarav Sharma', 'email' => 'aarav.sharma@example.com', 'phone_number' => '+91 9876543210', 'date_of_birth' => '1992-04-12', 'gender' => 'Male', 'address' => '42 MG Road, Bengaluru, Karnataka', 'department' => 'Engineering'],
            ['name' => 'Priya Nair', 'email' => 'priya.nair@example.com', 'phone_number' => '+91 9876543211', 'date_of_birth' => '1994-08-23', 'gender' => 'Female', 'address' => '18 Marine Drive, Kochi, Kerala', 'department' => 'Engineering'],
            ['name' => 'Rohan Verma', 'email' => 'rohan.verma@example.com', 'phone_number' => '+91 9876543212', 'date_of_birth' => '1989-11-05', 'gender' => 'Male', 'address' => '7 Park Street, Kolkata, West Bengal', 'department' => 'Finance'],
            ['name' => 'Ananya Iyer', 'email' => 'ananya.iyer@example.com', 'phone_number' => '+91 9876543213', 'date_of_birth' => '1996-01-19', 'gender' => 'Female', 'address' => '25 Anna Salai, Chennai, Tamil Nadu', 'department' => 'Human Resources'],
            ['name' => 'Vikram Patel', 'email' => 'vikram.patel@example.com', 'phone_number' => '+91 9876543214', 'date_of_birth' => '1991-07-30', 'gender' => 'Male', 'address' => '91 CG Road, Ahmedabad, Gujarat', 'department' => 'Operations'],
            ['name' => 'Meera Joshi', 'email' => 'meera.joshi@example.com', 'phone_number' => '+91 9876543215', 'date_of_birth' => '1995-03-14', 'gender' => 'Female', 'address' => '11 FC Road, Pune, Maharashtra', 'department' => 'Marketing'],
            ['name' => 'Karthik Reddy', 'email' => 'karthik.reddy@example.com', 'phone_number' => '+91 9876543216', 'date_of_birth' => '1990-09-27', 'gender' => 'Male', 'address' => '64 Jubilee Hills, Hyderabad, Telangana', 'department' => 'Engineering'],
            ['name' => 'Sneha Kulkarni', 'email' => 'sneha.kulkarni@example.com', 'phone_number' => '+91 9876543217', 'date_of_birth' => '1997-12-08', 'gender' => 'Female', 'address' => '33 Bandra West, Mumbai, Maharashtra', 'department' => 'Marketing'],
            ['name' => 'Arjun Menon', 'email' => 'arjun.menon@example.com', 'phone_number' => '+91 9876543218', 'date_of_birth' => '1988-02-17', 'gender' => 'Male', 'address' => '52 Connaught Place, New Delhi', 'department' => 'Finance'],
            ['name' => 'Divya Krishnan', 'email' => 'divya.krishnan@example.com', 'phone_number' => '+91 9876543219', 'date_of_birth' => '1993-06-21', 'gender' => 'Female', 'address' => '15 Indiranagar, Bengaluru, Karnataka', 'department' => 'Human Resources'],
            ['name' => 'Siddharth Rao', 'email' => 'siddharth.rao@example.com', 'phone_number' => '+91 9876543220', 'date_of_birth' => '1998-10-03', 'gender' => 'Male', 'address' => '88 Banjara Hills, Hyderabad, Telangana', 'department' => 'Engineering'],
            ['name' => 'Neha Gupta', 'email' => 'neha.gupta@example.com', 'phone_number' => '+91 9876543221', 'date_of_birth' => '1995-05-29', 'gender' => 'Female', 'address' => '19 Sector 18, Noida, Uttar Pradesh', 'department' => 'Operations'],
            ['name' => 'Rahul Deshmukh', 'email' => 'rahul.deshmukh@example.com', 'phone_number' => '+91 9876543222', 'date_of_birth' => '1992-08-11', 'gender' => 'Male', 'address' => '45 Civil Lines, Nagpur, Maharashtra', 'department' => 'Finance'],
            ['name' => 'Kavya Subramanian', 'email' => 'kavya.subramanian@example.com', 'phone_number' => '+91 9876543223', 'date_of_birth' => '1999-04-06', 'gender' => 'Female', 'address' => '29 Adyar, Chennai, Tamil Nadu', 'department' => 'Marketing'],
            ['name' => 'Aditya Bhat', 'email' => 'aditya.bhat@example.com', 'phone_number' => '+91 9876543224', 'date_of_birth' => '1994-11-15', 'gender' => 'Other', 'address' => '10 Koramangala, Bengaluru, Karnataka', 'department' => 'Operations'],
        ];

        foreach ($employees as $data) {
            $departmentId = $departments[$data['department']] ?? null;
            if (! $departmentId) {
                continue;
            }

            Employee::updateOrCreate(
                ['email' => $data['email']],
                [
                    'department_id' => $departmentId,
                    'name' => $data['name'],
                    'phone_number' => $data['phone_number'],
                    'date_of_birth' => $data['date_of_birth'],
                    'gender' => $data['gender'],
                    'address' => $data['address'],
                ]
            );
        }
    }
}
