<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_admin_can_create_view_edit_and_delete_department(): void
    {
        $this->actingAs($this->admin)
            ->post(route('departments.store'), [
                'name' => 'Legal',
                'description' => 'Compliance and contracts.',
            ])
            ->assertRedirect(route('departments.index'));

        $department = Department::where('name', 'Legal')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('departments.index'))
            ->assertOk()
            ->assertSee('Legal');

        $this->actingAs($this->admin)
            ->put(route('departments.update', $department), [
                'name' => 'Legal & Compliance',
                'description' => 'Updated description.',
            ])
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'name' => 'Legal & Compliance']);

        $this->actingAs($this->admin)
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'));

        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    public function test_department_name_must_be_unique(): void
    {
        Department::create(['name' => 'Engineering']);

        $this->actingAs($this->admin)
            ->from(route('departments.create'))
            ->post(route('departments.store'), ['name' => 'Engineering'])
            ->assertRedirect(route('departments.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_department_with_employees_cannot_be_deleted(): void
    {
        $department = Department::create(['name' => 'Engineering']);

        Employee::create([
            'department_id' => $department->id,
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone_number' => '+91 9999999999',
            'date_of_birth' => '1995-05-10',
            'gender' => 'Female',
            'address' => '123 Main St',
        ]);

        $this->actingAs($this->admin)
            ->delete(route('departments.destroy', $department))
            ->assertRedirect(route('departments.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('departments', ['id' => $department->id]);
    }
}
