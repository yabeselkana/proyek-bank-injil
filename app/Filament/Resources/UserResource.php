<?php

namespace App\Filament\Resources;

use App\Models\ParticipantGroup;
use App\Models\User;
use Filament\Actions\BulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserResource extends ManagedResource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Anggota';

    protected static ?string $pluralModelLabel = 'Peserta & Tim Pendamping';

    protected static ?string $navigationLabel = 'Daftar Peserta';

    protected static string|\UnitEnum|null $navigationGroup = 'Portal Peserta';

    protected static ?int $navigationSort = 1;

    protected static function fields(): array
    {
        return [
            TextInput::make('name')->label('Nama')->required()->maxLength(255),
            TextInput::make('email')->label('Email')->email()->required()->maxLength(255)->unique(ignoreRecord: true),
            TextInput::make('phone')->label('WhatsApp')->maxLength(50),
            TextInput::make('password')->label('Kata sandi')->password()->revealable()->minLength(12)
                ->formatStateUsing(fn (): ?string => null)->dehydrated(fn (?string $state): bool => filled($state))
                ->required(fn (string $operation): bool => $operation === 'create')
                ->helperText('Minimal 12 karakter. Kosongkan saat edit untuk mempertahankan kata sandi.'),
            Select::make('participant_category')->label('Kategori anggota')->options(User::PARTICIPANT_CATEGORIES)
                ->default('peserta')->required()->rules([Rule::in(array_keys(User::PARTICIPANT_CATEGORIES))])
                ->helperText('Ditentukan admin dan berlaku di semua kelompok anggota ini.'),
            Select::make('participantGroups')->label('Kelompok anggota')->relationship('participantGroups', 'name')
                ->multiple()->preload()->searchable()->exists('participant_groups', 'id')
                ->helperText('Boleh lebih dari satu. Tambahkan atau hapus pilihan untuk memindahkan anggota; kosongkan jika belum ditentukan.'),
            Select::make('courses')->label('Akses kelas peserta')->relationship('courses', 'title')->multiple()->preload()->searchable()->columnSpanFull(),
            Toggle::make('is_admin')->label('Administrator')->default(false)
                ->helperText('Hak mengelola website terpisah dari kategori anggota dan kelompok.'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama')->searchable()->sortable()->wrap(),
            TextColumn::make('participant_category')->label('Kategori')->badge()
                ->formatStateUsing(fn (string $state): string => User::PARTICIPANT_CATEGORIES[$state] ?? $state)->sortable(),
            TextColumn::make('participantGroups.name')->label('Kelompok')->badge()->searchable()->placeholder('Belum ada kelompok')->wrap(),
            TextColumn::make('email')->label('Email')->searchable()->toggleable(),
            TextColumn::make('phone')->label('WhatsApp')->toggleable(isToggledHiddenByDefault: true),
            IconColumn::make('is_admin')->label('Admin')->boolean(),
        ])->defaultSort('name')->filters([
            SelectFilter::make('participant_category')->label('Kategori')->options(User::PARTICIPANT_CATEGORIES),
            SelectFilter::make('participantGroups')->label('Kelompok')->relationship('participantGroups', 'name')->preload()->searchable(),
            TernaryFilter::make('withoutGroups')->label('Penempatan kelompok')->placeholder('Semua anggota')
                ->trueLabel('Belum ada kelompok')->falseLabel('Sudah ada kelompok')
                ->queries(true: fn (Builder $query): Builder => $query->doesntHave('participantGroups'), false: fn (Builder $query): Builder => $query->has('participantGroups'), blank: fn (Builder $query): Builder => $query),
        ])->recordActions([
            EditAction::make()->label('Atur anggota')->modalWidth('5xl'), DeleteAction::make(),
        ])->toolbarActions([
            BulkAction::make('assignGroups')->label('Atur kelompok')->modalHeading('Atur kelompok anggota terpilih')
                ->modalDescription('Daftar kelompok anggota terpilih akan diganti dengan pilihan di bawah. Kategori dan akses kelas tetap. Kosongkan untuk melepas semua kelompok.')
                ->schema([
                    Select::make('participant_group_ids')->label('Kelompok tujuan')->multiple()->searchable()
                        ->options(fn (): array => ParticipantGroup::query()->orderBy('name')->pluck('name', 'id')->all())
                        ->exists('participant_groups', 'id'),
                ])
                ->action(static function (Collection $records, array $data): void {
                    DB::transaction(static function () use ($records, $data): void {
                        foreach ($records as $record) {
                            $record->participantGroups()->sync($data['participant_group_ids'] ?? []);
                        }
                    });
                })->deselectRecordsAfterCompletion()->successNotificationTitle('Kelompok anggota diperbarui'),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => UserResource\Pages\ManageUser::route('/')];
    }
}
