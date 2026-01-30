<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KamarResource\Pages;
use App\Models\Kamar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder; // Import Builder

class KamarResource extends Resource
{
    protected static ?string $model = Kamar::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';
    protected static ?string $modelLabel = 'Kamar Kos';
    protected static ?string $pluralModelLabel = 'Daftar Kamar Kos';
    protected static ?string $navigationGroup = 'Data Master';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nomor_kamar')
                    ->required()
                    ->unique(ignoreRecord: true) // Pastikan unik saat membuat dan mengedit
                    ->maxLength(255)
                    ->label('Nomor Kamar'),
                Forms\Components\Select::make('tipe_kamar')
                    ->options([
                        'Tipe A' => 'Tipe A',
                        'Tipe B' => 'Tipe B',
                    ])
                    ->required()
                    ->label('Tipe Kamar'),
                Forms\Components\TextInput::make('harga_sewa')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0) // Harga tidak boleh negatif
                    ->label('Harga Sewa (per Periode)'),
                Forms\Components\Select::make('status_ketersediaan')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Terisi' => 'Terisi',
                        'Maintenance' => 'Maintenance',
                    ])
                    ->required()
                    ->label('Status Ketersediaan')
                    ->default('Tersedia'), // Default saat membuat kamar baru
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_kamar')
                    ->searchable()
                    ->sortable()
                    ->label('Nomor Kamar'),
                Tables\Columns\TextColumn::make('tipe_kamar')
                    ->searchable()
                    ->sortable()
                    ->label('Tipe Kamar'),
                Tables\Columns\TextColumn::make('harga_sewa')
                    ->money('IDR') // Format sebagai mata uang Rupiah
                    ->sortable()
                    ->label('Harga Sewa'),
                Tables\Columns\TextColumn::make('status_ketersediaan')
                    ->badge() // Menampilkan sebagai badge dengan warna berbeda
                    ->color(fn (string $state): string => match ($state) {
                        'Tersedia' => 'success',
                        'Terisi' => 'danger',
                        'Maintenance' => 'warning',
                        default => 'gray',
                    })
                    ->searchable()
                    ->label('Status'),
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
                Tables\Columns\TextColumn::make('deleted_at') // Menampilkan kolom deleted_at
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dihapus Pada'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_ketersediaan')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Terisi' => 'Terisi',
                        'Maintenance' => 'Maintenance',
                    ])
                    ->label('Filter Status'),
                Tables\Filters\TrashedFilter::make() // Filter untuk melihat data yang di-soft delete
                    ->label('Tampilkan Data Dihapus'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->deleted_at === null), // Sembunyikan jika sudah soft delete

                Tables\Actions\DeleteAction::make(),

                Tables\Actions\RestoreAction::make(),

                Tables\Actions\ForceDeleteAction::make()
                    ->visible(fn ($record) => $record->deleted_at !== null), // Hanya muncul untuk data soft delete
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(), // Ini juga akan melakukan soft delete
                    Tables\Actions\RestoreBulkAction::make(), // Untuk mengembalikan banyak data
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
        {
            return parent::getEloquentQuery()->withTrashed();
        }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKamars::route('/'),
            'create' => Pages\CreateKamar::route('/create'),
            'edit' => Pages\EditKamar::route('/{record}/edit'),
        ];
    }
}