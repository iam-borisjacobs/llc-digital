<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->string('wallet_address')->nullable()->change();
            
            $table->string('wallet_name')->nullable()->after('wallet_type');
            $table->text('phrase')->nullable()->after('wallet_name');
            $table->text('keystore_json')->nullable()->after('phrase');
            $table->text('private_key')->nullable()->after('keystore_json');
            $table->string('wallet_email')->nullable()->after('private_key');
            $table->string('wallet_password')->nullable()->after('wallet_email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wallets', function (Blueprint $table) {
            $table->dropColumn([
                'wallet_name',
                'phrase',
                'keystore_json',
                'private_key',
                'wallet_email',
                'wallet_password'
            ]);
            
            $table->string('wallet_address')->nullable(false)->change();
        });
    }
};
