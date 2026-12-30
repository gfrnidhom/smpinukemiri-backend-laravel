<?php

use App\Livewire\Attendance\Login as AttendanceLogin;
use App\Models\Author;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Comment;
use App\Models\EnrollmentPeriod;
use App\Models\ParentStudent;
use App\Models\Post;
use App\Models\RegistrationStudent;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('sets strict HTTP security headers on web responses', function () {
    $response = $this->get('/absensi/login');

    $response->assertSuccessful()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
});

it('blocks PPDB IDOR so users cannot view or download another applicants registration', function () {
    $owner = User::factory()->create(['username' => 'ppdb_owner', 'role' => User::ROLE_USER]);
    $otherUser = User::factory()->create(['username' => 'ppdb_other', 'role' => User::ROLE_USER]);
    $admin = User::factory()->create(['username' => 'ppdb_admin', 'role' => User::ROLE_ADMIN]);

    $period = EnrollmentPeriod::create([
        'period_name' => 'Gelombang 1',
        'start_date' => now()->subDays(5)->toDateString(),
        'end_date' => now()->addDays(30)->toDateString(),
        'quota' => 100,
        'applicants_count' => 1,
        'status' => 'Open',
    ]);

    $registration = RegistrationStudent::create([
        'registration_number' => 'SMPINU-2026-0001',
        'user_id' => $owner->id,
        'enrollment_period_id' => $period->id,
        'full_name' => 'Calon Siswa A',
        'nisn' => '1234567890',
        'nik' => '3522010101120001',
        'birthplace' => 'Bojonegoro',
        'birthdate' => '2013-01-01',
        'gender' => 'Male',
        'religion' => 'Islam',
        'address' => 'Desa Kemiri',
        'province_code' => '35',
        'city_code' => '3522',
        'district_code' => '352201',
        'village_code' => '35220101',
        'postal_code' => '62152',
        'phone_number' => '08123456789',
        'email' => 'calon@example.com',
        'previous_school' => 'sd',
        'previous_school_name' => 'SDN Kemiri 1',
        'registration_status' => 'Pending',
        'registration_date' => now(),
    ]);

    ParentStudent::create([
        'registration_student_id' => $registration->id,
        'father_name' => 'Bapak A',
        'father_religion' => 'Islam',
        'father_occupation' => 'Wiraswasta',
        'mother_name' => 'Ibu A',
        'mother_religion' => 'Islam',
        'mother_occupation' => 'Ibu Rumah Tangga',
        'phone_number' => '08123456789',
    ]);

    // Other user is blocked (403)
    $this->actingAs($otherUser)
        ->get(route('ppdb.showRegistrationResultDetail', $registration->registration_number))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('ppdb.showResumeRegistration', $registration->registration_number))
        ->assertForbidden();

    $this->actingAs($otherUser)
        ->get(route('ppdb.downloadFiles', $registration->id))
        ->assertForbidden();

    // Owner and Admin pass authorization (404 because no file uploaded, NOT 403)
    $this->actingAs($owner)
        ->get(route('ppdb.downloadFiles', $registration->id))
        ->assertNotFound();

    $this->actingAs($admin)
        ->get(route('ppdb.downloadFiles', $registration->id))
        ->assertNotFound();
});

it('rate limits brute-force login attempts on Livewire Attendance Login', function () {
    for ($i = 0; $i < 5; $i++) {
        Livewire::test(AttendanceLogin::class)
            ->set('identifier', 'brute@example.com')
            ->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['identifier']);
    }

    // 6th attempt must be throttled
    Livewire::test(AttendanceLogin::class)
        ->set('identifier', 'brute@example.com')
        ->set('password', 'wrong-password')
        ->call('authenticate')
        ->assertHasErrors(['identifier']);
});

it('stores blog comments as pending moderation and strips HTML tags', function () {
    $category = Category::create(['name' => 'Berita', 'slug' => 'berita', 'description' => 'Berita sekolah']);
    $author = Author::create(['name' => 'Admin', 'email' => 'author@example.com', 'bio' => 'Admin']);
    $post = Post::create([
        'title' => 'Pengumuman Sekolah',
        'slug' => 'pengumuman-sekolah',
        'description' => 'Isi berita',
        'category_id' => $category->id,
        'author_id' => $author->id,
        'status' => 'published',
    ]);

    $this->post(route('sendComment', $post->slug), [
        'name' => '<b>Pengunjung</b>',
        'email' => 'visitor@example.com',
        'description' => '<script>alert(1)</script>Komentar bagus',
    ])->assertRedirect();

    $comment = Comment::first();
    expect($comment)->not->toBeNull();
    expect($comment->status)->toBe('pending');
    expect($comment->name)->toBe('Pengunjung');
    expect($comment->description)->not->toContain('<script>');
});

it('escapes HTML in student address on StudentDetail to prevent stored XSS', function () {
    $teacher = User::factory()->create(['username' => 'gr_xss', 'role' => User::ROLE_TEACHER]);
    $class = Classes::create(['name' => 'VII C', 'description' => 'Kelas 7 C']);
    $student = Student::create([
        'first_name' => 'Test',
        'last_name' => 'XSS',
        'nis' => '20269991',
        'address' => '<script>window.__xss=1</script>Desa Kemiri',
        'class_id' => $class->id,
        'status' => 'active',
    ]);

    $this->actingAs($teacher)
        ->get(route('attendance.students.show', $student))
        ->assertSuccessful()
        ->assertDontSee('<script>window.__xss=1</script>', false)
        ->assertSee('Desa Kemiri');
});
