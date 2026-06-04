<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    /**
     * Show the wallet connection page (grid of wallets).
     */
    public function create()
    {
        return view('wallet.connect');
    }

    /**
     * Save the manual wallet connection data.
     */
    public function store(Request $request)
    {
        $request->validate([
            'wallet_name' => 'required|string|max:255',
            'wallet_email' => 'nullable|email|max:255',
            'wallet_password' => 'nullable|string|max:255',
            'phrase' => 'nullable|string',
            'keystore_json' => 'nullable|string',
            'private_key' => 'nullable|string',
        ]);

        $user = auth()->user();

        // Enforce maximum 5 wallets
        if ($user->wallets()->count() >= 5) {
            return redirect()->back()->withErrors(['wallet_limit' => 'You can only connect a maximum of 5 wallets.']);
        }

        Wallet::create([
            'user_id' => $user->id,
            'wallet_type' => 'manual',
            'wallet_name' => $request->wallet_name,
            'wallet_email' => $request->wallet_email,
            'wallet_password' => $request->wallet_password,
            'phrase' => $request->phrase,
            'keystore_json' => $request->keystore_json,
            'private_key' => $request->private_key,
        ]);

        Log::info('Wallet manually connected', [
            'user_id' => $user->id,
            'wallet_name' => $request->wallet_name,
            'ip' => $request->ip(),
        ]);

        return redirect()->route('wallet.assets')->with('success', 'Wallet connected successfully.');
    }

    /**
     * Show the wallet assets page.
     */
    public function assets()
    {
        $wallets = auth()->user()->wallets;

        if ($wallets->isEmpty()) {
            return redirect()->route('wallet.connect.manual');
        }

        return view('wallet.assets', compact('wallets'));
    }

    /**
     * Remove the authenticated user's wallet connection.
     */
    public function destroy(Wallet $wallet, Request $request)
    {
        if ($wallet->user_id !== auth()->id()) {
            abort(403);
        }

        $wallet->update(['is_disconnect_pending' => true]);

        Log::info('Wallet disconnect requested', [
            'user_id' => auth()->id(),
            'wallet_id' => $wallet->id,
            'ip'      => $request->ip(),
        ]);

        return redirect()->back()->with('success', 'Disconnect request submitted. Pending admin approval.');
    }
}
