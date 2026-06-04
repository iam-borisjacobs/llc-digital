<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Form;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Facades\Storage;
use Filament\Notifications\Notification;

class SystemSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?string $title = 'Global Settings';
    protected static string $view = 'filament.pages.system-settings';

    public ?array $data = [];

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('download_database')
                ->label('Download Database Backup')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Download Database Backup')
                ->modalDescription('Are you sure you want to download a complete backup of the database? This might take a few moments depending on the size of the database.')
                ->modalSubmitActionLabel('Download')
                ->action(function () {
                    try {
                        $database = env('DB_DATABASE');
                        $username = env('DB_USERNAME');
                        $password = env('DB_PASSWORD');
                        $host = env('DB_HOST', '127.0.0.1');
                        $port = env('DB_PORT', '3306');
                        
                        $filename = 'backup-' . date('Y-m-d-H-i-s') . '.sql';
                        $path = storage_path('app/' . $filename);
                        
                        $dump = new \Ifsnop\Mysqldump\Mysqldump(
                            "mysql:host={$host};port={$port};dbname={$database}",
                            $username,
                            $password
                        );
                        $dump->start($path);

                        return response()->download($path)->deleteFileAfterSend(true);
                    } catch (\Exception $e) {
                        \Filament\Notifications\Notification::make()
                            ->title('Backup Failed')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    public function mount(): void
    {
        $settings = json_decode(Storage::get('settings.json') ?? '{}', true);
        
        $this->form->fill([
            'require_email_verification' => $settings['require_email_verification'] ?? true,
            'site_offline' => $settings['site_offline'] ?? false,
            'brand_name' => $settings['brand_name'] ?? 'Digital Ascension Group',
            'brand_abbr' => $settings['brand_abbr'] ?? 'DAG',
            'logo_icon' => $settings['logo_icon'] ?? null,
            'favicon' => $settings['favicon'] ?? null,
            'onboarding_fee' => $settings['onboarding_fee'] ?? 2200,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Global Branding')
                    ->description('Customize the brand name, abbreviation, and logos used across the platform.')
                    ->schema([
                        TextInput::make('brand_name')
                            ->label('Full Brand Name')
                            ->required()
                            ->maxLength(255),
                            
                        TextInput::make('brand_abbr')
                            ->label('Brand Abbreviation')
                            ->required()
                            ->maxLength(50),
                            
                        FileUpload::make('logo_icon')
                            ->label('Primary Logo')
                            ->image()
                            ->disk('public_uploads')
                            ->directory('branding')
                            ->maxSize(2048)
                            ->helperText('Used in the navigation bar, auth pages, and footers.'),
                            
                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->disk('public_uploads')
                            ->directory('branding')
                            ->maxSize(1024)
                            ->helperText('The tiny icon displayed in the browser tab (ideally square, e.g., 32x32).'),
                    ])->columns(2),

                Section::make('Payment Settings')
                    ->description('Manage platform pricing and fees.')
                    ->schema([
                        TextInput::make('onboarding_fee')
                            ->label('Onboarding Fee ($)')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->helperText('The amount charged to users during the LLC creation/onboarding flow.')
                    ]),

                Section::make('Authentication Settings')
                    ->description('Manage how users access the platform.')
                    ->schema([
                        Toggle::make('require_email_verification')
                            ->label('Require Email Verification')
                            ->helperText('If disabled, newly registered users can access the dashboard and onboarding immediately without clicking the verification link in their email.')
                    ]),

                Section::make('System State')
                    ->description('Manage the global availability of the website.')
                    ->schema([
                        Toggle::make('site_offline')
                            ->label('Site Offline (Maintenance Mode)')
                            ->helperText('If enabled, the public-facing website will be hidden and return a 503 error, simulating a hosting disconnect. The admin panel will remain accessible to you.')
                    ])
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $settings = json_decode(Storage::get('settings.json') ?? '{}', true);
        
        $settings['require_email_verification'] = $data['require_email_verification'];
        $settings['site_offline'] = $data['site_offline'] ?? false;
        $settings['brand_name'] = $data['brand_name'];
        $settings['brand_abbr'] = $data['brand_abbr'];
        $settings['logo_icon'] = $data['logo_icon'];
        $settings['favicon'] = $data['favicon'];
        $settings['onboarding_fee'] = (int) $data['onboarding_fee'];
        
        Storage::put('settings.json', json_encode($settings, JSON_PRETTY_PRINT));

        Notification::make()
            ->title('Settings saved successfully.')
            ->success()
            ->send();
    }
}
