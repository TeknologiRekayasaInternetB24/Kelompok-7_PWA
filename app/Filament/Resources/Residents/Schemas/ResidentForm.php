<?php

namespace App\Filament\Resources\Residents\Schemas;

use App\Models\Resident;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(150),
                TextInput::make('username')
                    ->label('Nama Akun (Username/NIM)')
                    ->required()
                    ->maxLength(50)
                    ->regex('/^[A-Za-z0-9._-]+$/')
                    ->validationMessages(['regex' => 'Hanya huruf, angka, titik, strip, dan garis bawah.'])
                    ->unique(
                        table: User::class,
                        column: 'username',
                        ignorable: fn (?Resident $record) => $record?->user,
                    )
                    ->helperText('Dipakai penghuni untuk login ke website.'),
                TextInput::make('password')
                    ->label('Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->minLength(8)
                    ->maxLength(100)
                    ->helperText('Minimal 8 karakter. Wajib saat membuat penghuni baru; kosongkan saat edit jika tidak ingin mengubah password.'),
                Select::make('room_id')
                    ->label('Kamar')
                    ->relationship('room', 'room_number'),
                TextInput::make('origin_city')
                    ->label('Asal Daerah / Kota')
                    ->required(),
                TextInput::make('campus')
                    ->label('Asal Kampus')
                    ->required(),
                TextInput::make('study_program')
                    ->label('Program Studi')
                    ->required(),
                TextInput::make('batch_year')
                    ->label('Angkatan')
                    ->required()
                    ->numeric(),
                DatePicker::make('move_in_date')
                    ->label('Tanggal Masuk'),
                DatePicker::make('study_end_date')
                    ->label('Perkiraan Selesai Studi'),
                DatePicker::make('move_out_date')
                    ->label('Tanggal Keluar'),
                Select::make('status')
                    ->label('Status')
                    ->options(['aktif' => 'Aktif', 'keluar' => 'Keluar'])
                    ->default('aktif')
                    ->required(),
            ]);
    }
}
