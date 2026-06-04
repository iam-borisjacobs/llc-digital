<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class SendEmail extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Send Email';
    protected static ?string $title = 'Send Email to User';
    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.send-email';

    public ?int $user_id   = null;
    public string $subject  = '';
    public string $message  = '';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Recipient')
                    ->options(User::query()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                Forms\Components\TextInput::make('subject')
                    ->label('Subject')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Textarea::make('message')
                    ->label('Message')
                    ->required()
                    ->rows(8),
            ])
            ->statePath('data');
    }

    public array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function send(): void
    {
        $data = $this->form->getState();

        $user    = User::findOrFail($data['user_id']);
        $subject = $data['subject'];
        $body    = $data['message'];

        Mail::to($user)->send(new \App\Mail\AdminCustomMail($user, $subject, $body));

        Notification::make()
            ->title('Email sent!')
            ->body("Message delivered to {$user->name} ({$user->email}).")
            ->success()
            ->send();

        $this->form->fill(); // Reset form
    }
}
