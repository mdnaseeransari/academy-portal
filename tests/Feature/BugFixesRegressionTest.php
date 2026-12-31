<?php

namespace Tests\Feature;

use App\Models\AcademicClass;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BugFixesRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();
        if ($connection->getDriverName() === 'sqlite') {
            $connection->getPdo()->sqliteCreateFunction('NOW', fn () => date('Y-m-d H:i:s'), 0);
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name' => 'Admin User',
            'email' => 'admin_bugfix@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
    }

    public function test_teacher_edit_with_empty_phone_returns_validation_error_and_does_not_crash(): void
    {
        $teacherUser = User::create([
            'name' => 'Teacher One',
            'email' => 'teacher_phone@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'approved',
        ]);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'subject' => 'Physics',
            'phone' => '9876543210',
        ]);

        // Verify form marks edit phone as required
        $page = $this->actingAs($this->adminUser)->get(route('admin.teachers'));
        $page->assertOk();
        $page->assertSee('id="edit_phone" required', false);

        // Empty phone fails validation cleanly instead of hitting NOT NULL DB crash
        $emptyResponse = $this->actingAs($this->adminUser)
            ->from(route('admin.teachers'))
            ->put(route('admin.teachers.update', $teacher->id), [
                'name' => 'Teacher Updated',
                'email' => 'teacher_phone@gmail.com',
                'subject' => 'Physics',
                'phone' => '',
                'qualification' => 'M.Sc',
            ]);

        $emptyResponse->assertRedirect(route('admin.teachers'));
        $emptyResponse->assertSessionHasErrors(['phone' => 'Phone number is required.']);
        $this->assertSame('9876543210', $teacher->fresh()->phone);

        // Follow redirect to verify clear error message is displayed
        $redirected = $this->actingAs($this->adminUser)
            ->followingRedirects()
            ->from(route('admin.teachers'))
            ->put(route('admin.teachers.update', $teacher->id), [
                'name' => 'Teacher Updated',
                'email' => 'teacher_phone@gmail.com',
                'subject' => 'Physics',
                'phone' => '',
            ]);
        $redirected->assertOk();
        $redirected->assertSee('Phone number is required.');

        // Valid 10-digit phone updates cleanly
        $validResponse = $this->actingAs($this->adminUser)
            ->put(route('admin.teachers.update', $teacher->id), [
                'name' => 'Teacher Updated',
                'email' => 'teacher_phone@gmail.com',
                'subject' => 'Chemistry',
                'phone' => '9123456789',
                'qualification' => 'Ph.D',
            ]);
        $validResponse->assertRedirect(route('admin.teachers'));
        $validResponse->assertSessionHasNoErrors();
        $this->assertSame('9123456789', $teacher->fresh()->phone);
        $this->assertSame('Chemistry', $teacher->fresh()->subject);
    }

    public function test_admin_classes_edit_button_safely_passes_class_name_with_apostrophe(): void
    {
        $teacherUser = User::create([
            'name' => "O'Connor Teacher",
            'email' => 'oconnor@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'approved',
        ]);
        Teacher::create([
            'user_id' => $teacherUser->id,
            'subject' => 'English',
            'phone' => '9876543210',
        ]);

        $class = AcademicClass::create([
            'name' => "Boys' Batch 10'A",
            'teacher_id' => $teacherUser->id,
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.classes'));
        $response->assertOk();

        // Must use safe data attributes with openEditModal(this) rather than inline quoted string args
        $response->assertSee('onclick="openEditModal(this)"', false);
        $response->assertSee('data-id="'.$class->id.'"', false);
        $response->assertSee('data-name="Boys&#039; Batch 10&#039;A"', false);
        $response->assertSee('data-teacher-id="'.$teacherUser->id.'"', false);
        $response->assertDontSee("openEditModal({$class->id}, 'Boys' Batch 10'A'", false);
    }

    public function test_admin_students_preselects_class_id_and_includes_class_in_view_popup(): void
    {
        $classA = AcademicClass::create(['name' => 'Class 9 Alpha']);
        $classB = AcademicClass::create(['name' => 'Class 10 Beta']);

        $studentUser = User::create([
            'name' => 'Aarav Verma',
            'email' => 'aarav@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);
        Student::create([
            'user_id' => $studentUser->id,
            'class_id' => $classB->id,
            'roll_number' => 'OC-10-001',
            'parent_name' => 'Ramesh Verma',
            'parent_phone' => '9876543210',
            'admission_date' => '2026-06-01',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.students'));
        $response->assertOk();

        // Row attributes bind actual class_id (not non-existent academic_class_id) and class name
        $response->assertSee('data-class="'.$classB->id.'"', false);
        $response->assertSee('data-class-name="Class 10 Beta"', false);
        $response->assertSee('<option value="'.$classA->id.'">Class 9 Alpha</option>', false);
        $response->assertSee('<option value="'.$classB->id.'">Class 10 Beta</option>', false);

        // View modal has view_class target and script sets it from row.dataset.className
        $response->assertSee('id="view_class"', false);
        $response->assertSee("document.getElementById('view_class').textContent = row.dataset.className;", false);
        $response->assertSee("document.getElementById('edit_class').value = row.dataset.class;", false);
    }

    public function test_teacher_students_popup_uses_marks_obtained_and_displays_zero_score_as_0_over_100(): void
    {
        $teacherUser = User::create([
            'name' => 'Math Teacher',
            'email' => 'math_teacher_popup@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'approved',
        ]);
        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'subject' => 'Mathematics',
            'phone' => '9876543210',
        ]);

        $class = AcademicClass::create(['name' => 'Class 11']);
        $teacher->classes()->attach($class->id);

        $studentUser = User::create([
            'name' => 'Zero Score Student',
            'email' => 'zero_score@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);
        $student = Student::create([
            'user_id' => $studentUser->id,
            'class_id' => $class->id,
            'roll_number' => 'OC-11-001',
        ]);

        Mark::create([
            'student_id' => $student->id,
            'subject' => 'Mathematics',
            'exam_type' => 'Weekly Test',
            'marks_obtained' => 0,
            'total_marks' => 100,
            'teacher_id' => $teacherUser->id,
            'date' => '2026-07-10',
        ]);

        Mark::create([
            'student_id' => $student->id,
            'subject' => 'Physics',
            'exam_type' => 'Weekly Test',
            'marks_obtained' => 87,
            'total_marks' => 100,
            'teacher_id' => $teacherUser->id,
            'date' => '2026-07-11',
        ]);

        $response = $this->actingAs($teacherUser)->get(route('teacher.students'));
        $response->assertOk();

        // JSON payload embedded in button click contains 0/100 and 87/100 (and not "/100")
        $response->assertSee('"score":"0\/100"', false);
        $response->assertSee('"score":"87\/100"', false);
        $response->assertDontSee('"score":"\/100"', false);
    }
}
