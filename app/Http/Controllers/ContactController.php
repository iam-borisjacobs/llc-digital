<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'inquiry_type' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'married' => 'required|in:yes,no',
            'children' => 'required|in:yes,no',
            'xrp_holdings' => 'required|string|max:255',
            'total_assets' => 'required|string|max:255',
            'philanthropy' => 'required|in:yes,no',
            'message' => 'required|string',
            'consent' => 'accepted',
        ]);

        $validated['consent'] = true;

        ContactMessage::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully. We will get back to you shortly.');
    }
}
