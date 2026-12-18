<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QaEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['is_admin' => true]);
    }

    public function test_all_crud_and_media_endpoints_require_authentication(): void
    {
        $department = Department::create(['name' => 'QA Dept']);
        $employee = Employee::create([
            'department_id' => $department->id,
            'name' => 'Sample Employee',
            'email' => 'sample@example.com',
            'phone_number' => '+91 9000000000',
            'date_of_birth' => '1995-01-01',
            'gender' => 'Male',
            'address' => 'Test Address',
        ]);

        $this->get(route('employees.show', $employee))->assertRedirect(route('login'));
        $this->get(route('employees.edit', $employee))->assertRedirect(route('login'));
        $this->post(route('employees.store'), [])->assertRedirect(route('login'));
        $this->put(route('employees.update', $employee), [])->assertRedirect(route('login'));
        $this->delete(route('employees.destroy', $employee))->assertRedirect(route('login'));

        $this->get(route('departments.edit', $department))->assertRedirect(route('login'));
        $this->post(route('departments.store'), [])->assertRedirect(route('login'));
        $this->put(route('departments.update', $department), [])->assertRedirect(route('login'));
        $this->delete(route('departments.destroy', $department))->assertRedirect(route('login'));

        $this->get('/media/employees/test.jpg')->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_non_admin_visiting_login_does_not_redirect_loop_and_is_logged_out(): void
    {
        $nonAdmin = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($nonAdmin)->get(route('login'));

        $response->assertOk()->assertSee('Admin Login');
        $this->assertGuest();
    }

    public function test_authenticated_admin_visiting_login_redirects_to_employees(): void
    {
        $this->actingAs($this->admin)
            ->get(route('login'))
            ->assertRedirect(route('employees.index'));
    }

    public function test_non_admin_is_forbidden_across_department_and_media_routes(): void
    {
        $nonAdmin = User::factory()->create(['is_admin' => false]);
        $department = Department::create(['name' => 'Ops']);

        $this->actingAs($nonAdmin)->get(route('departments.index'))->assertForbidden();
        $this->actingAs($nonAdmin)->post(route('departments.store'), ['name' => 'Hack'])->assertForbidden();
        $this->actingAs($nonAdmin)->delete(route('departments.destroy', $department))->assertForbidden();
        $this->actingAs($nonAdmin)->get('/media/employees/avatar.jpg')->assertForbidden();
    }

    public function test_employee_update_preserves_photo_and_allows_same_email_but_blocks_duplicate_email(): void
    {
        Storage::fake('public');
        $dept = Department::create(['name' => 'Engineering']);

        $photo = UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg');
        $this->actingAs($this->admin)->post(route('employees.store'), [
            'department_id' => $dept->id,
            'name' => 'First User',
            'email' => 'first@example.com',
            'phone_number' => '+91 9111111111',
            'date_of_birth' => '1993-05-15',
            'gender' => 'Male',
            'address' => 'Address 1',
            'profile_photo' => $photo,
        ])->assertRedirect(route('employees.index'));

        $first = Employee::where('email', 'first@example.com')->firstOrFail();
        $savedPhoto = $first->profile_photo;

        Employee::create([
            'department_id' => $dept->id,
            'name' => 'Second User',
            'email' => 'second@example.com',
            'phone_number' => '+91 9222222222',
            'date_of_birth' => '1994-06-20',
            'gender' => 'Female',
            'address' => 'Address 2',
        ]);

        // Updating with same email and no new photo preserves existing photo
        $this->actingAs($this->admin)->put(route('employees.update', $first), [
            'department_id' => $dept->id,
            'name' => 'First User Edited',
            'email' => 'first@example.com',
            'phone_number' => '+91 9111111111',
            'date_of_birth' => '1993-05-15',
            'gender' => 'Male',
            'address' => 'Address 1 Updated',
        ])->assertRedirect(route('employees.index'));

        $first->refresh();
        $this->assertSame('First User Edited', $first->name);
        $this->assertSame($savedPhoto, $first->profile_photo);
        Storage::disk('public')->assertExists($savedPhoto);

        // Changing email to second@example.com must fail validation
        $this->actingAs($this->admin)
            ->from(route('employees.edit', $first))
            ->put(route('employees.update', $first), [
                'department_id' => $dept->id,
                'name' => 'First User Edited',
                'email' => 'second@example.com',
                'phone_number' => '+91 9111111111',
                'date_of_birth' => '1993-05-15',
                'gender' => 'Male',
                'address' => 'Address 1 Updated',
            ])
            ->assertRedirect(route('employees.edit', $first))
            ->assertSessionHasErrors('email');

        // Checking remove_photo deletes stored photo and clears column
        $this->actingAs($this->admin)->put(route('employees.update', $first), [
            'department_id' => $dept->id,
            'name' => 'First User Edited',
            'email' => 'first@example.com',
            'phone_number' => '+91 9111111111',
            'date_of_birth' => '1993-05-15',
            'gender' => 'Male',
            'address' => 'Address 1 Updated',
            'remove_photo' => '1',
        ])->assertRedirect(route('employees.index'));

        $first->refresh();
        $this->assertNull($first->profile_photo);
        Storage::disk('public')->assertMissing($savedPhoto);
    }

    public function test_photo_validation_rejects_non_image_and_oversized_files(): void
    {
        $dept = Department::create(['name' => 'Engineering']);

        $pdf = UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf');
        $this->actingAs($this->admin)
            ->from(route('employees.create'))
            ->post(route('employees.store'), [
                'department_id' => $dept->id,
                'name' => 'Test',
                'email' => 'pdf@example.com',
                'phone_number' => '+91 9876543210',
                'date_of_birth' => '1995-01-01',
                'gender' => 'Male',
                'address' => 'Address',
                'profile_photo' => $pdf,
            ])
            ->assertSessionHasErrors('profile_photo');

        $huge = UploadedFile::fake()->create('huge.jpg', 2500, 'image/jpeg');
        $this->actingAs($this->admin)
            ->from(route('employees.create'))
            ->post(route('employees.store'), [
                'department_id' => $dept->id,
                'name' => 'Test',
                'email' => 'huge@example.com',
                'phone_number' => '+91 9876543210',
                'date_of_birth' => '1995-01-01',
                'gender' => 'Male',
                'address' => 'Address',
                'profile_photo' => $huge,
            ])
            ->assertSessionHasErrors('profile_photo');
    }

    public function test_dob_boundaries_and_exact_age_calculation(): void
    {
        $dept = Department::create(['name' => 'Engineering']);

        // Today's DOB must fail (before:today)
        $this->actingAs($this->admin)
            ->from(route('employees.create'))
            ->post(route('employees.store'), [
                'department_id' => $dept->id,
                'name' => 'Newborn',
                'email' => 'today@example.com',
                'phone_number' => '+91 9876543210',
                'date_of_birth' => Carbon::today()->format('Y-m-d'),
                'gender' => 'Other',
                'address' => 'Address',
            ])
            ->assertSessionHasErrors('date_of_birth');

        // Born 30 years ago tomorrow => age should still be 29
        $birthdayTomorrow = Carbon::today()->subYears(30)->addDay();
        $employee = Employee::create([
            'department_id' => $dept->id,
            'name' => 'Almost 30',
            'email' => 'almost30@example.com',
            'phone_number' => '+91 9876543210',
            'date_of_birth' => $birthdayTomorrow->format('Y-m-d'),
            'gender' => 'Male',
            'address' => 'Address',
        ]);

        $this->assertSame(29, $employee->age);
    }

    public function test_media_route_serves_valid_employee_photo_and_blocks_traversal(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('employees/sample.jpg', 'fake-jpeg-bytes');

        $this->actingAs($this->admin)
            ->get('/media/employees/sample.jpg')
            ->assertOk();

        $this->actingAs($this->admin)
            ->get('/media/../../.env')
            ->assertNotFound();

        $this->actingAs($this->admin)
            ->get('/media/other/secret.txt')
            ->assertNotFound();
    }

    public function test_search_filter_malicious_inputs_and_xss_escaping(): void
    {
        $eng = Department::create(['name' => 'Engineering']);
        $hr = Department::create(['name' => 'Human Resources']);

        Employee::create([
            'department_id' => $eng->id,
            'name' => '<script>alert("xss")</script>',
            'email' => 'xss.test@example.com',
            'phone_number' => '+91 8888877777',
            'date_of_birth' => '1992-03-10',
            'gender' => 'Male',
            'address' => '123 Safe St',
        ]);

        Employee::create([
            'department_id' => $hr->id,
            'name' => 'HR Person',
            'email' => 'hr.person@example.com',
            'phone_number' => '+91 7777766666',
            'date_of_birth' => '1992-03-10',
            'gender' => 'Female',
            'address' => '456 Safe St',
        ]);

        // XSS payload is escaped in rendered HTML (never raw <script>)
        $index = $this->actingAs($this->admin)->get(route('employees.index'));
        $index->assertOk()
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);

        // Search by phone number
        $this->actingAs($this->admin)
            ->get(route('employees.index', ['search' => '8888877777']))
            ->assertOk()
            ->assertSee('xss.test@example.com')
            ->assertDontSee('hr.person@example.com');

        // Combined search + department filter
        $this->actingAs($this->admin)
            ->get(route('employees.index', ['search' => 'example.com', 'department_id' => $hr->id]))
            ->assertOk()
            ->assertSee('HR Person')
            ->assertDontSee('xss.test@example.com');

        // Non-numeric department_id & SQL injection string & high page number do not crash
        $this->actingAs($this->admin)
            ->get(route('employees.index', [
                'search' => "' OR 1=1 --",
                'department_id' => 'abc',
                'page' => 999,
            ]))
            ->assertOk()
            ->assertSee('No employees found matching your criteria.');
    }

    public function test_department_search_pagination_self_update_and_delete_after_employee_removal(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Department::create(['name' => sprintf('Department %02d', $i)]);
        }

        $page1 = $this->actingAs($this->admin)->get(route('departments.index'));
        $page1->assertOk();
        $this->assertCount(10, $page1->viewData('departments'));

        $page2 = $this->actingAs($this->admin)->get(route('departments.index', ['page' => 2]));
        $page2->assertOk();
        $this->assertCount(2, $page2->viewData('departments'));

        $dept = Department::where('name', 'Department 01')->firstOrFail();

        // Update keeping own name succeeds
        $this->actingAs($this->admin)->put(route('departments.update', $dept), [
            'name' => 'Department 01',
            'description' => 'Added description',
        ])->assertRedirect(route('departments.index'));

        // Attach and then remove employee, then delete department
        $emp = Employee::create([
            'department_id' => $dept->id,
            'name' => 'Temp Emp',
            'email' => 'temp@example.com',
            'phone_number' => '+91 9000011111',
            'date_of_birth' => '1995-01-01',
            'gender' => 'Male',
            'address' => 'Test',
        ]);

        $this->actingAs($this->admin)->delete(route('departments.destroy', $dept))
            ->assertSessionHas('error');

        $this->actingAs($this->admin)->delete(route('employees.destroy', $emp))
            ->assertRedirect(route('employees.index'));

        $this->actingAs($this->admin)->delete(route('departments.destroy', $dept))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
    }

    public function test_missing_employee_or_department_returns_404(): void
    {
        $this->actingAs($this->admin)->get('/employees/999999')->assertNotFound();
        $this->actingAs($this->admin)->get('/employees/999999/edit')->assertNotFound();
        $this->actingAs($this->admin)->get('/departments/999999/edit')->assertNotFound();
    }
}
