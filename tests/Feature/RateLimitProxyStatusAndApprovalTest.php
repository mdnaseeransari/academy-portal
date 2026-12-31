<?php

namespace Tests\Feature;

use App\Models\AcademicClass;
use App\Models\Contact;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RateLimitProxyStatusAndApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $connection = DB::connection();
        if ($connection->getDriverName() === 'sqlite') {
            $connection->getPdo()->sqliteCreateFunction('NOW', fn () => date('Y-m-d H:i:s'), 0);
        }
    }

    public function test_proxy_resolves_two_visitor_ips_and_prevents_x_forwarded_for_spoofing(): void
    {
        $ipOneServer = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
        ];
        $ipTwoServer = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '82.10.20.30, 172.71.195.123',
        ];

        $this->withServerVariables($ipOneServer)->get('/');
        $this->assertSame('81.97.145.24', request()->ip());

        $this->withServerVariables($ipTwoServer)->get('/');
        $this->assertSame('82.10.20.30', request()->ip());

        // Client attempts to spoof X-Forwarded-For with 9.9.9.9 behind Cloudflare + Render:
        // Cloudflare/Render append the real visitor IP + Cloudflare IP to the right.
        $spoofedBehindProxy = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '9.9.9.9, 81.97.145.24, 172.71.195.123',
        ];
        $this->withServerVariables($spoofedBehindProxy)->get('/');
        $this->assertSame('81.97.145.24', request()->ip());

        // Direct caller outside trusted proxy subnets cannot spoof X-Forwarded-For.
        $directUntrustedCaller = [
            'REMOTE_ADDR' => '93.184.216.34',
            'HTTP_X_FORWARDED_FOR' => '9.9.9.9',
        ];
        $this->withServerVariables($directUntrustedCaller)->get('/');
        $this->assertSame('93.184.216.34', request()->ip());
    }

    public function test_forgot_password_ignores_x_forwarded_host_and_honors_x_forwarded_proto_https(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Reset Host Test User',
            'email' => 'reset_host_user@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);

        $response = $this->withServerVariables([
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
            'HTTP_X_FORWARDED_HOST' => 'evil.example',
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ])->from(route('password.request'))
            ->post(route('password.email'), [
                'email_username' => 'reset_host_user',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $expectedHost = parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost';
        $capturedUrl = null;

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user, &$capturedUrl) {
            $mail = $notification->toMail($user);
            $capturedUrl = $mail->actionUrl;

            return true;
        });

        $this->assertNotNull($capturedUrl);
        $this->assertSame('https', parse_url($capturedUrl, PHP_URL_SCHEME));
        $this->assertSame($expectedHost, parse_url($capturedUrl, PHP_URL_HOST));
        $this->assertStringNotContainsString('evil.example', $capturedUrl);
    }

    public function test_registration_rate_limit_allows_20_per_10_minutes_per_ip_and_preserves_non_password_input(): void
    {
        $class = AcademicClass::create(['name' => 'Class 10']);

        $visitorOne = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
        ];
        $visitorTwo = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '82.10.20.30, 172.71.195.123',
        ];

        for ($i = 1; $i <= 20; $i++) {
            $response = $this->withServerVariables($visitorOne)
                ->from(route('register'))
                ->post(route('register'), [
                    'name' => "Student {$i}",
                    'email_username' => "reg_user_{$i}",
                    'password' => 'SecretPass123!',
                    'password_confirmation' => 'SecretPass123!',
                    'phone' => '9876543210',
                    'class_id' => $class->id,
                    'parent_name' => 'Parent Name',
                    'parent_phone' => '9876543211',
                ]);

            $response->assertRedirect(route('pending-approval'));
        }

        // 21st attempt from visitorOne should redirect cleanly with friendly message & no passwords in old input
        $blocked = $this->withServerVariables($visitorOne)
            ->from(route('register'))
            ->post(route('register'), [
                'name' => 'Blocked Student',
                'email_username' => 'reg_user_21',
                'password' => 'NeverFlashThis123!',
                'password_confirmation' => 'NeverFlashThis123!',
                'phone' => '9876543210',
                'class_id' => $class->id,
                'parent_name' => 'Blocked Parent',
                'parent_phone' => '9876543212',
            ]);

        $blocked->assertStatus(302);
        $blocked->assertRedirect(route('register'));
        $blocked->assertSessionHas('error');
        $blocked->assertSessionHas('_old_input.name', 'Blocked Student');
        $blocked->assertSessionHas('_old_input.email_username', 'reg_user_21');
        $blocked->assertSessionHas('_old_input.parent_name', 'Blocked Parent');
        $this->assertArrayNotHasKey('password', session('_old_input', []));
        $this->assertArrayNotHasKey('password_confirmation', session('_old_input', []));

        // Spoofed X-Forwarded-For behind proxy still resolves to visitorOne and remains blocked
        $spoofedRetry = $this->withServerVariables([
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '9.9.9.9, 81.97.145.24, 172.71.195.123',
        ])->from(route('register'))->post(route('register'), [
            'name' => 'Spoof Attempt',
            'email_username' => 'spoof_user',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'phone' => '9876543210',
            'class_id' => $class->id,
            'parent_name' => 'Parent',
            'parent_phone' => '9876543211',
        ]);
        $spoofedRetry->assertRedirect(route('register'));
        $spoofedRetry->assertSessionHas('error');

        // Visitor two behind the exact same Render+Cloudflare proxy succeeds
        $visitorTwoResponse = $this->withServerVariables($visitorTwo)
            ->from(route('register'))
            ->post(route('register'), [
                'name' => 'Other Visitor',
                'email_username' => 'reg_other_visitor',
                'password' => 'SecretPass123!',
                'password_confirmation' => 'SecretPass123!',
                'phone' => '9876543210',
                'class_id' => $class->id,
                'parent_name' => 'Other Parent',
                'parent_phone' => '9876543211',
            ]);
        $visitorTwoResponse->assertRedirect(route('pending-approval'));
    }

    public function test_public_contact_rate_limit_is_5_per_10_minutes_per_ip_and_keeps_input(): void
    {
        $visitorOne = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
        ];
        $visitorTwo = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '82.10.20.30, 172.71.195.123',
        ];

        $payload = [
            'first_name' => 'Ravi',
            'last_name' => 'Sharma',
            'email' => 'ravi@example.com',
            'phone' => '9876543210',
            'message' => 'I would like details about Class 10 batch timings please.',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->withServerVariables($visitorOne)
                ->from(route('contact'))
                ->post(route('contact.submit'), $payload);
            $res->assertRedirect(route('contact'));
            $res->assertSessionHas('success');
        }

        $blocked = $this->withServerVariables($visitorOne)
            ->from(route('contact'))
            ->post(route('contact.submit'), array_merge($payload, [
                'first_name' => 'KeptFirst',
                'message' => 'Kept contact message content for form preservation check.',
            ]));

        $blocked->assertStatus(302);
        $blocked->assertRedirect(route('contact'));
        $blocked->assertSessionHas('error');
        $blocked->assertSessionHas('_old_input.first_name', 'KeptFirst');
        $blocked->assertSessionHas('_old_input.message', 'Kept contact message content for form preservation check.');
        $this->assertSame(5, Contact::count());

        // Second visitor behind proxy is unaffected
        $allowedVisitorTwo = $this->withServerVariables($visitorTwo)
            ->from(route('contact'))
            ->post(route('contact.submit'), $payload);
        $allowedVisitorTwo->assertRedirect(route('contact'));
        $allowedVisitorTwo->assertSessionHas('success');
        $this->assertSame(6, Contact::count());
    }

    public function test_student_contact_rate_limit_is_5_per_10_minutes_per_user_even_on_shared_ip(): void
    {
        $class = AcademicClass::create(['name' => 'Class 9']);
        $sharedProxyServer = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
        ];

        $studentUser1 = User::create([
            'name' => 'Student One',
            'email' => 'student1@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);
        Student::create(['user_id' => $studentUser1->id, 'class_id' => $class->id, 'roll_number' => 'S-001']);

        $studentUser2 = User::create([
            'name' => 'Student Two',
            'email' => 'student2@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);
        Student::create(['user_id' => $studentUser2->id, 'class_id' => $class->id, 'roll_number' => 'S-002']);

        $payload = [
            'phone' => '9876543210',
            'subject' => 'Fee Receipt',
            'message' => 'Please share my updated fee receipt for this quarter.',
        ];

        for ($i = 1; $i <= 5; $i++) {
            $res = $this->actingAs($studentUser1)
                ->withServerVariables($sharedProxyServer)
                ->from(route('student.contact'))
                ->post(route('student.contact.submit'), $payload);
            $res->assertRedirect(route('student.contact'));
            $res->assertSessionHas('success');
        }

        $blocked = $this->actingAs($studentUser1)
            ->withServerVariables($sharedProxyServer)
            ->from(route('student.contact'))
            ->post(route('student.contact.submit'), [
                'phone' => '9123456789',
                'subject' => 'Preserved Subject',
                'message' => 'Preserved student message content after rate limit.',
            ]);
        $blocked->assertStatus(302);
        $blocked->assertRedirect(route('student.contact'));
        $blocked->assertSessionHas('error');
        $blocked->assertSessionHas('_old_input.subject', 'Preserved Subject');
        $blocked->assertSessionHas('_old_input.message', 'Preserved student message content after rate limit.');

        // Student 2 on the exact same shared Wi-Fi IP has their own 5-attempt quota
        $student2Response = $this->actingAs($studentUser2)
            ->withServerVariables($sharedProxyServer)
            ->from(route('student.contact'))
            ->post(route('student.contact.submit'), $payload);
        $student2Response->assertRedirect(route('student.contact'));
        $student2Response->assertSessionHas('success');
    }

    public function test_forgot_password_rate_limit_enforces_3_per_username_and_20_per_ip(): void
    {
        $visitorOne = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '81.97.145.24, 172.71.195.123',
        ];
        $visitorTwo = [
            'REMOTE_ADDR' => '10.226.90.65',
            'HTTP_X_FORWARDED_FOR' => '82.10.20.30, 172.71.195.123',
        ];

        // Same username allowed 3 times, blocked on 4th (case-insensitive)
        for ($i = 1; $i <= 3; $i++) {
            $res = $this->withServerVariables($visitorOne)
                ->from(route('password.request'))
                ->post(route('password.email'), ['email_username' => 'alice_student']);
            $res->assertRedirect(route('password.request'));
            $res->assertSessionMissing('error');
        }

        $blockedByUsername = $this->withServerVariables($visitorOne)
            ->from(route('password.request'))
            ->post(route('password.email'), ['email_username' => 'Alice_Student']);
        $blockedByUsername->assertStatus(302);
        $blockedByUsername->assertRedirect(route('password.request'));
        $blockedByUsername->assertSessionHas('error');
        $blockedByUsername->assertSessionHas('_old_input.email_username', 'Alice_Student');

        // Another username from a second IP still works (even same blocked username from IP 2 waits on username key; test fresh IP bucket separately)
        // Exhaust remaining 17 IP attempts (3 already succeeded on visitorOne) with distinct usernames -> 21st request hits IP limit
        for ($i = 1; $i <= 17; $i++) {
            $res = $this->withServerVariables($visitorOne)
                ->from(route('password.request'))
                ->post(route('password.email'), ['email_username' => "other_user_{$i}"]);
            $res->assertRedirect(route('password.request'));
            $res->assertSessionMissing('error');
        }

        $blockedByIp = $this->withServerVariables($visitorOne)
            ->from(route('password.request'))
            ->post(route('password.email'), ['email_username' => 'brand_new_user']);
        $blockedByIp->assertStatus(302);
        $blockedByIp->assertRedirect(route('password.request'));
        $blockedByIp->assertSessionHas('error');
        $blockedByIp->assertSessionHas('_old_input.email_username', 'brand_new_user');

        // Different visitor IP can still submit forgot-password
        $visitorTwoAllowed = $this->withServerVariables($visitorTwo)
            ->from(route('password.request'))
            ->post(route('password.email'), ['email_username' => 'brand_new_user']);
        $visitorTwoAllowed->assertRedirect(route('password.request'));
        $visitorTwoAllowed->assertSessionMissing('error');
    }

    public function test_approved_admin_teacher_and_student_logins_work_without_interruption(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_ok@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);
        $teacher = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher_ok@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'approved',
        ]);
        Teacher::create(['user_id' => $teacher->id, 'subject' => 'Math', 'phone' => '9876543210']);

        $class = AcademicClass::create(['name' => 'Class 8']);
        $student = User::create([
            'name' => 'Student User',
            'email' => 'student_ok@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);
        Student::create(['user_id' => $student->id, 'class_id' => $class->id, 'roll_number' => 'A-1']);

        // Admin login + dashboard
        $this->post('/login', ['email' => 'admin_ok@gmail.com', 'password' => 'password123'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->get(route('admin.dashboard'))->assertOk();
        $this->post(route('logout'));

        // Teacher login + dashboard
        $this->post('/login', ['email' => 'teacher_ok@gmail.com', 'password' => 'password123'])
            ->assertRedirect(route('teacher.dashboard'));
        $this->assertAuthenticatedAs($teacher);
        $this->get(route('teacher.dashboard'))->assertOk();
        $this->post(route('logout'));

        // Student login + dashboard
        $this->post('/login', ['email' => 'student_ok@gmail.com', 'password' => 'password123'])
            ->assertRedirect(route('student.dashboard'));
        $this->assertAuthenticatedAs($student);
        $this->get(route('student.dashboard'))->assertOk();
    }

    public function test_pending_and_rejected_users_with_active_sessions_are_logged_out_without_redirect_loop(): void
    {
        $class = AcademicClass::create(['name' => 'Class 11']);

        $pendingStudent = User::create([
            'name' => 'Pending User',
            'email' => 'pending_session@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'pending',
        ]);
        Student::create(['user_id' => $pendingStudent->id, 'class_id' => $class->id, 'roll_number' => 'P-1']);

        // Pending user on dashboard -> logged out & redirected once to /pending-approval -> 200 OK
        $response = $this->actingAs($pendingStudent)->get(route('student.dashboard'));
        $response->assertRedirect(route('pending-approval'));
        $this->assertGuest();
        $this->get(route('pending-approval'))->assertOk();

        // Following redirects from /dashboard also completes cleanly with no loop
        $followed = $this->actingAs($pendingStudent)->followingRedirects()->get('/dashboard');
        $followed->assertOk();
        $this->assertGuest();

        // Hitting /pending-approval directly while still authenticated logs out cleanly with 200
        $directPending = $this->actingAs($pendingStudent)->get(route('pending-approval'));
        $directPending->assertOk();
        $this->assertGuest();

        $rejectedTeacher = User::create([
            'name' => 'Rejected User',
            'email' => 'rejected_session@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'rejected',
        ]);

        // Rejected user on protected or public web route -> logged out & redirected once to /rejected -> 200 OK
        $rejectedResponse = $this->actingAs($rejectedTeacher)->get(route('teacher.dashboard'));
        $rejectedResponse->assertRedirect(route('rejected'));
        $this->assertGuest();
        $this->get(route('rejected'))->assertOk();

        $followedRejected = $this->actingAs($rejectedTeacher)->followingRedirects()->get('/profile');
        $followedRejected->assertOk();
        $this->assertGuest();

        // Hitting /rejected directly while still authenticated logs out cleanly with 200
        $directRejected = $this->actingAs($rejectedTeacher)->get(route('rejected'));
        $directRejected->assertOk();
        $this->assertGuest();
    }

    public function test_admin_approve_and_reject_only_operate_on_pending_students(): void
    {
        $class = AcademicClass::create(['name' => 'Class 12']);

        $admin = User::create([
            'name' => 'Main Admin',
            'email' => 'main_admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        $pendingStudent = User::create([
            'name' => 'Pending Student',
            'email' => 'pending_stu@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'pending',
            'pending_class_id' => $class->id,
            'pending_parent_name' => 'Father Name',
            'pending_parent_phone' => '9876543210',
        ]);

        $pendingStudentToReject = User::create([
            'name' => 'Pending Student Two',
            'email' => 'pending_stu2@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'pending',
            'pending_class_id' => $class->id,
        ]);

        $pendingTeacher = User::create([
            'name' => 'Pending Teacher',
            'email' => 'pending_tch@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'pending',
        ]);

        $pendingAdmin = User::create([
            'name' => 'Pending Admin',
            'email' => 'pending_adm@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'pending',
        ]);

        $approvedStudent = User::create([
            'name' => 'Approved Student',
            'email' => 'approved_stu@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'status' => 'approved',
        ]);

        // Valid approve on pending student
        $this->actingAs($admin)
            ->post(route('admin.approve-user', $pendingStudent->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('approved', $pendingStudent->fresh()->status);
        $this->assertDatabaseHas('students', ['user_id' => $pendingStudent->id, 'class_id' => $class->id]);

        // Valid reject on pending student
        $this->actingAs($admin)
            ->post(route('admin.reject-user', $pendingStudentToReject->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('rejected', $pendingStudentToReject->fresh()->status);

        // Cannot approve or reject pending teacher
        $this->actingAs($admin)
            ->post(route('admin.approve-user', $pendingTeacher->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('pending', $pendingTeacher->fresh()->status);
        $this->assertDatabaseMissing('students', ['user_id' => $pendingTeacher->id]);

        $this->actingAs($admin)
            ->post(route('admin.reject-user', $pendingTeacher->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('pending', $pendingTeacher->fresh()->status);

        // Cannot approve or reject pending admin
        $this->actingAs($admin)
            ->post(route('admin.approve-user', $pendingAdmin->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('pending', $pendingAdmin->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.reject-user', $pendingAdmin->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('pending', $pendingAdmin->fresh()->status);

        // Cannot reject already approved student or re-approve already rejected student
        $this->actingAs($admin)
            ->post(route('admin.reject-user', $approvedStudent->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('approved', $approvedStudent->fresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.approve-user', $pendingStudentToReject->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertSame('rejected', $pendingStudentToReject->fresh()->status);
    }
}
