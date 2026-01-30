<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenghuniResource\Pages;
use App\Filament\Resources\PenghuniResource\RelationManagers;
use App\Models\Penghuni;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class PenghuniResource extends Resource
{
    protected static ?string $model = Penghuni::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $modelLabel = 'Data Penghuni';
    protected static ?string $pluralModelLabel = 'Daftar Penghuni';
    protected static ?string $navigationGroup = 'Data Master';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Lengkap'),
                Forms\Components\TextInput::make('no_telepon')
                    ->tel()
                    ->maxLength(255)
                    ->nullable()
                    ->label('Nomor Telepon'),
                FileUpload::make('foto_ktp')
                    ->image()
                    ->disk('public')
                    ->directory('ktp')
                    ->nullable()
                    ->label('Foto KTP'),
                DatePicker::make('tanggal_masuk')
                    ->required()
                    ->native(false)
                    ->label('Tanggal Masuk'),
                DatePicker::make('tanggal_keluar')
                    ->nullable()
                    ->native(false)
                    ->label('Tanggal Keluar'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Penghuni'),
                Tables\Columns\TextColumn::make('no_telepon')
                    ->searchable()
                    ->label('No. Telepon'),
                Tables\Columns\ImageColumn::make('foto_ktp')
                    ->label('Foto KTP'),
                Tables\Columns\TextColumn::make('tanggal_masuk')
                    ->date('d F Y')
                    ->sortable()
                    ->label('Tgl Masuk'),
                // Perbaikan pada kolom tanggal_keluar
                Tables\Columns\TextColumn::make('tanggal_keluar')
                    ->sortable()
                    ->label('Tgl Keluar')
                    // Menggunakan formatStateUsing untuk menangani null/kosong
                    ->formatStateUsing(function (?string $state): string {
                        // Jika state (tanggal_keluar) null atau kosong, tampilkan "Belum Keluar"
                        if (is_null($state) || empty($state)) {
                            return 'Belum Keluar';
                        }
                        // Jika ada tanggal, format sebagai tanggal
                        try {
                            return \Carbon\Carbon::parse($state)->format('d F Y');
                        } catch (\Exception $e) {
                            // Tangani jika string bukan format tanggal yang valid (misalnya, data lama yang salah)
                            return $state; // Tampilkan apa adanya jika tidak bisa di-parse
                        }
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dibuat Pada'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Diperbarui Pada'),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dihapus Pada'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make()
                    ->label('Tampilkan Data Dihapus'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->deleted_at === null),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\RestoreAction::make(),
                Tables\Actions\ForceDeleteAction::make()
                    ->visible(fn ($record) => $record->deleted_at !== null), // Hanya muncul untuk data soft delete
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
        {
            return parent::getEloquentQuery()->withTrashed();
        }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPenghunis::route('/'),
            'create' => Pages\CreatePenghuni::route('/create'),
            'edit' => Pages\EditPenghuni::route('/{record}/edit'),
        ];
    }
}
