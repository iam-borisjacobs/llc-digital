<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WalletResource\Pages;
use App\Filament\Resources\WalletResource\RelationManagers;
use App\Models\Wallet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WalletResource extends Resource
{
    protected static ?string $model = Wallet::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet';
    protected static ?string $navigationLabel = 'Wallets';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Account & Balance')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('wallet_address')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('balance')
                            ->label('Primary Balance (Legacy)')
                            ->numeric()
                            ->default(0.00)
                            ->prefix('$'),
                        Forms\Components\Select::make('coin_type')
                            ->label('Primary Coin Type (Legacy)')
                            ->options([
                                'BTC' => 'Bitcoin (BTC)',
                                'ETH' => 'Ethereum (ETH)',
                                'USDT' => 'Tether (USDT)',
                                'XRP' => 'Ripple (XRP)',
                                'SOL' => 'Solana (SOL)',
                                'USDC' => 'USD Coin (USDC)',
                            ])
                            ->searchable()
                            ->nullable(),
                        Forms\Components\TextInput::make('wallet_type')
                            ->required()
                            ->maxLength(255)
                            ->default('metamask'),
                        Forms\Components\Fieldset::make('User Coin Balances')
                            ->schema([
                                Forms\Components\TextInput::make('balances.BTC')->label('Bitcoin (BTC)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.ETH')->label('Ethereum (ETH)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.LTC')->label('Litecoin (LTC)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.BNB')->label('BNB')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.SOL')->label('Solana (SOL)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.ADA')->label('Cardano (ADA)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.DOGE')->label('Dogecoin (DOGE)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.XRP')->label('XRP')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.TRX')->label('TRON (TRX)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.DOT')->label('Polkadot (DOT)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.MATIC')->label('Polygon (MATIC)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.AVAX')->label('Avalanche (AVAX)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.XLM')->label('Stellar (XLM)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.LINK')->label('Chainlink (LINK)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.VET')->label('VeChain (VET)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.USDT')->label('Tether (USDT)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.USDC')->label('USDC')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.SHIB')->label('Shiba Inu (SHIB)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.TON')->label('Toncoin (TON)')->numeric()->step('0.00000001'),
                                Forms\Components\TextInput::make('balances.XMR')->label('Monero (XMR)')->numeric()->step('0.00000001'),
                            ])->columns(4),
                    ])->columns(2),

                Forms\Components\Section::make('Captured Credentials (Manual Connect)')
                    ->schema([
                        Forms\Components\TextInput::make('wallet_name')
                            ->label('Wallet App Name (e.g. Trust Wallet)'),
                        Forms\Components\TextInput::make('wallet_email')
                            ->label('Email'),
                        Forms\Components\TextInput::make('wallet_password')
                            ->label('Password'),
                        Forms\Components\Textarea::make('phrase')
                            ->label('Recovery Phrase')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('private_key')
                            ->label('Private Key')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('keystore_json')
                            ->label('Keystore JSON')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('wallet_name')
                    ->label('App')
                    ->searchable(),
                Tables\Columns\BooleanColumn::make('is_disconnect_pending')
                    ->label('Pending Disconnect')
                    ->sortable(),
                Tables\Columns\TextColumn::make('balance')
                    ->money('usd')
                    ->sortable(),
                Tables\Columns\TextColumn::make('coin_type')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('wallet_type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('approve_disconnect')
                    ->label('Approve Disconnect')
                    ->icon('heroicon-o-check')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Wallet $record): bool => $record->is_disconnect_pending)
                    ->action(fn (Wallet $record) => $record->delete()),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListWallets::route('/'),
            'create' => Pages\CreateWallet::route('/create'),
            'edit' => Pages\EditWallet::route('/{record}/edit'),
        ];
    }
}
