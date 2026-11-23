<?php

namespace App\Filament\Pages\Settings;

use Closure;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Outerweb\FilamentSettings\Filament\Pages\Settings as BaseSettings;

class Settings extends BaseSettings
{

    protected static ?string $navigationGroup = 'Manajemen Website';
    protected static ?int $navigationSort = 10;
    protected static ?string $navigationLabel = 'Pengaturan';

    public static function getNavigationLabel(): string
    {
        return 'Pengaturan';
    }

    public function getTitle(): string
    {
        return 'Pengaturan';
    }

    public function schema(): array|Closure
    {
        return [
            Tabs::make('Settings')
                ->schema([
                    Tabs\Tab::make('Umum')
                        ->schema([
                            TextInput::make('site_name')
                                ->label('Nama Situs')
                                ->required(),
                            RichEditor::make('site_tagline')
                                ->label('Tagline')
                                ->required(),
                            RichEditor::make('description_sort')
                                ->label('Deskripsi Singkat Sekolah')
                                ->required(),
                            TextInput::make('admin_email')
                                ->label('Email Administrator')
                                ->required(),

                            TextInput::make('site_copyright')
                                ->label('Copyright')
                                ->required(),
                            FileUpload::make('first_site_logo')
                                ->label('Logo Utama Website')
                                ->directory('settings')
                                ->required(),
                            FileUpload::make('two_site_logo')
                                ->label('Logo Kedua Website')
                                ->directory('settings')
                                ->required(),
                            FileUpload::make('hero_bg_image')
                                ->label('Gambar Background Hero (Beranda)')
                                ->helperText('Foto latar penuh di bagian atas beranda. Disarankan rasio 16:9 (min. 1920×1080px). Kosongkan untuk memakai gambar default.')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '16:9',
                                    '16:10',
                                    null,
                                ])
                                ->directory('settings')
                                ->maxSize(5120),
                            FileUpload::make('home_image')
                                ->label('Gambar Halaman Utama (Cadangan)')
                                ->image()
                                ->directory('settings'),
                            ToggleButtons::make('maintenance_mode')
                                ->label('Mode Pemeliharaan')
                                ->required()
                                ->inline()
                                ->options([
                                    'active' => 'Aktif',
                                    'in_active' => 'Tidak Aktif',
                                ])
                                ->icons([
                                    'active' => 'heroicon-o-pencil',
                                    'in_active' => 'heroicon-c-x-mark',
                                ]),

                        ]),

                ]),
        ];
    }
}
