<?php

namespace Tests\Feature;

use App\Models\AcademicClass;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Cloudinary\Api\ApiResponse;
use Cloudinary\Api\Upload\UploadApi;
use Cloudinary\Cloudinary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Tests\TestCase;

class AssignmentSubmissionAndMarksValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $teacherUser;
    private User $studentUser;
    private AcademicClass $ownClass;
    private AcademicClass $otherClass;
    private Student $student;
    private Student $secondStudent;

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
            'email' => 'admin.marks@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $this->teacherUser = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher.marks@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'teacher',
            'status' => 'approved',
            'is_active' => true,
        ]);
        Teacher::create([
            'user_id' => $this->teacherUser->id,
            'subject' => 'Physics',
            'phone' => '9876543210',
        ]);

        $this->ownClass = AcademicClass::create([
            'name' => 'Class 10-A',
            'teacher_id' => $this->teacherUser->id,
        ]);
        $this->ownClass->teachers()->attach($this->teacherUser->id);

        $this->otherClass = AcademicClass::create([
            'name' => 'Class 12-B',
            'teacher_id' => null,
        ]);

        $this->studentUser = User::create([
            'name' => 'Student One',
            'email' => 'student1@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'status' => 'approved',
            'is_active' => true,
        ]);
        $this->student = Student::create([
            'user_id' => $this->studentUser->id,
            'class_id' => $this->ownClass->id,
            'roll_number' => '10A-001',
            'parent_name' => 'Parent One',
            'parent_phone' => '9123456789',
            'address' => 'Varanasi',
            'admission_date' => '2026-04-01',
        ]);

        $studentUser2 = User::create([
            'name' => 'Student Two',
            'email' => 'student2@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'status' => 'approved',
            'is_active' => true,
        ]);
        $this->secondStudent = Student::create([
            'user_id' => $studentUser2->id,
            'class_id' => $this->ownClass->id,
            'roll_number' => '10A-002',
            'parent_name' => 'Parent Two',
            'parent_phone' => '9123456788',
            'address' => 'Varanasi',
            'admission_date' => '2026-04-01',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function mockCloudinaryNeverCalled(): void
    {
        $cloudinary = Mockery::mock(Cloudinary::class);
        $cloudinary->shouldNotReceive('uploadApi');
        $this->app->instance(Cloudinary::class, $cloudinary);
    }

    private function mockCloudinaryUploadOnce(string $url = 'https://res.cloudinary.com/demo/raw/upload/submissions/file.pdf'): void
    {
        $uploadApi = Mockery::mock(UploadApi::class);
        $uploadApi->shouldReceive('upload')
            ->once()
            ->andReturn(new ApiResponse(['secure_url' => $url], []));

        $cloudinary = Mockery::mock(Cloudinary::class);
        $cloudinary->shouldReceive('uploadApi')->once()->andReturn($uploadApi);
        $this->app->instance(Cloudinary::class, $cloudinary);
    }

    private function makeFakePdf(): UploadedFile
    {
        return UploadedFile::fake()->create('homework.pdf', 100, 'application/pdf');
    }

    public function test_student_cannot_submit_assignment_of_another_class_and_cloudinary_is_not_called(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 30, 12, 0, 0, 'Asia/Kolkata'));
        $this->mockCloudinaryNeverCalled();

        $otherAssignment = Assignment::create([
            'class_id' => $this->otherClass->id,
            'teacher_id' => $this->teacherUser->id,
            'created_by' => $this->teacherUser->id,
            'title' => 'Other Class Homework',
            'due_date' => '2026-12-31',
        ]);

        $this->actingAs($this->studentUser)
            ->post(route('student.assignments.upload'), [
                'assignment_id' => $otherAssignment->id,
                'file' => $this->makeFakePdf(),
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('assignment_submissions', 0);
    }

    public function test_student_can_submit_own_class_assignment_the_day_before_due_date(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 30, 18, 0, 0, 'Asia/Kolkata'));
        $this->mockCloudinaryUploadOnce('https://res.cloudinary.com/demo/raw/upload/submissions/day_before.pdf');

        $assignment = Assignment::create([
            'class_id' => $this->ownClass->id,
            'teacher_id' => $this->teacherUser->id,
            'created_by' => $this->teacherUser->id,
            'title' => 'Own Class Homework',
            'due_date' => '2026-12-31',
        ]);

        $this->actingAs($this->studentUser)
            ->get(route('student.assignments'))
            ->assertOk()
            ->assertSee('Submit Assignment')
            ->assertDontSee('Deadline Passed - Submission Closed')
            ->assertDontSee('Overdue');

        $this->actingAs($this->studentUser)
            ->post(route('student.assignments.upload'), [
                'assignment_id' => $assignment->id,
                'file' => $this->makeFakePdf(),
            ])
            ->assertRedirect(route('student.assignments'));

        $this->assertDatabaseHas('assignment_submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $this->student->id,
            'status' => 'submitted',
            'file_path' => 'https://res.cloudinary.com/demo/raw/upload/submissions/day_before.pdf',
        ]);
    }

    public function test_student_can_submit_until_235959_ist_on_due_date_and_status_is_submitted(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 31, 23, 59, 59, 'Asia/Kolkata'));
        $this->mockCloudinaryUploadOnce('https://res.cloudinary.com/demo/raw/upload/submissions/on_due_date.pdf');

        $assignment = Assignment::create([
            'class_id' => $this->ownClass->id,
            'teacher_id' => $this->teacherUser->id,
            'created_by' => $this->teacherUser->id,
            'title' => 'Due Today Homework',
            'due_date' => '2026-12-31',
        ]);

        $this->actingAs($this->studentUser)
            ->get(route('student.assignments'))
            ->assertOk()
            ->assertSee('Submit Assignment')
            ->assertDontSee('Deadline Passed - Submission Closed')
            ->assertDontSee('Overdue');

        $this->actingAs($this->studentUser)
            ->post(route('student.assignments.upload'), [
                'assignment_id' => $assignment->id,
                'file' => $this->makeFakePdf(),
            ])
            ->assertRedirect(route('student.assignments'));

        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $this->student->id)
            ->first();

        $this->assertNotNull($submission);
        $this->assertSame('submitted', $submission->status);
    }

    public function test_student_submission_is_blocked_after_235959_ist_on_due_date(): void
    {
        Carbon::setTestNow(Carbon::create(2027, 1, 1, 0, 0, 0, 'Asia/Kolkata'));
        $this->mockCloudinaryNeverCalled();

        $assignment = Assignment::create([
            'class_id' => $this->ownClass->id,
            'teacher_id' => $this->teacherUser->id,
            'created_by' => $this->teacherUser->id,
            'title' => 'Expired Homework',
            'due_date' => '2026-12-31',
        ]);

        $this->actingAs($this->studentUser)
            ->get(route('student.assignments'))
            ->assertOk()
            ->assertSee('Overdue')
            ->assertSee('Deadline Passed - Submission Closed')
            ->assertDontSee('Submit Assignment');

        $this->actingAs($this->studentUser)
            ->post(route('student.assignments.upload'), [
                'assignment_id' => $assignment->id,
                'file' => $this->makeFakePdf(),
            ])
            ->assertSessionHasErrors(['file' => 'Assignment deadline has passed.']);

        $this->assertDatabaseCount('assignment_submissions', 0);
    }

    public function test_admin_save_marks_validates_range_preserves_old_input_and_handles_absent_and_unrestricted_classes(): void
    {
        $this->actingAs($this->adminUser);

        $marksPageUrl = route('admin.marks', [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
        ]);

        // Below 0 (-1)
        $negResp = $this->from($marksPageUrl)->post(route('admin.saveMarks'), [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [
                $this->student->id => ['marks_obtained' => -1, 'remarks' => 'Typed negative'],
                $this->secondStudent->id => ['marks_obtained' => 50, 'remarks' => 'Valid row'],
            ],
        ]);
        $negResp->assertRedirect($marksPageUrl)
            ->assertSessionHasErrors(["marks.{$this->student->id}.marks_obtained"]);

        $this->followingRedirects()
            ->from($marksPageUrl)
            ->post(route('admin.saveMarks'), [
                'class_id' => $this->ownClass->id,
                'exam_type' => 'Weekly Assessment',
                'subject' => 'Physics',
                'topic' => 'Optics',
                'date' => '2026-12-31',
                'total_marks' => 100,
                'marks' => [
                    $this->student->id => ['marks_obtained' => -1, 'remarks' => 'Typed negative'],
                    $this->secondStudent->id => ['marks_obtained' => 50, 'remarks' => 'Valid row'],
                ],
            ])
            ->assertOk()
            ->assertSee('Marks obtained cannot be less than 0.')
            ->assertSee('value="-1"', false)
            ->assertSee('value="Typed negative"', false);

        // Above total_marks (101 > 100)
        $this->followingRedirects()
            ->from($marksPageUrl)
            ->post(route('admin.saveMarks'), [
                'class_id' => $this->ownClass->id,
                'exam_type' => 'Weekly Assessment',
                'subject' => 'Physics',
                'topic' => 'Optics',
                'date' => '2026-12-31',
                'total_marks' => 100,
                'marks' => [
                    $this->student->id => ['marks_obtained' => 101, 'remarks' => 'Too high'],
                ],
            ])
            ->assertOk()
            ->assertSee('Marks obtained cannot exceed total marks (100).')
            ->assertSee('value="101"', false)
            ->assertSee('value="Too high"', false);

        $this->assertDatabaseCount('marks', 0);

        // Boundary 0, boundary total_marks (100), and absent student
        $this->post(route('admin.saveMarks'), [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [
                $this->student->id => ['marks_obtained' => 0, 'remarks' => 'Zero score'],
                $this->secondStudent->id => ['absent' => 'on', 'remarks' => 'Absent today'],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('marks', [
            'student_id' => $this->student->id,
            'marks_obtained' => 0,
            'total_marks' => 100,
        ]);
        $this->assertDatabaseHas('marks', [
            'student_id' => $this->secondStudent->id,
            'marks_obtained' => 0,
            'total_marks' => 100,
        ]);

        // Exact total_marks = 100
        $this->post(route('admin.saveMarks'), [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [
                $this->student->id => ['marks_obtained' => 100],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('marks', [
            'student_id' => $this->student->id,
            'marks_obtained' => 100,
        ]);

        // Admin still has unrestricted access to otherClass (no teacher assigned)
        $otherStudentUser = User::create([
            'name' => 'Other Class Student',
            'email' => 'other.student@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'status' => 'approved',
            'is_active' => true,
        ]);
        $otherStudent = Student::create([
            'user_id' => $otherStudentUser->id,
            'class_id' => $this->otherClass->id,
            'roll_number' => '12B-001',
            'parent_name' => 'Other Parent',
            'parent_phone' => '9123456700',
            'address' => 'Varanasi',
            'admission_date' => '2026-04-01',
        ]);

        $this->post(route('admin.saveMarks'), [
            'class_id' => $this->otherClass->id,
            'exam_type' => 'Mock Test',
            'subject' => 'Math',
            'topic' => 'Algebra',
            'date' => '2026-12-31',
            'total_marks' => 50,
            'marks' => [
                $otherStudent->id => ['marks_obtained' => 50],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('marks', [
            'student_id' => $otherStudent->id,
            'marks_obtained' => 50,
            'total_marks' => 50,
        ]);
    }

    public function test_teacher_marks_shows_same_validation_errors_preserves_old_input_and_saves_valid_and_absent(): void
    {
        $this->actingAs($this->teacherUser);

        $teacherMarksUrl = route('teacher.marks', [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Waves',
            'date' => '2026-12-31',
            'total_marks' => 100,
        ]);

        // Below 0 (-1)
        $this->followingRedirects()
            ->from($teacherMarksUrl)
            ->post(route('teacher.saveMarks'), [
                'class_id' => $this->ownClass->id,
                'exam_type' => 'Weekly Assessment',
                'subject' => 'Physics',
                'topic' => 'Waves',
                'date' => '2026-12-31',
                'total_marks' => 100,
                'marks' => [
                    $this->student->id => ['marks_obtained' => -1, 'remarks' => 'Teacher neg'],
                ],
            ])
            ->assertOk()
            ->assertSee('Marks obtained cannot be less than 0.')
            ->assertSee('value="-1"', false)
            ->assertSee('value="Teacher neg"', false);

        // Above total (105 > 100)
        $this->followingRedirects()
            ->from($teacherMarksUrl)
            ->post(route('teacher.saveMarks'), [
                'class_id' => $this->ownClass->id,
                'exam_type' => 'Weekly Assessment',
                'subject' => 'Physics',
                'topic' => 'Waves',
                'date' => '2026-12-31',
                'total_marks' => 100,
                'marks' => [
                    $this->student->id => ['marks_obtained' => 105, 'remarks' => 'Teacher high'],
                ],
            ])
            ->assertOk()
            ->assertSee('Marks obtained cannot exceed total marks (100).')
            ->assertSee('value="105"', false)
            ->assertSee('value="Teacher high"', false);

        $this->assertDatabaseCount('marks', 0);

        // Valid 0, 100, and absent
        $this->post(route('teacher.saveMarks'), [
            'class_id' => $this->ownClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Waves',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [
                $this->student->id => ['marks_obtained' => 100],
                $this->secondStudent->id => ['absent' => 'on'],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('marks', [
            'student_id' => $this->student->id,
            'marks_obtained' => 100,
        ]);
        $this->assertDatabaseHas('marks', [
            'student_id' => $this->secondStudent->id,
            'marks_obtained' => 0,
        ]);
    }
}
