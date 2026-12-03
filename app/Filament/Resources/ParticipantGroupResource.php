<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParticipantGroupResource\Pages\ManageParticipantGroup;
use App\Models\ParticipantGroup;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ParticipantGroupResource extends ManagedResource
{
    protected static ?string $model = ParticipantGroup::class;

    protected static ?string $modelLabel = 'Kelompok';

    protected static ?string $pluralModelLabel = 'Kelompok Peserta';

    protected static string|\UnitEnum|null $navigationGroup = 'Portal Peserta';

    protected static ?int $navigationSort = 2;

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Nama kelompok')->required()->maxLength(150)->unique(ignoreRecord: true)->columnSpanFull(),
            Textarea::make('description')->label('Keterangan')->maxLength(2000)->columnSpanFull()
                ->helperText('Anggota melihat keterangan ini di portal. Tentukan kategori dan keanggotaan melalui menu Daftar Peserta.'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Kelompok')->searchable()->sortable()->wrap(),
                TextColumn::make('members_count')->label('Anggota')->counts('members')->sortable(),
                TextColumn::make('description')->label('Keterangan')->limit(100)->wrap()->placeholder('Belum ada keterangan'),
            ])
            ->defaultSort('name')
            ->recordActions([
                Action::make('members')->label('Lihat anggota')->url(fn (ParticipantGroup $record): string => UserResource::getUrl('index', [
                    'filters' => ['participantGroups' => ['value' => $record->id]],
                ])),
                EditAction::make()->modalWidth('lg'),
                DeleteAction::make()->modalDescription('Kelompok dihapus. Akun anggota, kategori, akses kelas, dan keanggotaan di kelompok lain tetap tersimpan.'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageParticipantGroup::route('/'),
        ];
    }
}
