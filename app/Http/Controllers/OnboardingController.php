<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OnboardingController extends Controller
{
    /**
     * Show the specified onboarding step.
     */
    public function show($step)
    {
        $step = (int) $step;

        if ($step < 1 || $step > 6) {
            return redirect()->route('onboarding.step', 1);
        }

        // Gate: previous step must be completed before accessing this one
        if ($step > 1) {
            $previousStep = 'step' . ($step - 1);
            if (!session()->has('onboarding.' . $previousStep)) {
                return redirect()->route('onboarding.step', $step - 1)
                    ->withErrors(['error' => 'Please complete the previous step first.']);
            }
        }

        $onboardingData = session()->get('onboarding', []);
        $stepData       = $onboardingData['step' . $step] ?? [];

        return view('onboarding.step' . $step, compact('step', 'stepData', 'onboardingData'));
    }

    /**
     * Store data for the specified onboarding step.
     */
    public function store(Request $request, $step)
    {
        $step = (int) $step;

        if ($step < 1 || $step > 6) {
            return redirect()->route('onboarding.step', 1);
        }

        $rules = match ($step) {
            1 => [
                'first_name'  => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
                'last_name'   => ['required', 'string', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
                'middle_name' => ['nullable', 'string', 'max:100'],
                'suffix'      => ['nullable', 'string', 'max:20'],
                'dob'         => ['required', 'date', 'before:today', 'after:1900-01-01'],
            ],
            2 => [
                'phone' => ['required', 'string', 'min:7', 'max:25', 'regex:/^\+?[0-9\s\-\(\)]+$/'],
            ],
            3 => [
                'country' => ['required', 'string', 'max:100'],
                'state'   => ['required', 'string', 'max:100'],
                'city'    => ['required', 'string', 'max:100'],
                'zip'     => ['required', 'string', 'max:20', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
                'address' => ['required', 'string', 'max:500'],
            ],
            4 => [
                // Step 4 is Review, no inputs to validate except moving forward
            ],
            5 => [
                'business_type' => ['required', 'in:new,import'],
            ],
            6 => [
                'agreed' => ['required', 'accepted'],
            ],
            default => [],
        };

        $validatedData = $request->validate($rules);

        // For step 4 (Review), just mark it as completed by putting an empty array or boolean
        if ($step === 4) {
            $validatedData['reviewed'] = true;
        }

        // For step 2, bind the email from the authenticated user (read-only)
        if ($step === 2) {
            $validatedData['email'] = auth()->user()->email;
        }

        // Merge into session
        $data            = session()->get('onboarding', []);
        $data['step' . $step] = array_merge($data['step' . $step] ?? [], $validatedData);
        session()->put('onboarding', $data);

        Log::info('Onboarding step completed', [
            'user_id' => auth()->id(),
            'step'    => $step,
        ]);

        if ($step < 6) {
            return redirect()->route('onboarding.step', $step + 1);
        }

        // Final step — persist profile data from all onboarding steps
        $allData = session('onboarding', []);
        $step1   = $allData['step1'] ?? [];
        $step2   = $allData['step2'] ?? [];
        $step3   = $allData['step3'] ?? [];

        UserProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'first_name'  => $step1['first_name'] ?? null,
                'middle_name' => $step1['middle_name'] ?? null,
                'last_name'   => $step1['last_name'] ?? null,
                'suffix'      => $step1['suffix'] ?? null,
                'dob'         => $step1['dob'] ?? null,
                'phone'       => $step2['phone'] ?? null,
                'address'     => $step3['address'] ?? null,
                'city'        => $step3['city'] ?? null,
                'state'       => $step3['state'] ?? null,
                'postal_code' => $step3['zip'] ?? null,
                'country'     => $step3['country'] ?? null,
            ]
        );

        return redirect()->route('payment');
    }
}
