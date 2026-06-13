<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengguna')
                    ->description('Data utama akun yang digunakan untuk login ke sistem.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->placeholder('Contoh: Staff Gudang')
                            ->helperText('Masukkan nama lengkap pengguna.')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('username')
                            ->label('Username')
                            ->placeholder('Contoh: staffgudang')
                            ->helperText('Username harus unik dan tanpa spasi.')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(100),

                        TextInput::make('email')
                            ->label('Email')
                            ->placeholder('contoh@email.com')
                            ->helperText('Email digunakan untuk login, verifikasi akun, dan reset password.')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Keamanan Akun')
                    ->description('Atur password, role, status akun, dan verifikasi email.')
                    ->schema([
                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->revealable()
                            ->helperText('Kosongkan password saat edit jika tidak ingin mengubah password.')
                            ->required(fn(string $operation): bool => $operation === 'create')
                            ->dehydrated(fn(?string $state): bool => filled($state))
                            ->maxLength(255),

                        Select::make('role')
                            ->label('Role')
                            ->helperText('Admin memiliki akses penuh. Staff Gudang hanya mengelola data gudang.')
                            ->options([
                                'admin' => 'Admin',
                                'staff_gudang' => 'Staff Gudang',
                            ])
                            ->required()
                            ->native(false),

                        Toggle::make('is_active')
                            ->label('Akun Aktif')
                            ->helperText('Nonaktifkan jika pengguna tidak boleh login ke sistem.')
                            ->default(true),

                        Toggle::make('email_verified_at')
                            ->label('Email Terverifikasi')
                            ->helperText('Aktifkan jika admin ingin langsung memverifikasi email pengguna.')
                            ->dehydrateStateUsing(fn(bool $state) => $state ? now() : null)
                            ->formatStateUsing(fn($state) => filled($state))
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
