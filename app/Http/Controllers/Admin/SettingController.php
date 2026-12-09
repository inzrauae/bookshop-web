<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['s' => Setting::allCached()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'tagline_sub' => ['nullable', 'string', 'max:200'],
            'phone' => ['required', 'string', 'max:30'],
            'phone2' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['required', 'string', 'max:20', 'regex:/^[0-9]{9,15}$/'],
            'email' => ['required', 'email', 'max:150'],
            'address' => ['nullable', 'string', 'max:300'],
            'opening_hours' => ['nullable', 'string', 'max:150'],
            'shipping_fee' => ['required', 'integer', 'min:0', 'max:100000'],
            'free_shipping_threshold' => ['required', 'integer', 'min:0', 'max:10000000'],
            'bank_details' => ['nullable', 'string', 'max:1000'],
            'announcement' => ['nullable', 'string', 'max:200'],
            'popup_sale' => ['nullable', 'string', 'max:300'],
            'about_text' => ['nullable', 'string', 'max:5000'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'tiktok' => ['nullable', 'url', 'max:255'],
            'map_embed' => ['nullable', 'url', 'max:2000', 'starts_with:https://www.google.com/maps/embed'],
        ], [
            'whatsapp.regex' => 'WhatsApp number must be digits only with country code, e.g. 94772831810.',
            'map_embed.starts_with' => 'Paste only the src link from Google Maps → Share → Embed a map (starts with https://www.google.com/maps/embed).',
        ]);

        Setting::put(array_map(fn ($v) => $v ?? '', $data));

        return back()->with('success', 'Settings saved.');
    }
}
