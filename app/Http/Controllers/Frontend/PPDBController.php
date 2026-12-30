<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\EnrollmentPeriod;
use App\Models\ParentStudent;
use App\Models\RegistrationStudent;
use App\Models\SchoolHeadmaster;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Provinsi;
use Laravolt\Indonesia\Models\Village;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Facades\Alert;
use ZipArchive;

class PPDBController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $year = date('Y');
        $title = "PPDB Online {$year} | SMP Islam Nurul Ulum Kemiri";

        $ppdb = EnrollmentPeriod::where('status', 'Open')->get();
        $registrationStudent = RegistrationStudent::all();

        $seo = [
            'title' => $title,
            'description' => "Portal resmi Penerimaan Peserta Didik Baru (PPDB) Online {$year} SMP Islam Nurul Ulum Kemiri. Cek jadwal gelombang, persyaratan berkas, dan daftar secara daring dengan mudah.",
            'keywords' => "ppdb {$year} smp islam nurul ulum kemiri, pendaftaran siswa baru smp nu kemiri, ppdb online bojonegoro, syarat masuk smp islam malo",
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => "PPDB {$year}"],
            ],
            'schema' => [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara mendaftar PPDB Online di SMP Islam Nurul Ulum Kemiri?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Buat akun calon siswa di portal resmi, masuk ke akun, pilih gelombang PPDB yang aktif, lengkapi biodata beserta dokumen persyaratan, lalu pantau hasil verifikasi dan cetak bukti pendaftaran PDF.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apa saja berkas persyaratan pendaftaran PPDB SMP Islam Nurul Ulum Kemiri?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Berkas digital maksimal 2MB per file meliputi Pas Foto resmi (JPG/PNG), Kartu Keluarga (PDF), KTP Orang Tua (JPG/PDF), Akta Kelahiran (PDF), Rapor Sekolah Asal (PDF), Ijazah/SKL (PDF), serta Kartu PIP (opsional).',
                        ],
                    ],
                ],
            ],
        ];

        return view('frontend.ppdb.ppdb-view', compact(['title', 'seo', 'ppdb', 'registrationStudent']));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $title = 'Formulir Pendaftaran PPDB | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Formulir pendaftaran online peserta didik baru SMP Islam Nurul Ulum Kemiri.',
            'robots' => 'noindex, nofollow',
        ];

        $ppdb = EnrollmentPeriod::where('id', $id)->first();
        $registrationNumber = RegistrationStudent::generateRegistrationNumber();
        $provinces = Provinsi::all();

        return view('frontend.ppdb.ppdb-registration-view', compact(['title', 'seo', 'ppdb', 'registrationNumber', 'provinces']));
    }

    public function store(Request $request)
    {

        try {
            // Validasi Data
            $validatedData = $request->validate([
                // Student data
                'nisn' => 'required|string|max:20',
                'nik' => 'required|string|max:20',
                'full_name' => 'required|string|max:255',
                'birthplace' => 'required|string|max:255',
                'birthdate' => 'required|date',
                'gender' => 'required|in:Male,Female',
                'religion' => 'required|string|max:50',
                'phone_number' => 'required|string|max:15',
                'email' => 'required|email|max:255',
                'previous_school' => 'required|string|max:255',
                'previous_school_name' => 'required|string|max:255',
                'province_id' => 'required|string',
                'city_id' => 'required|string',
                'district_id' => 'required|string',
                'village_id' => 'required|string',
                'postal_code' => 'required|string|max:10',
                'address' => 'required|string',

                // Parent/guardian data
                'father_name' => 'required|string|max:255',
                'father_occupation' => 'required|string|max:255',
                'father_religion' => 'required|string|max:255',
                'mother_name' => 'required|string|max:255',
                'mother_religion' => 'required|string|max:255',
                'mother_occupation' => 'required|string|max:255',
                'guardian_name' => 'nullable|string|max:255',
                'guardian_occupation' => 'nullable|string|max:255',
                'guardian_relationship' => 'nullable|string|max:255',

                // File upload validation
                'pas_foto' => 'required|mimes:jpeg,png,jpg|max:2048',
                'family_card' => 'required|mimes:pdf|max:2048', // Family Card
                'id_card' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
                'birth_certificate' => 'required|mimes:pdf|max:2048',
                'report_card' => 'required|mimes:pdf|max:2048',
                'diploma' => 'required|mimes:pdf|max:2048',
                'pip_card' => 'nullable|mimes:pdf|max:2048',
            ]);

            $registration = RegistrationStudent::create([
                'registration_number' => $request->registration_number,
                'user_id' => Auth::user()->id,
                'enrollment_period_id' => $request->enrollment_period_id,
                'nisn' => $request->nisn,
                'nik' => $request->nik,
                'full_name' => $request->full_name,
                'birthplace' => $request->birthplace,
                'birthdate' => $request->birthdate,
                'gender' => $request->gender,
                'religion' => $request->religion,
                'phone_number' => $request->phone_number,
                'email' => $request->email,
                'previous_school' => $request->previous_school,
                'previous_school_name' => $request->previous_school_name,
                'province_code' => $request->province_id,
                'city_code' => $request->city_id,
                'district_code' => $request->district_id,
                'village_code' => $request->village_id,
                'postal_code' => $request->postal_code,
                'address' => $request->address,
                'registration_status' => 'Pending',
                'registration_date' => now(),
            ]);

            // Simpan data orang tua/wali
            ParentStudent::create([
                'registration_student_id' => $registration->id,
                'father_name' => $request->father_name,
                'father_religion' => $request->father_religion,
                'father_occupation' => $request->father_occupation,
                'mother_name' => $request->mother_name,
                'mother_religion' => $request->mother_religion,
                'mother_occupation' => $request->mother_occupation,
                'phone_number' => $request->phone_number,
                'guardian_name' => $request->guardian_name,
                'guardian_occupation' => $request->guardian_occupation,
                'guardian_relationship' => $request->guardian_relationship,
            ]);



            // Folder penyimpanan dokumen
            $folderName = Str::slug($request->full_name, '_');
            $folderPath = "registration/documents/{$folderName}";

            // Daftar file yang diizinkan
            $allowedFiles = [
                'pas_foto' => 'Pas_Foto',
                'family_card' => 'Kartu_Keluarga',
                'id_card' => 'KTP_Ayah_Ibu',
                'birth_certificate' => 'Akta_Kelahiran',
                'report_card' => 'Rapor',
                'diploma' => 'Ijazah',
                'pip_card' => 'Kartu_PIP'
            ];

            // Simpan dokumen jika ada yang diunggah
            $document = Document::firstOrNew(['registration_student_id' => $registration->id]);
            $uploaded = false;

            foreach ($allowedFiles as $fileField => $translatedName) {
                if ($request->hasFile($fileField)) {
                    $file = $request->file($fileField);
                    $extension = $file->getClientOriginalExtension();
                    $fileName = "{$folderName}_{$translatedName}.{$extension}";

                    // Simpan file sensitif ke disk private (local), bukan public
                    $path = $file->storeAs($folderPath, $fileName, 'local');
                    $document->$fileField = $path;
                    $uploaded = true;
                }
            }

            $enrollmentPeriod = EnrollmentPeriod::find($request->enrollment_period_id);
            if ($enrollmentPeriod) {
                $enrollmentPeriod->increment(
                    'applicants_count'
                );
            }
            // Simpan dokumen jika ada file yang diunggah
            if ($uploaded) {
                $document->save();
            }

            Alert::success('Success', 'Pendaftaran Siswa Berhasil!');
            return redirect()->route('ppdb.showRegistrationResult');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan, coba lagi nanti.')->withInput();
        }
    }

    public function result()
    {
        $title = 'Riwayat Pendaftaran PPDB | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Riwayat dan status verifikasi pendaftaran PPDB SMP Islam Nurul Ulum Kemiri.',
            'robots' => 'noindex, nofollow',
        ];

        $registrationStudent = RegistrationStudent::where('user_id', Auth::user()->id)->get();

        return view('frontend.ppdb.ppdb-result-view', compact(['title', 'seo', 'registrationStudent']));
    }

    public function resultDetail($registration_number)
    {
        $title = 'Detail Pendaftaran PPDB | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Detail biodata dan berkas pendaftaran PPDB SMP Islam Nurul Ulum Kemiri.',
            'robots' => 'noindex, nofollow',
        ];

        $registrationStudent = RegistrationStudent::where('registration_number', $registration_number)->firstOrFail();

        abort_unless(
            $registrationStudent->user_id === Auth::id() || Auth::user()->isAdmin(),
            403,
            'Anda tidak memiliki akses ke data pendaftaran ini.'
        );

        return view('frontend.ppdb.ppdb-result-detail-view', compact(['title', 'seo', 'registrationStudent']));
    }

    public function showResumeRegistration($registration_number)
    {
        $registrationStudent = RegistrationStudent::where('registration_number', $registration_number)->firstOrFail();

        abort_unless(
            $registrationStudent->user_id === Auth::id() || Auth::user()->isAdmin(),
            403,
            'Anda tidak memiliki akses ke dokumen pendaftaran ini.'
        );

        $headMaster = SchoolHeadmaster::first();

        // Konfigurasi Dompdf aman (matikan remote SSRF)
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);

        $dompdf = new Dompdf($options);
        $html = view('frontend.export.resume-registration', compact(['registrationStudent', 'headMaster']))->render();
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $safeFileName = Str::slug($registrationStudent->full_name ?: 'pendaftar') . '-Resume-Registration.pdf';

        return $dompdf->stream($safeFileName, ['Attachment' => false]);
    }

    public function downloadStudentFiles($id)
    {
        $registrationStudent = RegistrationStudent::findOrFail($id);

        abort_unless(
            $registrationStudent->user_id === Auth::id() || Auth::user()->isAdmin(),
            403,
            'Anda tidak memiliki akses untuk mengunduh berkas ini.'
        );

        $document = Document::where('registration_student_id', $registrationStudent->id)->first();
        abort_unless($document !== null, 404, 'Berkas tidak ditemukan.');

        $zipPath = storage_path('app/private/tmp_' . $registrationStudent->id . '_' . Str::random(8) . '.zip');
        if (! is_dir(dirname($zipPath))) {
            mkdir(dirname($zipPath), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'Gagal menyiapkan arsip berkas.');
        }

        $fields = ['pas_foto', 'family_card', 'id_card', 'birth_certificate', 'report_card', 'diploma', 'pip_card'];
        $added = 0;

        foreach ($fields as $field) {
            $relative = $document->{$field};
            if (! $relative) {
                continue;
            }

            $disk = Storage::disk('local')->exists($relative) ? 'local' : (Storage::disk('public')->exists($relative) ? 'public' : null);
            if ($disk) {
                $zip->addFile(Storage::disk($disk)->path($relative), basename($relative));
                $added++;
            }
        }

        $zip->close();

        if ($added === 0) {
            @unlink($zipPath);
            abort(404, 'Tidak ada berkas fisik yang tersedia.');
        }

        $downloadName = 'berkas-ppdb-' . Str::slug($registrationStudent->full_name ?: (string) $registrationStudent->id) . '.zip';

        return response()->download($zipPath, $downloadName)->deleteFileAfterSend(true);
    }



    public function getCities(Request $request)
    {
        $cities = City::where('province_code', $request->province_id)->get();
        return response()->json($cities);
    }

    public function getDistricts(Request $request)
    {
        $districts = District::where('city_code', $request->city_id)->get();
        return response()->json($districts);
    }

    public function getVillages(Request $request)
    {
        $villages = Village::where('district_code', $request->district_id)->get();
        return response()->json($villages);
    }
}
