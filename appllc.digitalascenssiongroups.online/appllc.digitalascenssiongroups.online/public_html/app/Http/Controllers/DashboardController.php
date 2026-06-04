<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->profile) {
            return redirect()->route('onboarding.step', 1);
        }
        $latestPayment        = $user->payments()->latest()->first();
        $latestServiceRequest = $user->serviceRequests()->latest()->first();
        $wallet               = $user->wallet;
        $documents            = $user->documents()->latest()->get();

        return view('dashboard', compact(
            'latestPayment',
            'latestServiceRequest',
            'wallet',
            'documents'
        ));
    }
}
