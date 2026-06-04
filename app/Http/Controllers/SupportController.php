<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()
            ->supportTickets()
            ->latest()
            ->get();

        return view('support.index', compact('tickets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject'  => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:50'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'message'  => ['required', 'string', 'max:5000'],
        ]);

        auth()->user()->supportTickets()->create($validated);

        return redirect()->route('support')->with('success', 'Your support ticket has been submitted! We\'ll get back to you within 1 business day.');
    }
}
