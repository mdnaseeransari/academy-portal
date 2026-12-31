<?php

namespace Tests\Feature;

use App\Models\AcademicClass;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Attendance;
use App\Models\ExamSchedule;
use App\Models\Mark;
use App\Models\Remark;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TeacherClassAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $assignedTeacherUser;
    private User $unassignedTeacherUser;

    private AcademicClass $classTeacherClass;
    private AcademicClass $timetableClass;
    private AcademicClass $otherClass;

    private Student $studentInClassTeacherClass;
    private Student $studentInTimetableClass;
    private Student $studentInOtherClass;

    private Assignment $assignedAssignment;
    private Assignment $otherAssignment;
    private AssignmentSubmission $assignedSubmission;
    private AssignmentSubmission $otherSubmission;
    private ExamSchedule $assignedExam;
    private ExamSchedule $otherExam;
    private Remark $assignedRemark;
    private Remark $otherRemark;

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
            'email' => 'admin@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'admin',
            'status' => 'approved',
            'is_active' => true,
        ]);

        $this->assignedTeacherUser = User::create([
            'name' => 'Assigned Teacher',
            'email' => 'assigned.teacher@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'teacher',
            'status' => 'approved',
            'is_active' => true,
        ]);
        Teacher::create([
            'user_id' => $this->assignedTeacherUser->id,
            'subject' => 'Physics',
            'phone' => '9876543210',
        ]);

        $this->unassignedTeacherUser = User::create([
            'name' => 'Unassigned Teacher',
            'email' => 'unassigned.teacher@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'teacher',
            'status' => 'approved',
            'is_active' => true,
        ]);
        Teacher::create([
            'user_id' => $this->unassignedTeacherUser->id,
            'subject' => 'Chemistry',
            'phone' => '9876543211',
        ]);

        $otherTeacherUser = User::create([
            'name' => 'Other Teacher',
            'email' => 'other.teacher@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'teacher',
            'status' => 'approved',
            'is_active' => true,
        ]);
        Teacher::create([
            'user_id' => $otherTeacherUser->id,
            'subject' => 'Mathematics',
            'phone' => '9876543212',
        ]);

        $this->classTeacherClass = AcademicClass::create([
            'name' => 'Class 10-A',
            'teacher_id' => $this->assignedTeacherUser->id,
        ]);
        $this->classTeacherClass->teachers()->attach($this->assignedTeacherUser->id);

        $this->timetableClass = AcademicClass::create([
            'name' => 'Class 11-B',
            'teacher_id' => $otherTeacherUser->id,
        ]);
        Timetable::create([
            'class_id' => $this->timetableClass->id,
            'day' => 'Monday',
            'subject' => 'Physics',
            'time_start' => '09:00',
            'time_end' => '10:00',
            'teacher_id' => $this->assignedTeacherUser->id,
        ]);

        $this->otherClass = AcademicClass::create([
            'name' => 'Class 12-C',
            'teacher_id' => $otherTeacherUser->id,
        ]);
        $this->otherClass->teachers()->attach($otherTeacherUser->id);

        $this->studentInClassTeacherClass = $this->createStudent('Student Alpha', '10A-001', $this->classTeacherClass->id);
        $this->studentInTimetableClass = $this->createStudent('Student Beta', '11B-001', $this->timetableClass->id);
        $this->studentInOtherClass = $this->createStudent('Student Gamma', '12C-001', $this->otherClass->id);

        Attendance::create([
            'student_id' => $this->studentInClassTeacherClass->id,
            'class_id' => $this->classTeacherClass->id,
            'date' => '2026-12-30',
            'period_slot' => 'Physics 09:00-10:00',
            'status' => 'present',
            'marked_by' => $this->assignedTeacherUser->id,
        ]);
        Attendance::create([
            'student_id' => $this->studentInOtherClass->id,
            'class_id' => $this->otherClass->id,
            'date' => '2026-12-30',
            'period_slot' => 'Math 10:00-11:00',
            'status' => 'present',
            'marked_by' => $otherTeacherUser->id,
        ]);

        Mark::create([
            'student_id' => $this->studentInClassTeacherClass->id,
            'subject' => 'Physics',
            'exam_type' => 'unit_test',
            'marks_obtained' => 90,
            'total_marks' => 100,
            'teacher_id' => $this->assignedTeacherUser->id,
            'date' => '2026-12-29',
            'topic' => 'Mechanics',
        ]);
        Mark::create([
            'student_id' => $this->studentInOtherClass->id,
            'subject' => 'Mathematics',
            'exam_type' => 'unit_test',
            'marks_obtained' => 88,
            'total_marks' => 100,
            'teacher_id' => $otherTeacherUser->id,
            'date' => '2026-12-29',
            'topic' => 'Calculus',
        ]);

        $this->assignedExam = ExamSchedule::create([
            'class_id' => $this->timetableClass->id,
            'created_by' => $this->assignedTeacherUser->id,
            'subject' => 'Physics',
            'topic' => 'Waves',
            'exam_type' => 'Weekly Assessment',
            'scheduled_date' => now()->addDays(5)->toDateString(),
            'total_marks' => 50,
        ]);
        $this->otherExam = ExamSchedule::create([
            'class_id' => $this->otherClass->id,
            'created_by' => $otherTeacherUser->id,
            'subject' => 'Mathematics',
            'topic' => 'Matrices',
            'exam_type' => 'Mock Test',
            'scheduled_date' => now()->addDays(5)->toDateString(),
            'total_marks' => 100,
        ]);

        $this->assignedAssignment = Assignment::create([
            'class_id' => $this->classTeacherClass->id,
            'teacher_id' => $this->assignedTeacherUser->id,
            'created_by' => $this->assignedTeacherUser->id,
            'title' => 'Assigned Class Assignment',
            'description' => 'Work problems',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);
        $this->otherAssignment = Assignment::create([
            'class_id' => $this->otherClass->id,
            'teacher_id' => $otherTeacherUser->id,
            'created_by' => $otherTeacherUser->id,
            'title' => 'Other Class Assignment',
            'description' => 'Secret problems',
            'due_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->assignedSubmission = AssignmentSubmission::create([
            'assignment_id' => $this->assignedAssignment->id,
            'student_id' => $this->studentInClassTeacherClass->id,
            'file_path' => 'https://example.test/assigned.pdf',
            'status' => 'submitted',
        ]);
        $this->otherSubmission = AssignmentSubmission::create([
            'assignment_id' => $this->otherAssignment->id,
            'student_id' => $this->studentInOtherClass->id,
            'file_path' => 'https://example.test/other.pdf',
            'status' => 'submitted',
        ]);

        $this->assignedRemark = Remark::create([
            'student_id' => $this->studentInClassTeacherClass->id,
            'teacher_id' => $this->assignedTeacherUser->id,
            'remark_text' => 'Consistent effort in physics.',
            'date' => '2026-12-30',
        ]);
        $this->otherRemark = Remark::create([
            'student_id' => $this->studentInOtherClass->id,
            'teacher_id' => $otherTeacherUser->id,
            'remark_text' => 'Needs practice in calculus.',
            'date' => '2026-12-30',
        ]);
    }

    private function createStudent(string $name, string $rollNumber, int $classId): Student
    {
        $user = User::create([
            'name' => $name,
            'email' => strtolower(str_replace(' ', '.', $name)) . '@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'student',
            'status' => 'approved',
            'is_active' => true,
        ]);

        return Student::create([
            'user_id' => $user->id,
            'class_id' => $classId,
            'roll_number' => $rollNumber,
            'parent_name' => 'Parent of ' . $name,
            'parent_phone' => '9123456789',
            'address' => 'Varanasi',
            'admission_date' => '2026-04-01',
        ]);
    }

    public function test_assigned_teacher_can_access_assigned_classes_and_dropdowns_exclude_unassigned(): void
    {
        $this->actingAs($this->assignedTeacherUser);

        $this->get(route('teacher.dashboard'))->assertOk();

        $attendanceResp = $this->get(route('teacher.attendance', [
            'class_id' => $this->timetableClass->id,
            'date' => '2026-12-30',
        ]));
        $attendanceResp->assertOk()
            ->assertSee('Class 10-A')
            ->assertSee('Class 11-B')
            ->assertDontSee('Class 12-C');

        $this->post(route('teacher.attendance.mark'), [
            'class_id' => $this->timetableClass->id,
            'date' => '2026-12-31',
            'period_slot' => 'Physics 09:00-10:00',
            'attendance' => [
                $this->studentInTimetableClass->id => ['status' => 'present'],
            ],
        ])->assertRedirect();

        $this->delete(route('teacher.attendance.delete'), [
            'class_id' => $this->classTeacherClass->id,
            'date' => '2026-12-30',
            'period_slot' => 'Physics 09:00-10:00',
        ])->assertRedirect();

        $marksResp = $this->get(route('teacher.marks', ['class_id' => $this->timetableClass->id]));
        $marksResp->assertOk()
            ->assertSee('Class 10-A')
            ->assertSee('Class 11-B')
            ->assertDontSee('Class 12-C')
            ->assertDontSee('Matrices')
            ->assertDontSee('Calculus');

        $this->post(route('teacher.saveMarks'), [
            'class_id' => $this->timetableClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Kinematics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [
                $this->studentInTimetableClass->id => ['marks_obtained' => 92, 'remarks' => 'Good'],
            ],
        ])->assertRedirect();

        $this->post(route('teacher.exams.schedule'), [
            'class_id' => $this->classTeacherClass->id,
            'subject' => 'Physics',
            'topic' => 'Optics',
            'exam_type' => 'Weekly Assessment',
            'scheduled_date' => now()->addDays(4)->toDateString(),
            'total_marks' => 50,
        ])->assertRedirect();

        $this->delete(route('teacher.exams.schedule.delete', $this->assignedExam->id))->assertRedirect();

        $assignmentsResp = $this->get(route('teacher.assignments'));
        $assignmentsResp->assertOk()
            ->assertSee('Assigned Class Assignment')
            ->assertSee('Class 10-A')
            ->assertSee('Class 11-B')
            ->assertDontSee('Other Class Assignment')
            ->assertDontSee('Class 12-C');

        $this->post(route('teacher.assignments.create'), [
            'class_id' => $this->timetableClass->id,
            'title' => 'New Physics Task',
            'description' => 'Read chapter 1',
            'due_date' => now()->addDays(3)->toDateString(),
        ])->assertRedirect();

        $this->get(route('teacher.submissions', $this->assignedAssignment->id))->assertOk();
        $this->patch(route('teacher.updateMarks', $this->assignedSubmission->id), ['grade' => 'A'])->assertRedirect();
        $this->delete(route('teacher.assignments.delete', $this->assignedAssignment->id))->assertRedirect();

        $remarksResp = $this->get(route('teacher.remarks'));
        $remarksResp->assertOk()
            ->assertSee('Student Alpha')
            ->assertSee('Student Beta')
            ->assertDontSee('Student Gamma');

        $this->post(route('teacher.remarks.add'), [
            'student_id' => $this->studentInTimetableClass->id,
            'remark_text' => 'Participating actively in lab.',
            'date' => '2026-12-31',
        ])->assertRedirect();

        $this->delete(route('teacher.remarks.delete', $this->assignedRemark->id))->assertRedirect();

        $studentsResp = $this->get(route('teacher.students'));
        $studentsResp->assertOk()
            ->assertSee('Student Alpha')
            ->assertSee('Student Beta')
            ->assertDontSee('Student Gamma')
            ->assertDontSee('Class 12-C');

        $this->get(route('teacher.students', ['class_id' => $this->timetableClass->id]))
            ->assertOk()
            ->assertSee('Student Beta')
            ->assertDontSee('Student Alpha');

        $this->get(route('teacher.timetable'))->assertOk();
    }

    public function test_assigned_teacher_gets_403_on_unassigned_classes_records_and_cross_class_students(): void
    {
        $this->actingAs($this->assignedTeacherUser);

        // Direct URL access to unassigned class
        $this->get(route('teacher.attendance', ['class_id' => $this->otherClass->id, 'date' => '2026-12-30']))->assertForbidden();
        $this->get(route('teacher.marks', ['class_id' => $this->otherClass->id]))->assertForbidden();
        $this->get(route('teacher.students', ['class_id' => $this->otherClass->id]))->assertForbidden();

        // Attendance mark/delete on unassigned class
        $this->post(route('teacher.attendance.mark'), [
            'class_id' => $this->otherClass->id,
            'date' => '2026-12-31',
            'period_slot' => 'Math 10:00-11:00',
            'attendance' => [$this->studentInOtherClass->id => ['status' => 'present']],
        ])->assertForbidden();

        // Valid assigned class_id, but student_id belongs to unassigned class
        $this->post(route('teacher.attendance.mark'), [
            'class_id' => $this->classTeacherClass->id,
            'date' => '2026-12-31',
            'period_slot' => 'Physics 09:00-10:00',
            'attendance' => [$this->studentInOtherClass->id => ['status' => 'present']],
        ])->assertForbidden();

        $this->delete(route('teacher.attendance.delete'), [
            'class_id' => $this->otherClass->id,
            'date' => '2026-12-30',
            'period_slot' => 'Math 10:00-11:00',
        ])->assertForbidden();

        // Marks save on unassigned class or cross-class student
        $this->post(route('teacher.saveMarks'), [
            'class_id' => $this->otherClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Math',
            'topic' => 'Algebra',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [$this->studentInOtherClass->id => ['marks_obtained' => 50]],
        ])->assertForbidden();

        $this->post(route('teacher.saveMarks'), [
            'class_id' => $this->classTeacherClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [$this->studentInOtherClass->id => ['marks_obtained' => 50]],
        ])->assertForbidden();

        // Exam schedule create/delete (including crafted class_id query param)
        $this->post(route('teacher.exams.schedule'), [
            'class_id' => $this->otherClass->id,
            'subject' => 'Math',
            'topic' => 'Algebra',
            'exam_type' => 'Weekly Assessment',
            'scheduled_date' => now()->addDays(2)->toDateString(),
            'total_marks' => 100,
        ])->assertForbidden();

        $this->delete(route('teacher.exams.schedule.delete', [
            'id' => $this->otherExam->id,
            'class_id' => $this->classTeacherClass->id,
        ]))->assertForbidden();

        // Assignments, submissions, grading (including crafted class_id param)
        $this->post(route('teacher.assignments.create'), [
            'class_id' => $this->otherClass->id,
            'title' => 'Unauthorized',
            'due_date' => now()->addDays(2)->toDateString(),
        ])->assertForbidden();

        $this->get(route('teacher.submissions', [
            'id' => $this->otherAssignment->id,
            'class_id' => $this->classTeacherClass->id,
        ]))->assertForbidden();

        $this->patch(route('teacher.updateMarks', $this->otherSubmission->id), [
            'class_id' => $this->classTeacherClass->id,
            'grade' => 'F',
        ])->assertForbidden();

        $this->delete(route('teacher.assignments.delete', [
            'id' => $this->otherAssignment->id,
            'class_id' => $this->classTeacherClass->id,
        ]))->assertForbidden();

        // Remarks add/delete
        $this->post(route('teacher.remarks.add'), [
            'student_id' => $this->studentInOtherClass->id,
            'remark_text' => 'Unauthorized remark attempt.',
            'date' => '2026-12-31',
        ])->assertForbidden();

        $this->delete(route('teacher.remarks.delete', [
            'id' => $this->otherRemark->id,
            'class_id' => $this->classTeacherClass->id,
        ]))->assertForbidden();
    }

    public function test_unassigned_teacher_sees_empty_pages_without_errors_and_gets_403_on_mutations(): void
    {
        $this->actingAs($this->unassignedTeacherUser);

        $this->get(route('teacher.dashboard'))->assertOk()->assertSee('No classes scheduled today.');
        $this->get(route('teacher.attendance'))->assertOk()->assertSee('No Active Class Period Detected');
        $this->get(route('teacher.marks'))->assertOk()
            ->assertSee('Select a class and exam type above to load students.')
            ->assertSee('No exams recorded yet.')
            ->assertDontSee('Class 10-A')
            ->assertDontSee('Class 12-C');
        $this->get(route('teacher.assignments'))->assertOk()
            ->assertSee('No assignments created yet.')
            ->assertDontSee('Assigned Class Assignment')
            ->assertDontSee('Other Class Assignment');
        $this->get(route('teacher.remarks'))->assertOk()
            ->assertSee('No remarks added yet.')
            ->assertDontSee('Student Alpha');
        $this->get(route('teacher.students'))->assertOk()
            ->assertSee('No students found matching your criteria.')
            ->assertDontSee('Student Alpha');
        $this->get(route('teacher.timetable'))->assertOk()->assertSee('No schedule found');

        // Direct URLs & mutations all return 403
        $this->get(route('teacher.attendance', ['class_id' => $this->classTeacherClass->id, 'date' => '2026-12-30']))->assertForbidden();
        $this->get(route('teacher.marks', ['class_id' => $this->classTeacherClass->id]))->assertForbidden();
        $this->get(route('teacher.students', ['class_id' => $this->classTeacherClass->id]))->assertForbidden();
        $this->get(route('teacher.submissions', $this->assignedAssignment->id))->assertForbidden();

        $this->post(route('teacher.attendance.mark'), [
            'class_id' => $this->classTeacherClass->id,
            'date' => '2026-12-31',
            'period_slot' => 'Physics 09:00-10:00',
            'attendance' => [$this->studentInClassTeacherClass->id => ['status' => 'present']],
        ])->assertForbidden();

        $this->post(route('teacher.saveMarks'), [
            'class_id' => $this->classTeacherClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Physics',
            'topic' => 'Optics',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [$this->studentInClassTeacherClass->id => ['marks_obtained' => 70]],
        ])->assertForbidden();

        $this->post(route('teacher.exams.schedule'), [
            'class_id' => $this->classTeacherClass->id,
            'subject' => 'Physics',
            'topic' => 'Optics',
            'exam_type' => 'Weekly Assessment',
            'scheduled_date' => now()->addDays(2)->toDateString(),
            'total_marks' => 50,
        ])->assertForbidden();

        $this->delete(route('teacher.exams.schedule.delete', $this->assignedExam->id))->assertForbidden();
        $this->post(route('teacher.assignments.create'), [
            'class_id' => $this->classTeacherClass->id,
            'title' => 'Unauthorized',
            'due_date' => now()->addDays(2)->toDateString(),
        ])->assertForbidden();
        $this->patch(route('teacher.updateMarks', $this->assignedSubmission->id), ['grade' => 'A'])->assertForbidden();
        $this->delete(route('teacher.assignments.delete', $this->assignedAssignment->id))->assertForbidden();
        $this->post(route('teacher.remarks.add'), [
            'student_id' => $this->studentInClassTeacherClass->id,
            'remark_text' => 'Unauthorized remark text.',
            'date' => '2026-12-31',
        ])->assertForbidden();
        $this->delete(route('teacher.remarks.delete', $this->assignedRemark->id))->assertForbidden();
    }

    public function test_admin_retains_unrestricted_access_across_all_classes(): void
    {
        $this->actingAs($this->adminUser);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.students'))->assertOk()
            ->assertSee('Student Alpha')
            ->assertSee('Student Beta')
            ->assertSee('Student Gamma');
        $this->get(route('admin.classes'))->assertOk()
            ->assertSee('Class 10-A')
            ->assertSee('Class 11-B')
            ->assertSee('Class 12-C');

        $this->get(route('admin.attendance', ['class_id' => $this->otherClass->id, 'date' => '2026-12-30']))->assertOk();
        $this->post(route('admin.attendance.mark'), [
            'class_id' => $this->otherClass->id,
            'date' => '2026-12-31',
            'period_slot' => 'Math 10:00-11:00',
            'attendance' => [$this->studentInOtherClass->id => ['status' => 'present']],
        ])->assertRedirect();
        $this->delete(route('admin.attendance.delete'), [
            'class_id' => $this->otherClass->id,
            'date' => '2026-12-30',
            'period_slot' => 'Math 10:00-11:00',
        ])->assertRedirect();

        $this->get(route('admin.marks', ['class_id' => $this->otherClass->id]))->assertOk();
        $this->post(route('admin.saveMarks'), [
            'class_id' => $this->otherClass->id,
            'exam_type' => 'Weekly Assessment',
            'subject' => 'Mathematics',
            'topic' => 'Calculus',
            'date' => '2026-12-31',
            'total_marks' => 100,
            'marks' => [$this->studentInOtherClass->id => ['marks_obtained' => 95]],
        ])->assertRedirect();

        $this->post(route('admin.exams.schedule'), [
            'class_id' => $this->otherClass->id,
            'subject' => 'Mathematics',
            'topic' => 'Vectors',
            'exam_type' => 'Mock Test',
            'scheduled_date' => now()->addDays(4)->toDateString(),
            'total_marks' => 100,
        ])->assertRedirect();
        $this->delete(route('admin.exams.schedule.delete', $this->otherExam->id))->assertRedirect();

        $this->get(route('admin.assignments', ['class_id' => $this->otherClass->id]))->assertOk();
        $this->post(route('admin.assignments.create'), [
            'class_id' => $this->otherClass->id,
            'title' => 'Admin Math Assignment',
            'due_date' => now()->addDays(4)->toDateString(),
        ])->assertRedirect();
        $this->get(route('admin.assignments.submissions', $this->otherAssignment->id))->assertOk();
        $this->patch(route('admin.submissions.updateMarks', $this->otherSubmission->id), ['grade' => 'A+'])->assertRedirect();
        $this->delete(route('admin.assignments.delete', $this->otherAssignment->id))->assertRedirect();
    }
}
