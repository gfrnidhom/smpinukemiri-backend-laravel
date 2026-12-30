<?php

namespace App\Support;

use App\Models\AcademicYear;
use App\Models\AdministrationOfficer;
use App\Models\Author;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Comment;
use App\Models\EnrollmentPeriod;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\EventLocation;
use App\Models\HomeSlider;
use App\Models\Message;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\RegistrationStudent;
use App\Models\SchoolHeadmaster;
use App\Models\SchoolHoliday;
use App\Models\Skill;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Testimonial;
use App\Models\User;

class AdminResourceRegistry
{
    public static function all(): array
    {
        return [
            // === MASTER DATA ===
            'students' => [
                'group' => 'Master Data',
                'label' => 'Siswa',
                'singular' => 'Siswa',
                'model' => Student::class,
                'with' => ['classes'],
                'search' => ['first_name', 'last_name', 'nis', 'email', 'phone'],
                'columns' => [
                    ['key' => 'nis', 'label' => 'NIS'],
                    ['key' => 'full_name', 'label' => 'Nama Lengkap'],
                    ['key' => 'classes.name', 'label' => 'Kelas', 'badge' => true],
                    ['key' => 'phone', 'label' => 'HP/WA'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'first_name', 'label' => 'Nama Depan', 'type' => 'text', 'required' => true],
                    ['name' => 'last_name', 'label' => 'Nama Belakang', 'type' => 'text'],
                    ['name' => 'nis', 'label' => 'NIS', 'type' => 'text', 'required' => true],
                    ['name' => 'class_id', 'label' => 'Kelas', 'type' => 'relation', 'model' => Classes::class, 'label_col' => 'name', 'required' => true],
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['male' => 'Laki-Laki', 'female' => 'Perempuan']],
                    ['name' => 'date_of_birth', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'phone', 'label' => 'No. HP/WA', 'type' => 'text'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'default' => 'active', 'options' => ['active' => 'Aktif', 'inactive' => 'Tidak Aktif', 'graduated' => 'Lulus / Alumni']],
                    ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'full' => true],
                ],
            ],
            'classes' => [
                'group' => 'Master Data',
                'label' => 'Data Kelas',
                'singular' => 'Kelas',
                'model' => Classes::class,
                'search' => ['name', 'description'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama Kelas'],
                    ['key' => 'description', 'label' => 'Deskripsi', 'limit' => 60],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Kelas', 'type' => 'text', 'required' => true],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                ],
            ],
            'academic-years' => [
                'group' => 'Master Data',
                'label' => 'Tahun Ajaran',
                'singular' => 'Tahun Ajaran',
                'model' => AcademicYear::class,
                'search' => ['name', 'semester'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Tahun Ajaran'],
                    ['key' => 'semester', 'label' => 'Semester', 'badge' => true],
                    ['key' => 'start_date', 'label' => 'Mulai'],
                    ['key' => 'end_date', 'label' => 'Selesai'],
                    ['key' => 'is_active', 'label' => 'Aktif', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Tahun Ajaran (mis. 2026/2027)', 'type' => 'text', 'required' => true],
                    ['name' => 'semester', 'label' => 'Semester', 'type' => 'select', 'required' => true, 'default' => 'Ganjil', 'options' => ['Ganjil' => 'Ganjil', 'Genap' => 'Genap']],
                    ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
                    ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date', 'required' => true],
                    ['name' => 'is_active', 'label' => 'Status Aktif', 'type' => 'select', 'required' => true, 'default' => '1', 'options' => ['1' => 'Aktif', '0' => 'Nonaktif']],
                ],
            ],
            'school-holidays' => [
                'group' => 'Master Data',
                'label' => 'Hari Libur Sekolah',
                'singular' => 'Hari Libur',
                'model' => SchoolHoliday::class,
                'search' => ['name', 'type'],
                'columns' => [
                    ['key' => 'date', 'label' => 'Tanggal'],
                    ['key' => 'name', 'label' => 'Nama Hari Libur'],
                    ['key' => 'type', 'label' => 'Kategori', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'date', 'label' => 'Tanggal Libur', 'type' => 'date', 'required' => true],
                    ['name' => 'name', 'label' => 'Nama Hari Libur (mis. Hari Kemerdekaan RI)', 'type' => 'text', 'required' => true],
                    ['name' => 'type', 'label' => 'Kategori Libur', 'type' => 'select', 'required' => true, 'default' => 'national', 'options' => ['national' => 'Libur Nasional', 'school' => 'Libur Sekolah', 'semester' => 'Libur Semester']],
                ],
            ],
            'programs' => [
                'group' => 'Master Data',
                'label' => 'Ekstrakurikuler',
                'singular' => 'Ekstrakurikuler',
                'model' => Program::class,
                'slug_from' => 'program_name',
                'search' => ['program_name', 'slug'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Foto', 'type' => 'image'],
                    ['key' => 'program_name', 'label' => 'Nama Program'],
                    ['key' => 'slug', 'label' => 'Slug'],
                ],
                'fields' => [
                    ['name' => 'program_name', 'label' => 'Nama Program', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'directory' => 'programs', 'full' => true],
                ],
            ],
            'skills' => [
                'group' => 'Master Data',
                'label' => 'Keahlian',
                'singular' => 'Keahlian',
                'model' => Skill::class,
                'with' => ['program'],
                'slug_from' => 'skill_name',
                'search' => ['skill_name'],
                'columns' => [
                    ['key' => 'skill_name', 'label' => 'Nama Keahlian'],
                    ['key' => 'program.program_name', 'label' => 'Program'],
                ],
                'fields' => [
                    ['name' => 'skill_name', 'label' => 'Nama Keahlian', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'program_id', 'label' => 'Program', 'type' => 'relation', 'model' => Program::class, 'label_col' => 'program_name'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Gambar', 'type' => 'image', 'directory' => 'skills', 'full' => true],
                ],
            ],
            'partners' => [
                'group' => 'Master Data',
                'label' => 'Mitra Sekolah',
                'singular' => 'Mitra',
                'model' => Partner::class,
                'slug_from' => 'partner_name',
                'search' => ['partner_name', 'website'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Logo', 'type' => 'image'],
                    ['key' => 'partner_name', 'label' => 'Nama Mitra'],
                    ['key' => 'website', 'label' => 'Website'],
                ],
                'fields' => [
                    ['name' => 'partner_name', 'label' => 'Nama Mitra', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'website', 'label' => 'Website', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Logo', 'type' => 'image', 'directory' => 'partners', 'full' => true],
                ],
            ],

            // === KEPEGAWAIAN ===
            'teachers' => [
                'group' => 'Kepegawaian',
                'label' => 'Guru',
                'singular' => 'Guru',
                'model' => Teacher::class,
                'search' => ['first_name', 'last_name', 'nip', 'email', 'specialization'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Foto', 'type' => 'image'],
                    ['key' => 'full_name', 'label' => 'Nama Lengkap'],
                    ['key' => 'nip', 'label' => 'NIP'],
                    ['key' => 'email', 'label' => 'Email'],
                    ['key' => 'specialization', 'label' => 'Mapel'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'first_name', 'label' => 'Nama Depan', 'type' => 'text', 'required' => true],
                    ['name' => 'last_name', 'label' => 'Nama Belakang', 'type' => 'text', 'required' => true],
                    ['name' => 'title', 'label' => 'Gelar Akademik', 'type' => 'text'],
                    ['name' => 'nip', 'label' => 'NIP (juga password default login)', 'type' => 'text'],
                    ['name' => 'email', 'label' => 'Email Guru', 'type' => 'email', 'required' => true],
                    ['name' => 'phone', 'label' => 'No. HP/WA', 'type' => 'text'],
                    ['name' => 'birthplace', 'label' => 'Tempat Lahir', 'type' => 'text'],
                    ['name' => 'date_of_birth', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['male' => 'Laki-Laki', 'female' => 'Perempuan']],
                    ['name' => 'religion', 'label' => 'Agama', 'type' => 'select', 'options' => ['islam' => 'Islam', 'christian' => 'Kristen', 'catholic' => 'Katolik', 'hindu' => 'Hindu', 'buddha' => 'Buddha', 'confucian' => 'Konghucu', 'other' => 'Lainnya']],
                    ['name' => 'specialization', 'label' => 'Mata Pelajaran', 'type' => 'text'],
                    ['name' => 'qualification', 'label' => 'Pendidikan Terakhir', 'type' => 'text'],
                    ['name' => 'employment_status', 'label' => 'Status Kepegawaian', 'type' => 'text'],
                    ['name' => 'hire_date', 'label' => 'Tanggal Masuk Kerja', 'type' => 'date'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'default' => 'active', 'options' => ['active' => 'Aktif', 'on_leave' => 'Keluar', 'retired' => 'Pensiun']],
                    ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'directory' => 'teacher', 'full' => true],
                ],
            ],
            'school-headmasters' => [
                'group' => 'Kepegawaian',
                'label' => 'Kepala Sekolah',
                'singular' => 'Kepala Sekolah',
                'model' => SchoolHeadmaster::class,
                'search' => ['name', 'nip', 'position'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Foto', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'Nama'],
                    ['key' => 'nip', 'label' => 'NIP'],
                    ['key' => 'position', 'label' => 'Jabatan'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'nip', 'label' => 'NIP', 'type' => 'text'],
                    ['name' => 'position', 'label' => 'Jabatan', 'type' => 'text'],
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['male' => 'Laki-Laki', 'female' => 'Perempuan']],
                    ['name' => 'birthplace', 'label' => 'Tempat Lahir', 'type' => 'text'],
                    ['name' => 'birthdate', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'religion', 'label' => 'Agama', 'type' => 'text'],
                    ['name' => 'qualification', 'label' => 'Pendidikan', 'type' => 'text'],
                    ['name' => 'employment_status', 'label' => 'Status Kepegawaian', 'type' => 'text'],
                    ['name' => 'specialization', 'label' => 'Spesialisasi', 'type' => 'text'],
                    ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'full' => true],
                    ['name' => 'remarks', 'label' => 'Sambutan / Catatan', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'directory' => 'headmaster', 'full' => true],
                ],
            ],
            'administration-officers' => [
                'group' => 'Kepegawaian',
                'label' => 'Tenaga Kependidikan',
                'singular' => 'Tenaga Kependidikan',
                'model' => AdministrationOfficer::class,
                'search' => ['name', 'nip', 'position'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama'],
                    ['key' => 'nip', 'label' => 'NIP'],
                    ['key' => 'position', 'label' => 'Jabatan'],
                    ['key' => 'employment_status', 'label' => 'Status'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'nip', 'label' => 'NIP', 'type' => 'text'],
                    ['name' => 'position', 'label' => 'Jabatan', 'type' => 'text'],
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['male' => 'Laki-Laki', 'female' => 'Perempuan']],
                    ['name' => 'birthplace', 'label' => 'Tempat Lahir', 'type' => 'text'],
                    ['name' => 'birthdate', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'religion', 'label' => 'Agama', 'type' => 'text'],
                    ['name' => 'employment_status', 'label' => 'Status Kepegawaian', 'type' => 'text'],
                    ['name' => 'qualification', 'label' => 'Pendidikan', 'type' => 'text'],
                    ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date'],
                    ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date'],
                    ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'full' => true],
                    ['name' => 'remarks', 'label' => 'Catatan', 'type' => 'textarea', 'full' => true],
                ],
            ],

            // === MANAJEMEN PPDB ===
            'enrollment-periods' => [
                'group' => 'Manajemen PPDB',
                'label' => 'Gelombang PPDB',
                'singular' => 'Gelombang PPDB',
                'model' => EnrollmentPeriod::class,
                'search' => ['period_name', 'status'],
                'columns' => [
                    ['key' => 'period_name', 'label' => 'Gelombang'],
                    ['key' => 'start_date', 'label' => 'Mulai'],
                    ['key' => 'end_date', 'label' => 'Selesai'],
                    ['key' => 'quota', 'label' => 'Kuota'],
                    ['key' => 'applicants_count', 'label' => 'Pendaftar'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'period_name', 'label' => 'Nama Gelombang', 'type' => 'text', 'required' => true],
                    ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date', 'required' => true],
                    ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date', 'required' => true],
                    ['name' => 'quota', 'label' => 'Kuota', 'type' => 'number', 'required' => true],
                    ['name' => 'applicants_count', 'label' => 'Jumlah Pendaftar', 'type' => 'number', 'default' => 0],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'default' => 'Open', 'options' => ['Open' => 'Dibuka', 'Closed' => 'Ditutup']],
                    ['name' => 'image', 'label' => 'Poster / Banner', 'type' => 'image', 'directory' => 'ppdb', 'full' => true],
                ],
            ],
            'registration-students' => [
                'group' => 'Manajemen PPDB',
                'label' => 'Pendaftar PPDB',
                'singular' => 'Pendaftar PPDB',
                'model' => RegistrationStudent::class,
                'with' => ['enrollments'],
                'search' => ['registration_number', 'full_name', 'nisn', 'email', 'phone_number'],
                'columns' => [
                    ['key' => 'registration_number', 'label' => 'No. Registrasi'],
                    ['key' => 'full_name', 'label' => 'Nama Lengkap'],
                    ['key' => 'nisn', 'label' => 'NISN'],
                    ['key' => 'enrollments.period_name', 'label' => 'Gelombang'],
                    ['key' => 'phone_number', 'label' => 'HP'],
                    ['key' => 'registration_status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'registration_number', 'label' => 'No. Registrasi', 'type' => 'text', 'required' => true],
                    ['name' => 'enrollment_period_id', 'label' => 'Gelombang', 'type' => 'relation', 'model' => EnrollmentPeriod::class, 'label_col' => 'period_name', 'required' => true],
                    ['name' => 'full_name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'nisn', 'label' => 'NISN', 'type' => 'text'],
                    ['name' => 'nik', 'label' => 'NIK', 'type' => 'text'],
                    ['name' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan']],
                    ['name' => 'birthplace', 'label' => 'Tempat Lahir', 'type' => 'text'],
                    ['name' => 'birthdate', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'phone_number', 'label' => 'No. HP', 'type' => 'text'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'previous_school_name', 'label' => 'Asal Sekolah', 'type' => 'text'],
                    ['name' => 'registration_status', 'label' => 'Status Verifikasi', 'type' => 'select', 'required' => true, 'default' => 'Pending', 'options' => ['Pending' => 'Menunggu Verifikasi', 'Accepted' => 'Diterima', 'Rejected' => 'Ditolak']],
                    ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'full' => true],
                ],
            ],

            // === MANAJEMEN WEBSITE ===
            'posts' => [
                'group' => 'Manajemen Website',
                'label' => 'Artikel & Berita',
                'singular' => 'Artikel',
                'model' => Post::class,
                'with' => ['category', 'author'],
                'slug_from' => 'title',
                'search' => ['title', 'slug'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Cover', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'Judul', 'limit' => 45],
                    ['key' => 'category.name', 'label' => 'Kategori', 'badge' => true],
                    ['key' => 'author.name', 'label' => 'Penulis'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Artikel', 'type' => 'text', 'required' => true, 'full' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'category_id', 'label' => 'Kategori', 'type' => 'relation', 'model' => Category::class, 'label_col' => 'name', 'required' => true],
                    ['name' => 'author_id', 'label' => 'Penulis', 'type' => 'relation', 'model' => Author::class, 'label_col' => 'name', 'required' => true],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'published', 'options' => ['published' => 'Published', 'draft' => 'Draft']],
                    ['name' => 'description', 'label' => 'Isi Artikel (HTML/Teks)', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Gambar Cover', 'type' => 'image', 'directory' => 'posts', 'full' => true],
                ],
            ],
            'categories' => [
                'group' => 'Manajemen Website',
                'label' => 'Kategori Blog',
                'singular' => 'Kategori',
                'model' => Category::class,
                'slug_from' => 'name',
                'search' => ['name', 'slug'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama Kategori'],
                    ['key' => 'slug', 'label' => 'Slug'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                ],
            ],
            'authors' => [
                'group' => 'Manajemen Website',
                'label' => 'Penulis',
                'singular' => 'Penulis',
                'model' => Author::class,
                'slug_from' => 'name',
                'search' => ['name', 'email'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Nama Penulis'],
                    ['key' => 'email', 'label' => 'Email'],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama Penulis', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'directory' => 'authors', 'full' => true],
                ],
            ],
            'comments' => [
                'group' => 'Manajemen Website',
                'label' => 'Komentar',
                'singular' => 'Komentar',
                'model' => Comment::class,
                'with' => ['post'],
                'search' => ['name', 'email', 'description'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Pengirim'],
                    ['key' => 'post.title', 'label' => 'Artikel', 'limit' => 35],
                    ['key' => 'description', 'label' => 'Komentar', 'limit' => 45],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'post_id', 'label' => 'Artikel', 'type' => 'relation', 'model' => Post::class, 'label_col' => 'title', 'required' => true],
                    ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'approved', 'options' => ['approved' => 'Disetujui', 'pending' => 'Pending', 'rejected' => 'Ditolak']],
                    ['name' => 'description', 'label' => 'Isi Komentar', 'type' => 'textarea', 'full' => true],
                ],
            ],
            'home-sliders' => [
                'group' => 'Manajemen Website',
                'label' => 'Home Slider',
                'singular' => 'Slider',
                'model' => HomeSlider::class,
                'search' => ['title', 'description'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Banner', 'type' => 'image'],
                    ['key' => 'title', 'label' => 'Judul'],
                    ['key' => 'link', 'label' => 'Tautan'],
                ],
                'fields' => [
                    ['name' => 'title', 'label' => 'Judul Slider', 'type' => 'text', 'required' => true],
                    ['name' => 'link', 'label' => 'Link Tujuan', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Gambar Banner', 'type' => 'image', 'directory' => 'sliders', 'full' => true],
                ],
            ],
            'testimonials' => [
                'group' => 'Manajemen Website',
                'label' => 'Testimoni',
                'singular' => 'Testimoni',
                'model' => Testimonial::class,
                'search' => ['name', 'status_position', 'content'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Foto', 'type' => 'image'],
                    ['key' => 'name', 'label' => 'Nama'],
                    ['key' => 'status_position', 'label' => 'Status / Jabatan'],
                    ['key' => 'content', 'label' => 'Isi Testimoni', 'limit' => 50],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                    ['name' => 'status_position', 'label' => 'Status / Jabatan', 'type' => 'text'],
                    ['name' => 'content', 'label' => 'Isi Testimoni', 'type' => 'textarea', 'required' => true, 'full' => true],
                    ['name' => 'image', 'label' => 'Foto', 'type' => 'image', 'directory' => 'testimonials', 'full' => true],
                ],
            ],
            'messages' => [
                'group' => 'Manajemen Website',
                'label' => 'Pesan Masuk',
                'singular' => 'Pesan',
                'model' => Message::class,
                'search' => ['name', 'email', 'no_telp', 'message'],
                'columns' => [
                    ['key' => 'name', 'label' => 'Pengirim'],
                    ['key' => 'email', 'label' => 'Email'],
                    ['key' => 'no_telp', 'label' => 'No. Telp'],
                    ['key' => 'message', 'label' => 'Pesan', 'limit' => 55],
                ],
                'fields' => [
                    ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['name' => 'no_telp', 'label' => 'No. Telepon', 'type' => 'text'],
                    ['name' => 'message', 'label' => 'Isi Pesan', 'type' => 'textarea', 'required' => true, 'full' => true],
                ],
            ],

            // === MANAJEMEN EVENT ===
            'events' => [
                'group' => 'Manajemen Event',
                'label' => 'Data Event',
                'singular' => 'Event',
                'model' => Event::class,
                'slug_from' => 'event_name',
                'search' => ['event_name', 'slug'],
                'columns' => [
                    ['key' => 'image', 'label' => 'Poster', 'type' => 'image'],
                    ['key' => 'event_name', 'label' => 'Nama Event'],
                    ['key' => 'start_date', 'label' => 'Mulai'],
                    ['key' => 'end_date', 'label' => 'Selesai'],
                    ['key' => 'status', 'label' => 'Status', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'event_name', 'label' => 'Nama Event', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'event_category_id', 'label' => 'Kategori Event', 'type' => 'relation', 'model' => EventCategory::class, 'label_col' => 'category_name'],
                    ['name' => 'event_location_id', 'label' => 'Lokasi Event', 'type' => 'relation', 'model' => EventLocation::class, 'label_col' => 'location_name'],
                    ['name' => 'start_date', 'label' => 'Tanggal Mulai', 'type' => 'date'],
                    ['name' => 'end_date', 'label' => 'Tanggal Selesai', 'type' => 'date'],
                    ['name' => 'start_time', 'label' => 'Jam Mulai', 'type' => 'time'],
                    ['name' => 'end_time', 'label' => 'Jam Selesai', 'type' => 'time'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'default' => 'upcoming', 'options' => ['upcoming' => 'Akan Datang', 'ongoing' => 'Berlangsung', 'completed' => 'Selesai']],
                    ['name' => 'link', 'label' => 'Link Pendaftaran / Info', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                    ['name' => 'image', 'label' => 'Poster', 'type' => 'image', 'directory' => 'events', 'full' => true],
                ],
            ],
            'event-categories' => [
                'group' => 'Manajemen Event',
                'label' => 'Kategori Event',
                'singular' => 'Kategori Event',
                'model' => EventCategory::class,
                'slug_from' => 'category_name',
                'search' => ['category_name'],
                'columns' => [
                    ['key' => 'category_name', 'label' => 'Nama Kategori'],
                    ['key' => 'slug', 'label' => 'Slug'],
                ],
                'fields' => [
                    ['name' => 'category_name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                ],
            ],
            'event-locations' => [
                'group' => 'Manajemen Event',
                'label' => 'Lokasi Event',
                'singular' => 'Lokasi Event',
                'model' => EventLocation::class,
                'slug_from' => 'location_name',
                'search' => ['location_name'],
                'columns' => [
                    ['key' => 'location_name', 'label' => 'Nama Lokasi'],
                    ['key' => 'slug', 'label' => 'Slug'],
                ],
                'fields' => [
                    ['name' => 'location_name', 'label' => 'Nama Lokasi', 'type' => 'text', 'required' => true],
                    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
                    ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'full' => true],
                ],
            ],

            // === PENGGUNA ===
            'users' => [
                'group' => 'Pengguna',
                'label' => 'Pengguna',
                'singular' => 'Pengguna',
                'model' => User::class,
                'search' => ['username', 'name', 'email', 'role'],
                'columns' => [
                    ['key' => 'username', 'label' => 'Username'],
                    ['key' => 'name', 'label' => 'Nama Lengkap'],
                    ['key' => 'email', 'label' => 'Email'],
                    ['key' => 'role', 'label' => 'Role', 'badge' => true],
                ],
                'fields' => [
                    ['name' => 'username', 'label' => 'Username', 'type' => 'text', 'required' => true],
                    ['name' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text', 'required' => true],
                    ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                    ['name' => 'password', 'label' => 'Password (kosongkan jika tidak ubah)', 'type' => 'password'],
                    ['name' => 'role', 'label' => 'Role Akses', 'type' => 'select', 'required' => true, 'default' => 'users', 'options' => User::roleOptions()],
                ],
            ],
        ];
    }

    public static function get(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    public static function groupedForNavigation(): array
    {
        $grouped = [];
        foreach (self::all() as $slug => $config) {
            $grouped[$config['group']][$slug] = $config;
        }

        return $grouped;
    }
}
