<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReservationResource\Pages;
use App\Models\Reservation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Reservierungen';

    protected static ?string $pluralModelLabel = 'Reservierungen';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Ausstehend',
                        'confirmed' => 'Bestätigt',
                        'cancelled' => 'Storniert',
                    ])
                    ->required()
                    ->default('pending'),

                Forms\Components\DatePicker::make('reservation_date')
                    ->label('Wunschdatum')
                    ->required(),

                Forms\Components\TimePicker::make('reservation_time')
                    ->label('Uhrzeit')
                    ->required(),

                Forms\Components\Select::make('guests_count')
                    ->label('Anzahl Gäste')
                    ->options([
                        1 => '1 Person',
                        2 => '2 Personen',
                        3 => '3 Personen',
                        4 => '4 Personen',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('guest_name')
                    ->label('Name des Gastes')
                    ->required(),

                Forms\Components\TextInput::make('guest_phone')
                    ->label('Telefon / WhatsApp')
                    ->required(),

                Forms\Components\TextInput::make('guest_email')
                    ->label('E-Mail Adresse')
                    ->email()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reservation_date')
                    ->label('Datum')
                    ->date('d.m.Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('reservation_time')
                    ->label('Uhrzeit')
                    ->sortable(),

                Tables\Columns\TextColumn::make('guest_name')
                    ->label('Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('guests_count')
                    ->label('Gäste')
                    ->numeric(),

                Tables\Columns\TextColumn::make('guest_phone')
                    ->label('Telefon')
                    ->searchable(),

                Tables\Columns\TextColumn::make('guest_email')
                    ->label('E-Mail')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Ausstehend',
                        'confirmed' => 'Bestätigt',
                        'cancelled' => 'Storniert',
                        default => $state,
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Eingegangen am')
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Ausstehend',
                        'confirmed' => 'Bestätigt',
                        'cancelled' => 'Storniert',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Bestätigen')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Reservation $record) => $record->status !== 'confirmed')
                    ->action(fn (Reservation $record) => $record->update(['status' => 'confirmed'])),

                Tables\Actions\Action::make('cancel')
                    ->label('Stornieren')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Reservation $record) => $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->action(fn (Reservation $record) => $record->update(['status' => 'cancelled'])),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReservations::route('/'),
            'create' => Pages\CreateReservation::route('/create'),
            'edit' => Pages\EditReservation::route('/{record}/edit'),
        ];
    }
}