<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index(): Response
    {
        $footerSettings = Setting::where('group', 'footer')->get()->pluck('value', 'key')->toArray();
        $heroSettings = Setting::where('group', 'hero')->get()->pluck('value', 'key')->toArray();
        
        return Inertia::render('admin/Settings', [
            'footer' => $footerSettings,
            'hero' => $heroSettings,
        ]);
    }

    /**
     * Update settings.
     */
    public function update(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'group' => 'required|string',
            'settings' => 'required|array',
        ]);

        foreach ($validated['settings'] as $key => $value) {
            Setting::set($key, $value, $validated['group']);
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}
