<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_employee_registration_form_populates_departments_from_database(): void
    {
        Department::create(['name' => 'Product Design']);
        Department::create(['name' => 'Security']);

        $this->actingAs($this->admin)
            ->get(route('employees.create'))
            ->assertOk()
            ->assertSee('Product Design')
            ->assertSee('Security');
    }

    public function test_admin_can_register_view_update_and_delete_employee_with_photo(): void
    {
        Storage::fake('public');
        $deptA = Department::create(['name' => 'Engineering']);
        $deptB = Department::create(['name' => 'Finance']);

        $photo = UploadedFile::fake()->create('profile.jpg', 120, 'image/jpeg');
        $dob = Carbon::now()->subYears(30)->subDays(10)->format('Y-m-d');

        $this->actingAs($this->admin)
            ->post(route('employees.store'), [
                'department_id' => $deptA->id,
                'name' => 'Alice Tester',
                'email' => 'alice@example.com',
                'phone_number' => '+91 9876501234',
                'date_of_birth' => $dob,
                'gender' => 'Female',
                'address' => '100 Tech Park',
                'profile_photo' => $photo,
            ])
            ->assertRedirect(route('employees.index'));

        $employee = Employee::where('email', 'alice@example.com')->firstOrFail();
        $this->assertNotNull($employee->profile_photo);
        Storage::disk('public')->assertExists($employee->profile_photo);
        $this->assertSame(30, $employee->age);

        // Index displays Name, Phone Number, Age, Date of Birth, Department Name
        $this->actingAs($this->admin)
            ->get(route('employees.index'))
            ->assertOk()
            ->assertSee('Alice Tester')
            ->assertSee('+91 9876501234')
            ->assertSee('30 yrs')
            ->assertSee(Carbon::parse($dob)->format('d M Y'))
            ->assertSee('Engineering');

        // Show page
        $this->actingAs($this->admin)
            ->get(route('employees.show', $employee))
            ->assertOk()
            ->assertSee('Alice Tester')
            ->assertSee('100 Tech Park')
            ->assertSee('30 years');

        // Update with a new photo replaces old photo
        $oldPhoto = $employee->profile_photo;
        $newPhoto = UploadedFile::fake()->create('updated.png', 150, 'image/png');

        $this->actingAs($this->admin)
            ->put(route('employees.update', $employee), [
                'department_id' => $deptB->id,
                'name' => 'Alice Updated',
                'email' => 'alice@example.com',
                'phone_number' => '+91 9876509999',
                'date_of_birth' => $dob,
                'gender' => 'Female',
                'address' => '200 Finance Tower',
                'profile_photo' => $newPhoto,
            ])
            ->assertRedirect(route('employees.index'));

        $employee->refresh();
        $this->assertSame('Alice Updated', $employee->name);
        $this->assertSame($deptB->id, $employee->department_id);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($employee->profile_photo);

        // Delete removes record and photo
        $currentPhoto = $employee->profile_photo;
        $this->actingAs($this->admin)
            ->delete(route('employees.destroy', $employee))
            ->assertRedirect(route('employees.index'));

        $this->assertDatabaseMissing('employees', ['id' => $employee->id]);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_employee_search_and_pagination_work_with_seeded_data(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        // 15 seeded employees -> page 1 has 10, page 2 has 5
        $page1 = $this->actingAs($admin)->get(route('employees.index'));
        $page1->assertOk();
        $this->assertCount(10, $page1->viewData('employees'));

        $page2 = $this->actingAs($admin)->get(route('employees.index', ['page' => 2]));
        $page2->assertOk();
        $this->assertCount(5, $page2->viewData('employees'));

        // Search by employee name (case-insensitive)
        $searchByName = $this->actingAs($admin)->get(route('employees.index', ['search' => 'aarav']));
        $searchByName->assertOk()->assertSee('Aarav Sharma')->assertDontSee('Priya Nair');

        // Search by department name
        $searchByDept = $this->actingAs($admin)->get(route('employees.index', ['search' => 'finance']));
        $searchByDept->assertOk()->assertSee('Rohan Verma')->assertDontSee('Aarav Sharma');
    }

    public function test_employee_validation_rejects_invalid_data(): void
    {
        $this->actingAs($this->admin)
            ->from(route('employees.create'))
            ->post(route('employees.store'), [
                'department_id' => 9999,
                'name' => '',
                'email' => 'not-an-email',
                'phone_number' => 'abc',
                'date_of_birth' => Carbon::tomorrow()->format('Y-m-d'),
                'gender' => 'InvalidGender',
                'address' => '',
            ])
            ->assertRedirect(route('employees.create'))
            ->assertSessionHasErrors([
                'department_id',
                'name',
                'email',
                'phone_number',
                'date_of_birth',
                'gender',
                'address',
            ]);
    }
}
