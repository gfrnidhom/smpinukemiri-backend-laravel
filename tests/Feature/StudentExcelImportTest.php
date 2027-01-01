<?php

use App\Actions\Students\ImportStudentsFromSpreadsheetAction;
use App\Livewire\Admin\ResourceManager;
use App\Models\Classes;
use App\Models\Student;
use App\Models\StudentClassHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('generates a valid .xlsx template with all student DB columns and imports it with auto QR Code generation', function () {
    $admin = User::factory()->create(['username' => 'adm_imp', 'role' => User::ROLE_ADMIN]);
    $this->actingAs($admin);

    Classes::create(['name' => 'VII A']);

    // 1. Download template from Livewire Admin ResourceManager
    Livewire::test(ResourceManager::class, ['resource' => 'students'])
        ->call('downloadStudentTemplate')
        ->assertFileDownloaded('template-import-siswa-smpnu.xlsx');

    // 2. Import the generated .xlsx template via Livewire file upload
    $binary = ImportStudentsFromSpreadsheetAction::buildTemplateXlsxBinary();
    $uploaded = UploadedFile::fake()->createWithContent('data-siswa.xlsx', $binary);

    Livewire::test(ResourceManager::class, ['resource' => 'students'])
        ->set('importFile', $uploaded)
        ->call('importStudents')
        ->assertHasNoErrors();

    // 3. Verify all DB columns + auto-generated QR token + SVG QR Code + class history
    $s1 = Student::where('nis', '20270001')->first();
    $s2 = Student::where('nis', '20270002')->first();

    expect($s1)->not->toBeNull();
    expect($s1->first_name)->toBe('Ahmad');
    expect($s1->last_name)->toBe('Fauzi');
    expect($s1->gender)->toBe('male');
    expect($s1->date_of_birth->toDateString())->toBe('2013-05-14');
    expect($s1->email)->toBe('ahmad.fauzi@siswa.sch.id');
    expect($s1->phone)->toBe('081234567890');
    expect($s1->status)->toBe('active');
    expect($s1->qr_token)->toStartWith('SMPNU-20270001-');
    expect($s1->qr_code_svg_data_uri)->toStartWith('data:image/svg+xml;base64,');

    expect($s2)->not->toBeNull();
    expect($s2->qr_token)->toStartWith('SMPNU-20270002-');
    expect(StudentClassHistory::where('student_id', $s1->id)->count())->toBe(1);
});

it('imports CSV students, normalizes Indonesian labels, auto-creates missing classes, and upserts by NIS', function () {
    $csv = "nis;first_name;last_name;class_name;gender;date_of_birth;email;phone;address;status;qr_token\n"
        . "20279999;Bagas;Pratama;IX Unggulan;Laki-laki;15/03/2012;bagas@test.id;0811111111;Kemiri;Aktif;\n";

    $tmp = tempnam(sys_get_temp_dir(), 'test_csv_') . '.csv';
    file_put_contents($tmp, $csv);

    $res1 = app(ImportStudentsFromSpreadsheetAction::class)->execute($tmp, 'csv');
    expect($res1['created'])->toBe(1);
    expect($res1['qr_generated'])->toBe(1);

    $student = Student::where('nis', '20279999')->first();
    expect($student)->not->toBeNull();
    expect($student->classes->name)->toBe('IX Unggulan');
    expect($student->gender)->toBe('male');
    expect($student->date_of_birth->toDateString())->toBe('2012-03-15');
    $originalQr = $student->qr_token;

    // Re-import same NIS updates cleanly & preserves existing QR token
    $res2 = app(ImportStudentsFromSpreadsheetAction::class)->execute($tmp, 'csv');
    expect($res2['updated'])->toBe(1);
    expect($res2['created'])->toBe(0);
    expect($student->fresh()->qr_token)->toBe($originalQr);

    @unlink($tmp);
});
