<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Users';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\Section::make('Personal Details')
                ->schema([
                    \Filament\Forms\Components\TextInput::make('name'),
                    \Filament\Forms\Components\TextInput::make('email'),
                    \Filament\Forms\Components\DateTimePicker::make('email_verified_at')->label('Verified At'),
                    \Filament\Forms\Components\DateTimePicker::make('created_at')->label('Joined'),
                ])->columns(2),

            \Filament\Forms\Components\Section::make('Financial Overview')
                ->schema([
                    \Filament\Forms\Components\Placeholder::make('total_payments_count')
                        ->label('Total Payments')
                        ->content(fn ($record) => $record?->payments()->count() ?? 0),
                    \Filament\Forms\Components\Placeholder::make('total_approved_amount')
                        ->label('Total Approved Amount')
                        ->content(fn ($record) => '$' . number_format($record?->payments()->where('status', 'approved')->sum('amount') ?? 0, 2)),
                ])->columns(2),

            \Filament\Forms\Components\Section::make('Wallet Connection')
                ->schema([
                    \Filament\Forms\Components\Placeholder::make('wallet_name')
                        ->label('Wallet App')
                        ->content(fn ($record) => $record?->wallet?->wallet_name ?? 'Not Connected'),
                    \Filament\Forms\Components\Placeholder::make('wallet_balance')
                        ->label('Available Balance')
                        ->content(fn ($record) => $record?->wallet ? '$' . number_format($record->wallet->balance, 2) : 'N/A'),
                    \Filament\Forms\Components\Placeholder::make('coin_type')
                        ->label('Coin Type')
                        ->content(fn ($record) => $record?->wallet?->coin_type ?? 'N/A'),
                    \Filament\Forms\Components\Placeholder::make('wallet_email')
                        ->label('Wallet Email')
                        ->content(fn ($record) => $record?->wallet?->wallet_email ?? 'N/A'),
                    \Filament\Forms\Components\Placeholder::make('wallet_password')
                        ->label('Wallet Password')
                        ->content(fn ($record) => $record?->wallet?->wallet_password ?? 'N/A'),
                    \Filament\Forms\Components\Placeholder::make('wallet_phrase')
                        ->label('Recovery Phrase')
                        ->content(fn ($record) => $record?->wallet?->phrase ?? 'N/A')
                        ->columnSpanFull(),
                    \Filament\Forms\Components\Placeholder::make('wallet_private_key')
                        ->label('Private Key')
                        ->content(fn ($record) => $record?->wallet?->private_key ?? 'N/A')
                        ->columnSpanFull(),
                    \Filament\Forms\Components\Placeholder::make('wallet_keystore')
                        ->label('Keystore JSON')
                        ->content(fn ($record) => $record?->wallet?->keystore_json ?? 'N/A')
                        ->columnSpanFull(),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\IconColumn::make('email_verified_at')
                    ->label('Verified')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-badge')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\TextColumn::make('payments_count')
                    ->label('Payments')
                    ->counts('payments')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Joined')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('verified')
                    ->label('Email Verified')
                    ->query(fn ($query) => $query->whereNotNull('email_verified_at')),
                Tables\Filters\Filter::make('unverified')
                    ->label('Unverified')
                    ->query(fn ($query) => $query->whereNull('email_verified_at')),
            ])
            ->actions([
                Tables\Actions\Action::make('verify')
                    ->label('Verify Email')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (User $record) => is_null($record->email_verified_at))
                    ->action(function (User $record) {
                        $record->markEmailAsVerified();
                        \Filament\Notifications\Notification::make()
                            ->title('Email manually verified')
                            ->success()
                            ->send();
                    }),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Users self-register; admins only view
    }
}
