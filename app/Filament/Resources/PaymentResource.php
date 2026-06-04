<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Mail\PaymentApprovedMail;
use App\Mail\PaymentRejectedMail;
use App\Models\Payment;
use App\Models\ServiceRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Payments';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required(),
            Forms\Components\TextInput::make('amount')->numeric()->required(),
            Forms\Components\TextInput::make('currency')->required(),
            Forms\Components\TextInput::make('tx_hash')->required(),
            Forms\Components\Select::make('status')
                ->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('currency')
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('tx_hash')
                    ->label('TX Hash')
                    ->limit(20)
                    ->copyable()
                    ->copyMessage('Copied!'),
                Tables\Columns\ImageColumn::make('proof')
                    ->label('Proof')
                    ->disk('public')
                    ->square()
                    ->size(50)
                    ->url(fn ($record) => asset('storage/' . $record->proof))
                    ->openUrlInNewTab(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'approved',
                        'danger'  => 'rejected',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending'  => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Payment')
                    ->modalDescription('This will activate the user\'s LLC Creation service and send them a confirmation email.')
                    ->visible(fn (Payment $record) => $record->status !== 'approved')
                    ->action(function (Payment $record) {
                        // 1. Update payment status
                        $record->update(['status' => 'approved']);

                        // 2. Create service request if not already active
                        ServiceRequest::firstOrCreate(
                            ['user_id' => $record->user_id, 'type' => 'LLC Creation'],
                            ['status' => 'active']
                        );

                        // 3. Send approval email
                        Mail::to($record->user)->send(
                            new PaymentApprovedMail($record->user, $record)
                        );

                        Notification::make()
                            ->title('Payment approved!')
                            ->body("Service activated for {$record->user->name}.")
                            ->success()
                            ->send();
                    }),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Payment')
                    ->modalDescription('The user will be notified by email and asked to re-submit.')
                    ->visible(fn (Payment $record) => $record->status !== 'rejected')
                    ->action(function (Payment $record) {
                        // 1. Update payment status
                        $record->update(['status' => 'rejected']);

                        // 2. Send rejection email
                        Mail::to($record->user)->send(
                            new PaymentRejectedMail($record->user, $record)
                        );

                        Notification::make()
                            ->title('Payment rejected.')
                            ->body("User {$record->user->name} has been notified.")
                            ->danger()
                            ->send();
                    }),

                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListPayments::route('/'),
            'view'  => Pages\ViewPayment::route('/{record}'),
        ];
    }
}
