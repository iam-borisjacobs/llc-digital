<?php

namespace App\Http\Controllers;

use App\Mail\PaymentSubmittedMail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Show the payment page.
     */
    public function index()
    {
        $user          = auth()->user();
        $latestPayment = $user->payments()->latest()->first();
        $hasPending    = $user->payments()->where('status', 'pending')->exists();
        $requiredAmount = \App\Helpers\Branding::onboardingFee();

        return view('payment.index', compact('latestPayment', 'hasPending', 'requiredAmount'));
    }

    /**
     * Store a new payment submission.
     * Validation runs OUTSIDE the transaction so Laravel can return proper
     * validation errors without aborting the DB transaction.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // ── 1. Validate input BEFORE entering the transaction ──────────────
        $validated = $request->validate([
            'currency' => ['required', 'string', 'in:BTC,ETH,USDT,XRP'],
            'tx_hash'  => [
                'required',
                'string',
                'min:10',    // minimum meaningful hash length
                'max:255',
                'regex:/^[a-zA-Z0-9]+$/', // alphanumeric only — no injections
            ],
            'proof'    => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf', // tightened — removed gif/webp
                'max:2048',               // 2MB max
            ],
        ]);

        // ── 2. Concurrency-safe duplicate check inside a DB transaction ────
        try {
            DB::transaction(function () use ($validated, $user, $request) {

                $hasPending = $user->payments()
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->exists();

                if ($hasPending) {
                    abort(409, 'You already have a pending payment awaiting verification. Please wait for admin review.');
                }

                // Store proof image
                $path   = $request->file('proof')->store('payments', 'public');
                $amount = \App\Helpers\Branding::onboardingFee();

                $payment = Payment::create([
                    'user_id'  => $user->id,
                    'amount'   => $amount,
                    'currency' => $validated['currency'],
                    'tx_hash'  => $validated['tx_hash'],
                    'proof'    => $path,
                    'status'   => 'pending',
                ]);

                // Send confirmation email
                Mail::to($user)->send(new PaymentSubmittedMail($user, $payment));

                // ── Audit log ──────────────────────────────────────────────
                Log::info('Payment submitted', [
                    'user_id'    => $user->id,
                    'payment_id' => $payment->id,
                    'currency'   => $payment->currency,
                    'amount'     => $payment->amount,
                    'ip'         => request()->ip(),
                ]);
            });
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e; // re-throw abort() so Laravel handles it correctly
        } catch (\Exception $e) {
            Log::error('Payment submission failed', [
                'user_id' => $user->id,
                'error'   => $e->getMessage(),
                'ip'      => request()->ip(),
            ]);
            return back()->withErrors(['error' => 'Something went wrong while processing your payment. Please try again.']);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Payment submitted successfully! We will verify it within 24 hours.');
    }
}
