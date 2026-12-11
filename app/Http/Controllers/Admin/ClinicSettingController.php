<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClinicSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ClinicSettingController extends Controller
{
    /**
     * Display clinic settings.
     */
    public function index(): View
    {
        $settings = ClinicSetting::pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update clinic settings.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'clinic_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'opening_hours' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'currency' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:10'],
            'tax_mode' => [
                'required',
                Rule::in(['none', 'gst']),
            ],

            'gst_rate' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],

            'gst_type' => [
                'required',
                Rule::in(['intra_state', 'inter_state']),
            ],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated as $key => $value) {
                ClinicSetting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Clinic settings updated successfully.');
    }
}