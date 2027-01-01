<?php

namespace App\Livewire\Admin;

use App\Actions\Students\ImportStudentsFromSpreadsheetAction;
use App\Models\Teacher;
use App\Services\TeacherAccountService;
use App\Support\AdminResourceRegistry;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.attendance')]
class ResourceManager extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Locked]
    public string $resource;
    public string $search = '';
    public bool $showModal = false;
    #[Locked]
    public ?int $editingId = null;
    public array $form = [];
    public array $uploads = [];
    public ?string $flashMessage = null;
    public bool $showImportModal = false;
    public $importFile = null;
    public ?array $importSummary = null;

    public function mount(string $resource): void
    {
        Gate::authorize('manage-admin-resources');
        abort_unless(AdminResourceRegistry::get($resource) !== null, 404);

        $this->resource = $resource;
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function getConfigProperty(): array
    {
        return AdminResourceRegistry::get($this->resource) ?? [];
    }

    public function openCreate(): void
    {
        Gate::authorize('manage-admin-resources');
        $this->resetValidation();
        $this->editingId = null;
        $this->uploads = [];
        $this->form = [];

        foreach ($this->config['fields'] as $field) {
            $this->form[$field['name']] = $field['default'] ?? '';
        }

        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        Gate::authorize('manage-admin-resources');
        $this->resetValidation();
        $this->uploads = [];
        $modelClass = $this->config['model'];
        $record = $modelClass::findOrFail($id);

        $this->editingId = $record->id;
        $this->form = [];

        foreach ($this->config['fields'] as $field) {
            $name = $field['name'];
            if ($field['type'] === 'password') {
                $this->form[$name] = '';
            } else {
                $val = $record->{$name};
                if ($val instanceof \Carbon\CarbonInterface) {
                    $val = $val->toDateString();
                }
                $this->form[$name] = $val ?? '';
            }
        }

        $this->showModal = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-admin-resources');
        $config = $this->config;
        $rules = [];

        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            $fieldRules = [];

            if (! empty($field['required'])) {
                if ($field['type'] === 'password' && $this->editingId) {
                    $fieldRules[] = 'nullable';
                } else {
                    $fieldRules[] = 'required';
                }
            } else {
                $fieldRules[] = 'nullable';
            }

            if ($field['type'] === 'email') {
                $fieldRules[] = 'email';
            }

            if ($field['type'] === 'image') {
                $rules["uploads.{$name}"] = ['nullable', 'image', 'max:5120'];
            } else {
                $rules["form.{$name}"] = $fieldRules;
            }
        }

        $this->validate($rules);

        $payload = [];
        foreach ($config['fields'] as $field) {
            $name = $field['name'];

            if ($field['type'] === 'image') {
                if (! empty($this->uploads[$name])) {
                    $dir = $field['directory'] ?? 'uploads';
                    $payload[$name] = $this->uploads[$name]->store($dir, 'public');
                }
                continue;
            }

            $value = $this->form[$name] ?? null;
            if ($value === '') {
                $value = null;
            }

            if ($field['type'] === 'password') {
                if ($value !== null) {
                    $payload[$name] = Hash::make($value);
                } elseif (! $this->editingId) {
                    $payload[$name] = Hash::make('password123');
                }
                continue;
            }

            $payload[$name] = $value;
        }

        // Auto-generate slug if configured and blank
        if (! empty($config['slug_from']) && empty($payload['slug'])) {
            $source = (string) ($payload[$config['slug_from']] ?? '');
            if ($source !== '') {
                $payload['slug'] = Str::slug($source);
            }
        }

        $modelClass = $config['model'];

        if ($this->editingId) {
            $record = $modelClass::findOrFail($this->editingId);
            $record->update($payload);
            $this->flashMessage = "{$config['singular']} berhasil diperbarui.";
        } else {
            $modelClass::create($payload);
            $this->flashMessage = "{$config['singular']} baru berhasil ditambahkan.";
        }

        $this->showModal = false;
        $this->uploads = [];
    }

    public function deleteRecord(int $id): void
    {
        Gate::authorize('manage-admin-resources');
        $modelClass = $this->config['model'];
        $record = $modelClass::find($id);
        if ($record) {
            $record->delete();
            $this->flashMessage = "{$this->config['singular']} berhasil dihapus.";
        }
    }

    public function openImportModal(): void
    {
        Gate::authorize('manage-admin-resources');
        if ($this->resource !== 'students') {
            return;
        }

        $this->resetValidation();
        $this->importFile = null;
        $this->importSummary = null;
        $this->showImportModal = true;
    }

    public function downloadStudentTemplate(): StreamedResponse
    {
        Gate::authorize('manage-admin-resources');

        $binary = ImportStudentsFromSpreadsheetAction::buildTemplateXlsxBinary();

        return response()->streamDownload(function () use ($binary) {
            echo $binary;
        }, 'template-import-siswa-smpnu.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importStudents(): void
    {
        Gate::authorize('manage-admin-resources');
        if ($this->resource !== 'students') {
            return;
        }

        $this->validate([
            'importFile' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ], [
            'importFile.required' => 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
            'importFile.mimes' => 'Format file harus .xlsx atau .csv.',
            'importFile.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $ext = $this->importFile->getClientOriginalExtension();
        $summary = app(ImportStudentsFromSpreadsheetAction::class)->execute(
            $this->importFile->getRealPath(),
            $ext
        );

        $this->importSummary = $summary;
        $this->importFile = null;
        $this->flashMessage = "Import selesai: {$summary['created']} siswa baru, {$summary['updated']} diperbarui, {$summary['qr_generated']} QR Code dibuat otomatis.";
        $this->resetPage();
    }

    public function syncTeacherAccount(int $teacherId): void
    {
        Gate::authorize('manage-admin-resources');
        if ($this->resource !== 'teachers') {
            return;
        }

        $teacher = Teacher::find($teacherId);
        if (! $teacher) {
            return;
        }

        $service = app(TeacherAccountService::class);
        $defaultPwd = $service->defaultPasswordFor($teacher);
        $service->syncUserForTeacher($teacher, $defaultPwd);

        $this->flashMessage = "Akun login guru {$teacher->full_name} disinkronkan. Password default: {$defaultPwd}";
    }

    public function getRelationOptionsProperty(): array
    {
        $options = [];
        foreach ($this->config['fields'] as $field) {
            if ($field['type'] === 'relation') {
                $relModel = $field['model'];
                $labelCol = $field['label_col'];
                $options[$field['name']] = $relModel::query()->orderBy($labelCol)->pluck($labelCol, 'id')->toArray();
            }
        }

        return $options;
    }

    public function render()
    {
        $config = $this->config;
        $modelClass = $config['model'];

        $query = $modelClass::query();
        if (! empty($config['with'])) {
            $query->with($config['with']);
        }

        if (trim($this->search) !== '' && ! empty($config['search'])) {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($config, $term) {
                foreach ($config['search'] as $col) {
                    $q->orWhere($col, 'like', $term);
                }
            });
        }

        $records = $query->latest('id')->paginate(15);

        return view('livewire.admin.resource-manager', [
            'config' => $config,
            'records' => $records,
            'relationOptions' => $this->relationOptions,
        ])->title($config['label']);
    }
}
