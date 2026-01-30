<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SewaResource\Pages;
use App\Filament\Resources\SewaResource\RelationManagers;
use App\Models\Sewa;
use App\Models\Penghuni;
use App\Models\Kamar;
use App\Models\Pembayaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\HeaderActions\Action as TableHeaderAction; // Alias untuk Header Action di Table

// Import untuk Excel Export
use App\Exports\SewaExport;
use Maatwebsite\Excel\Facades\Excel; // Pastikan Facade ini di-import

// Import Action khusus untuk Notifikasi
use Filament\Notifications\Actions\Action as NotificationAction; // Alias untuk Action di Notifikasi

class SewaResource extends Resource
{
    protected static ?string $model = Sewa::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';
    protected static ?string $modelLabel = 'Data Sewa';
    protected static ?string $pluralModelLabel = 'Daftar Sewa';
    protected static ?string $navigationGroup = 'Transaksi / Operasional';

    // Metode untuk mengontrol apakah record Sewa bisa dihapus
    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        // Hanya bisa dihapus jika status sewa adalah 'Batal'
        return $record->status === 'Batal';
    }

    public static function canCreate(): bool
    {
        // Asumsi pembuatan Sewa diizinkan seperti diskusi sebelumnya
        return true; 
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_penghuni')
                    ->label('Penghuni')
                    ->options(
                        Penghuni::pluck('nama', 'id_penghuni')
                    )
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('id_kamar')
                    ->label('Kamar')
                    ->options(
                        Kamar::where('status_ketersediaan', 'Tersedia')->pluck('nomor_kamar', 'id_kamar')
                    )
                    ->searchable()
                    ->required(),
                DatePicker::make('tanggal_mulai_sewa')
                    ->required()
                    ->native(false)
                    ->label('Tanggal Mulai Sewa'),
                DatePicker::make('tanggal_akhir_sewa')
                    ->nullable()
                    ->native(false)
                    ->label('Tanggal Akhir Sewa'),
                Forms\Components\Select::make('status')
                    ->options([
                        'Sedang Berjalan' => 'Sedang Berjalan',
                        'Selesai' => 'Selesai',
                        'Batal' => 'Batal',
                    ])
                    ->required()
                    ->label('Status Sewa')
                    ->default('Sedang Berjalan')
                    ->disabled() // Status diatur oleh sistem/observer/aksi kustom
                    ->hiddenOn('create'), // Sembunyikan saat membuat baru
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penghuni.nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama Penghuni'),
                Tables\Columns\TextColumn::make('kamar.nomor_kamar')
                    ->searchable()
                    ->sortable()
                    ->label('Nomor Kamar'),
                Tables\Columns\TextColumn::make('tanggal_mulai_sewa')
                    ->date('d F Y')
                    ->sortable()
                    ->label('Mulai Sewa'),
                Tables\Columns\TextColumn::make('tanggal_akhir_sewa')
                    ->date('d F Y')
                    ->sortable()
                    ->default('Belum Berakhir')
                    ->label('Akhir Sewa'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Sedang Berjalan' => 'success',
                        'Selesai' => 'gray',
                        'Batal' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable()
                    ->label('Status Sewa'),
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
                Tables\Filters\SelectFilter::make('id_kamar')
                    ->label('Filter Kamar')
                    ->options(
                        Kamar::pluck('nomor_kamar', 'id_kamar')
                    )
                    ->searchable(),
                Tables\Filters\SelectFilter::make('id_penghuni')
                    ->label('Filter Penghuni')
                    ->options(
                        Penghuni::pluck('nama', 'id_penghuni')
                    )
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status Sewa')
                    ->options([
                        'Sedang Berjalan' => 'Sedang Berjalan',
                        'Selesai' => 'Selesai',
                        'Batal' => 'Batal',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record->deleted_at === null),
                Tables\Actions\ForceDeleteAction::make()
                    ->visible(fn ($record) => $record->deleted_at !== null),
                Tables\Actions\DeleteAction::make(), // Visibilitas/fungsionalitas dikontrol oleh canDelete()
                // Tables\Actions\RestoreAction::make(),

                Tables\Actions\Action::make('batalkanSewa')
                    ->label('Batalkan Sewa')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Sewa $record): bool => $record->status === 'Sedang Berjalan') // Hanya bisa dibatalkan jika masih berjalan
                    ->action(function (Sewa $record) {
                        // 1. Ubah status Sewa menjadi 'Batal'
                        $record->status = 'Batal';
                        $record->save();

                        // 2. Ubah status Kamar menjadi 'Tersedia'
                        if ($record->kamar) {
                            $record->kamar->status_ketersediaan = 'Tersedia';
                            $record->kamar->save();
                        }

                        // 3. Ubah status semua Pembayaran terkait menjadi 'Batal'
                        $record->pembayaran->each(function (Pembayaran $pembayaran) {
                            $pembayaran->status_pembayaran = 'Batal';
                            $pembayaran->save();
                        });

                        Notification::make()
                            ->title('Sewa berhasil dibatalkan.')
                            ->body('Status sewa dan pembayaran terkait telah diubah menjadi "Batal", dan kamar tersedia kembali.')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('markAsSelesai')
                    ->label('Tandai Selesai')
                    ->icon('heroicon-o-check-badge')
                    ->color('gray')
                    ->requiresConfirmation()
                    ->visible(function (Sewa $record): bool {
                        // Hanya muncul jika tanggal akhir sewa sudah lewat DAN kamar masih terisi DAN status sewa 'Sedang Berjalan'
                        return $record->tanggal_akhir_sewa && $record->tanggal_akhir_sewa->isPast() && $record->kamar->status_ketersediaan === 'Terisi' && $record->status === 'Sedang Berjalan';
                    })
                    ->action(function (Sewa $record) {
                        // Periksa apakah semua pembayaran terkait sudah lunas
                        $belumLunasCount = $record->pembayaran()->where('status_pembayaran', '!=', 'Lunas')->count();

                        if ($belumLunasCount > 0) {
                            Notification::make()
                                ->title('Tidak dapat menandai selesai!')
                                ->body('Terdapat ' . $belumLunasCount . ' pembayaran yang belum lunas untuk sewa ini.')
                                ->danger()
                                ->actions([
                                    NotificationAction::make('goToPayments')
                                        ->label('Lihat Pembayaran')
                                        ->url(PembayaranResource::getUrl('index', ['tableFilters[id_sewa][value]' => $record->id_sewa]))
                                        ->openUrlInNewTab(),
                                ])
                                ->send();
                            return;
                        }

                        $record->kamar->status_ketersediaan = 'Tersedia';
                        $record->kamar->save();
                        $record->status = 'Selesai';
                        $record->save();

                        Notification::make()
                            ->title('Sewa berhasil ditandai selesai dan kamar tersedia kembali!')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('extendRental')
                    ->label('Perpanjang Sewa')
                    ->icon('heroicon-o-arrow-path')
                    ->color('primary')
                    ->visible(function (Sewa $record): bool {
                        // Hanya muncul jika tanggal akhir sewa sudah lewat DAN status sewa 'Sedang Berjalan'
                        return $record->tanggal_akhir_sewa && $record->tanggal_akhir_sewa->isPast() && $record->status === 'Sedang Berjalan';
                    })
                    ->form([
                        DatePicker::make('new_tanggal_mulai_sewa')
                            ->label('Tanggal Mulai Sewa Baru')
                            ->required()
                            ->native(false)
                            ->minDate(fn (Sewa $record) => $record->tanggal_akhir_sewa ? $record->tanggal_akhir_sewa->addDay() : now())
                            ->default(fn (Sewa $record) => $record->tanggal_akhir_sewa ? $record->tanggal_akhir_sewa->addDay() : now()),
                        DatePicker::make('new_tanggal_akhir_sewa')
                            ->label('Tanggal Akhir Sewa Baru')
                            ->required()
                            ->native(false)
                            ->after('new_tanggal_mulai_sewa')
                            ->default(fn (Forms\Get $get) => \Carbon\Carbon::parse($get('new_tanggal_mulai_sewa'))->addMonth()),
                    ])
                    ->action(function (Sewa $record, array $data) {
                        $belumLunasCount = $record->pembayaran()->where('status_pembayaran', '!=', 'Lunas')->count();

                        if ($belumLunasCount > 0) {
                            Notification::make()
                                ->title('Tidak dapat memperpanjang sewa!')
                                ->body('Terdapat ' . $belumLunasCount . ' pembayaran yang belum lunas untuk sewa ini.')
                                ->danger()
                                ->actions([
                                    NotificationAction::make('goToPayments')
                                        ->label('Lihat Pembayaran')
                                        ->url(PembayaranResource::getUrl('index', ['tableFilters[id_sewa][value]' => $record->id_sewa]))
                                        ->openUrlInNewTab(),
                                ])
                                ->send();
                            return;
                        }

                        $record->status = 'Selesai'; // Set status sewa lama menjadi 'Selesai' karena kontraknya berakhir
                        $record->save();

                        $newSewa = Sewa::create([ // Membuat record sewa baru
                            'id_penghuni' => $record->id_penghuni,
                            'id_kamar' => $record->id_kamar,
                            'tanggal_mulai_sewa' => $data['new_tanggal_mulai_sewa'],
                            'tanggal_akhir_sewa' => $data['new_tanggal_akhir_sewa'],
                        ]);

                        $jumlahPembayaranBaru = 0;
                        if ($newSewa->kamar->tipe_kamar === 'Tipe A') {
                            $jumlahPembayaranBaru = 1000000;
                        } elseif ($newSewa->kamar->tipe_kamar === 'Tipe B') {
                            $jumlahPembayaranBaru = 750000;
                        } else {
                            $jumlahPembayaranBaru = $newSewa->kamar->harga_sewa;
                        }

                        \App\Models\Pembayaran::create([
                            'id_sewa' => $newSewa->id_sewa,
                            'tanggal_pembayaran' => now()->toDateString(),
                            'jumlah_pembayaran' => $jumlahPembayaranBaru,
                            'periode_pembayaran' => 'Perpanjangan (' . \Carbon\Carbon::parse($newSewa->tanggal_mulai_sewa)->format('d F Y') . ' s/d ' . \Carbon\Carbon::parse($newSewa->tanggal_akhir_sewa)->format('d F Y') . ')',
                            'status_pembayaran' => 'Belum Lunas',
                        ]);

                        Notification::make()
                            ->title('Sewa berhasil diperpanjang dengan kontrak baru!')
                            ->body('Sewa lama ditandai Selesai. Sewa baru dibuat dari ' . \Carbon\Carbon::parse($newSewa->tanggal_mulai_sewa)->format('d F Y') . ' hingga ' . \Carbon\Carbon::parse($newSewa->tanggal_akhir_sewa)->format('d F Y') . '.')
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
                        return Excel::download(new SewaExport($startDate, $endDate), 'data_sewa_kos.xlsx');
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
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSewas::route('/'),
            'create' => Pages\CreateSewa::route('/create'),
            'edit' => Pages\EditSewa::route('/{record}/edit'),
        ];
    }
}
