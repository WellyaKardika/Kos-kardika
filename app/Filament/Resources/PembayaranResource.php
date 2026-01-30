<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembayaranResource\Pages;
use App\Filament\Resources\PembayaranResource\RelationManagers;
use App\Models\Pembayaran;
use App\Models\Sewa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;

// Import untuk Excel Export
use App\Exports\PembayaranExport;
use Maatwebsite\Excel\Facades\Excel; // Pastikan Facade ini di-import

class PembayaranResource extends Resource
{
    protected static ?string $model = Pembayaran::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $modelLabel = 'Data Pembayaran';
    protected static ?string $pluralModelLabel = 'Daftar Pembayaran';
    protected static ?string $navigationGroup = 'Transaksi / Operasional';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_sewa')
                    ->label('Sewa Terkait')
                    ->options(
                        Sewa::with(['penghuni', 'kamar'])
                            ->get()
                            ->mapWithKeys(function ($sewa) {
                                return [$sewa->id_sewa => $sewa->penghuni->nama . ' - ' . $sewa->kamar->nomor_kamar . ' (' . $sewa->tanggal_mulai_sewa->format('d/m/Y') . ')'];
                            })
                    )
                    ->searchable()
                    ->required()
                    ->placeholder('Pilih transaksi sewa')
                    ->disabled(),
                DatePicker::make('tanggal_pembayaran')
                    ->required()
                    ->native(false)
                    ->label('Tanggal Pembayaran')
                    ->disabled(),
                Forms\Components\TextInput::make('jumlah_pembayaran')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0)
                    ->label('Jumlah Pembayaran')
                    ->disabled(),
                Forms\Components\TextInput::make('periode_pembayaran')
                    ->required()
                    ->maxLength(255)
                    ->label('Periode Pembayaran (contoh: Juni 2025, Bulan ke-1)')
                    ->disabled(),
                Forms\Components\Select::make('status_pembayaran')
                    ->options([
                        'Lunas' => 'Lunas',
                        'Belum Lunas' => 'Belum Lunas',
                        'Jatuh Tempo' => 'Jatuh Tempo',
                        'Batal' => 'Batal',
                    ])
                    ->required()
                    ->label('Status Pembayaran')
                    ->default('Lunas')
                    ->disabled(),
                FileUpload::make('bukti_pembayaran')
                    ->label('Bukti Pembayaran')
                    ->image() // Hanya menerima file gambar
                    ->directory('bukti-pembayaran') // Disimpan di storage/app/public/bukti-pembayaran
                    ->disk('public') // Gunakan disk 'public'
                    ->nullable() // Bukti pembayaran bisa opsional di form utama
                    ->columnSpanFull()
                    ->openable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sewa.penghuni.nama')
                    ->searchable()
                    ->sortable()
                    ->label('Penghuni'),
                Tables\Columns\TextColumn::make('sewa.kamar.nomor_kamar')
                    ->searchable()
                    ->sortable()
                    ->label('No. Kamar'),
                Tables\Columns\TextColumn::make('tanggal_pembayaran')
                    ->date('d F Y')
                    ->sortable()
                    ->label('Tgl Pembayaran'),
                Tables\Columns\TextColumn::make('jumlah_pembayaran')
                    ->money('IDR')
                    ->sortable()
                    ->label('Jumlah'),
                Tables\Columns\TextColumn::make('periode_pembayaran')
                    ->searchable()
                    ->label('Periode'),
                Tables\Columns\TextColumn::make('status_pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Lunas' => 'success',
                        'Belum Lunas' => 'warning',
                        'Jatuh Tempo' => 'danger',
                        'Batal' => 'gray', // Warna untuk status 'Batal'
                        default => 'gray',
                    })
                    ->searchable()
                    ->label('Status'),
                // Tables\Columns\ImageColumn::make('bukti_pembayaran')
                //     ->label('Bukti')
                //     ->circular(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Dibuat Pada'),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Dihapus Pada'),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('id_sewa')
                    ->label('Filter Sewa')
                    ->options(
                        Sewa::with(['penghuni', 'kamar'])
                            ->get()
                            ->mapWithKeys(function ($sewa) {
                                return [$sewa->id_sewa => $sewa->penghuni->nama . ' - ' . $sewa->kamar->nomor_kamar];
                            })
                    )
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status_pembayaran')
                    ->options([
                        'Lunas' => 'Lunas',
                        'Belum Lunas' => 'Belum Lunas',
                        'Jatuh Tempo' => 'Jatuh Tempo',
                        'Batal' => 'Batal', // Pastikan 'Batal' ada di filter
                    ])
                    ->label('Filter Status Pembayaran'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->deleted_at === null),
                Tables\Actions\ForceDeleteAction::make()
                    ->visible(fn ($record) => $record->deleted_at !== null),
                // Tables\Actions\RestoreAction::make()
                //     ->hidden(fn (Pembayaran $record): bool => $record->status_pembayaran === 'Batal'),
                Tables\Actions\Action::make('markAsLunas')
                    ->label('Tandai Lunas')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->hidden(fn (Pembayaran $record): bool => $record->status_pembayaran === 'Lunas' || $record->status_pembayaran === 'Batal') // <--- Sembunyikan jika statusnya 'Lunas' atau 'Batal'
                    ->form([
                        FileUpload::make('bukti_pembayaran')
                            ->label('Unggah Bukti Pembayaran')
                            ->image()
                            ->directory('bukti-pembayaran-lunas')
                            ->disk('public')
                            ->required(),
                    ])
                    ->action(function (Pembayaran $record, array $data) {
                        $record->status_pembayaran = 'Lunas';
                        $record->bukti_pembayaran = $data['bukti_pembayaran'];
                        $record->save();

                        Notification::make()
                            ->title('Pembayaran berhasil ditandai sebagai Lunas dan bukti tersimpan!')
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\Action::make('exportExcel')
                    ->label('Export ke Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->form([
                        DatePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->native(false)
                            ->nullable(),
                        DatePicker::make('end_date')
                            ->label('Tanggal Akhir')
                            ->native(false)
                            ->nullable(),
                    ])
                    ->action(function (array $data) {
                        $startDate = $data['start_date'];
                        $endDate = $data['end_date'];
                        return Excel::download(new PembayaranExport($startDate, $endDate), 'laporan_pembayaran_kos.xlsx');
                    }),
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

    // Metode untuk mencegah penghapusan data
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPembayarans::route('/'),
            // 'create' => Pages\CreatePembayaran::route('/create'),
            'edit' => Pages\EditPembayaran::route('/{record}/edit'),
        ];
    }
}
