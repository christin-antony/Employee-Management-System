<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Seed initial departments.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'description' => 'Software development, architecture, QA, and infrastructure.',
            ],
            [
                'name' => 'Human Resources',
                'description' => 'Recruitment, onboarding, employee relations, and payroll.',
            ],
            [
                'name' => 'Finance',
                'description' => 'Accounting, budgeting, auditing, and financial planning.',
            ],
            [
                'name' => 'Marketing',
                'description' => 'Brand strategy, digital campaigns, and customer acquisition.',
            ],
            [
                'name' => 'Operations',
                'description' => 'Day-to-day business logistics, facilities, and vendor management.',
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['name' => $department['name']],
                ['description' => $department['description']]
            );
        }
    }
}
