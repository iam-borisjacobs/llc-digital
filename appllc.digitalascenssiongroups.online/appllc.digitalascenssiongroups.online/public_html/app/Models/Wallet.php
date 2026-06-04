<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'wallet_address',
        'wallet_type',
        'balance',
        'coin_type',
        'balances',
        'wallet_name',
        'phrase',
        'keystore_json',
        'private_key',
        'wallet_email',
        'wallet_password',
        'is_disconnect_pending',
    ];

    protected $casts = [
        'balances' => 'array',
        'is_disconnect_pending' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
