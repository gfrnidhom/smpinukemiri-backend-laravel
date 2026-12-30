<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Outerweb\Settings\Models\Setting;

#[Layout('layouts.attendance')]
class SettingsManager extends Component
{
    use WithFileUploads;

    #[Locked]
    public string $section = 'general';
    public array $values = [];
    public array $uploads = [];
    public ?string $flashMessage = null;

    public static function sections(): array
    {
        return [
            'general' => [
                'title' => 'Pengaturan Umum Website',
                'fields' => [
                    ['key' => 'site_name', 'label' => 'Nama Situs', 'type' => 'text'],
                    ['key' => 'admin_email', 'label' => 'Email Administrator', 'type' => 'email'],
                    ['key' => 'site_copyright', 'label' => 'Copyright', 'type' => 'text'],
                    ['key' => 'maintenance_mode', 'label' => 'Mode Pemeliharaan', 'type' => 'select', 'options' => ['in_active' => 'Tidak Aktif', 'active' => 'Aktif']],
                    ['key' => 'site_tagline', 'label' => 'Tagline', 'type' => 'textarea', 'full' => true],
                    ['key' => 'description_sort', 'label' => 'Deskripsi Singkat Sekolah', 'type' => 'textarea', 'full' => true],
                    ['key' => 'first_site_logo', 'label' => 'Logo Utama Website', 'type' => 'image'],
                    ['key' => 'two_site_logo', 'label' => 'Logo Kedua Website', 'type' => 'image'],
                    ['key' => 'hero_bg_image', 'label' => 'Gambar Background Hero (Beranda)', 'type' => 'image'],
                    ['key' => 'home_image', 'label' => 'Gambar Halaman Utama (Cadangan)', 'type' => 'image'],
                ],
            ],
            'about' => [
                'title' => 'Pengaturan Tentang Kami',
                'fields' => [
                    ['key' => 'vision', 'label' => 'Visi Sekolah', 'type' => 'textarea', 'full' => true],
                    ['key' => 'mission', 'label' => 'Misi Sekolah', 'type' => 'textarea', 'full' => true],
                    ['key' => 'school_history', 'label' => 'Sejarah Sekolah', 'type' => 'textarea', 'full' => true],
                    ['key' => 'school_image', 'label' => 'Gambar Sekolah 1', 'type' => 'image'],
                    ['key' => 'school_image2', 'label' => 'Gambar Sekolah 2', 'type' => 'image'],
                    ['key' => 'school_image3', 'label' => 'Gambar Sekolah 3', 'type' => 'image'],
                    ['key' => 'school_image4', 'label' => 'Gambar Sekolah 4', 'type' => 'image'],
                    ['key' => 'school_image5', 'label' => 'Gambar Sekolah 5', 'type' => 'image'],
                ],
            ],
            'contact' => [
                'title' => 'Pengaturan Kontak Kami',
                'fields' => [
                    ['key' => 'email', 'label' => 'Email', 'type' => 'email'],
                    ['key' => 'no_telp', 'label' => 'Nomor Handphone', 'type' => 'text'],
                    ['key' => 'address', 'label' => 'Alamat Sekolah', 'type' => 'textarea', 'full' => true],
                    ['key' => 'google_maps_link', 'label' => 'Link Google Maps', 'type' => 'text', 'full' => true],
                    ['key' => 'youtube_url', 'label' => 'Link YouTube', 'type' => 'text'],
                    ['key' => 'instagram_url', 'label' => 'Instagram', 'type' => 'text'],
                    ['key' => 'facebook_url', 'label' => 'Facebook', 'type' => 'text'],
                    ['key' => 'tiktok_url', 'label' => 'TikTok', 'type' => 'text'],
                    ['key' => 'video_youtube1', 'label' => 'Video YouTube 1', 'type' => 'text'],
                    ['key' => 'video_youtube2', 'label' => 'Video YouTube 2', 'type' => 'text'],
                ],
            ],
            'attendance' => [
                'title' => 'Pengaturan Absensi & Notifikasi WhatsApp',
                'fields' => [
                    ['key' => 'attendance_check_in_time', 'label' => 'Jam Masuk Sekolah', 'type' => 'time', 'default' => '07:00'],
                    ['key' => 'attendance_check_out_time', 'label' => 'Jam Pulang Sekolah', 'type' => 'time', 'default' => '14:00'],
                    ['key' => 'attendance_late_tolerance_minutes', 'label' => 'Toleransi Terlambat (Menit)', 'type' => 'number', 'min' => 0, 'max' => 120, 'default' => '15'],
                    ['key' => 'attendance_wa_enabled', 'label' => 'Aktifkan Notifikasi WhatsApp Orang Tua', 'type' => 'select', 'default' => '0', 'options' => ['0' => 'Tidak Aktif', '1' => 'Aktif']],
                    ['key' => 'attendance_wa_endpoint', 'label' => 'URL API Gateway WhatsApp (mis. https://api.fonnte.com/send)', 'type' => 'text', 'full' => true],
                    ['key' => 'attendance_wa_token', 'label' => 'API Token / Secret Key Gateway WhatsApp', 'type' => 'text', 'full' => true],
                    ['key' => 'attendance_wa_template', 'label' => 'Template Pesan WA (Placeholder: {nama}, {nis}, {kelas}, {status}, {tanggal}, {jam})', 'type' => 'textarea', 'full' => true],
                ],
            ],
        ];
    }

    public function mount(string $section = 'general'): void
    {
        Gate::authorize('manage-settings');
        abort_unless(isset(self::sections()[$section]), 404);

        $this->section = $section;
        $this->loadValues();
    }

    protected function loadValues(): void
    {
        $config = self::sections()[$this->section];
        foreach ($config['fields'] as $field) {
            $key = $field['key'];
            $stored = Setting::get($key);
            $this->values[$key] = ($stored !== null && $stored !== '') ? $stored : ($field['default'] ?? '');
        }
    }

    public function save(): void
    {
        Gate::authorize('manage-settings');
        $config = self::sections()[$this->section];

        foreach ($config['fields'] as $field) {
            $key = $field['key'];
            if ($field['type'] === 'image') {
                if (! empty($this->uploads[$key])) {
                    $path = $this->uploads[$key]->store('settings', 'public');
                    Setting::set($key, $path);
                    $this->values[$key] = $path;
                }
            } else {
                Setting::set($key, $this->values[$key] ?? '');
            }
        }

        $this->uploads = [];
        $this->flashMessage = 'Pengaturan berhasil disimpan.';
    }

    public function render()
    {
        $config = self::sections()[$this->section];

        return view('livewire.admin.settings-manager', [
            'config' => $config,
        ])->title($config['title']);
    }
}
