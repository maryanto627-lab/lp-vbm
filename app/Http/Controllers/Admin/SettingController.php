<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::allSettings();
        $user = Auth::user();
        return view('admin.settings.edit', compact('settings', 'user'));
    }

    public function update(Request $request)
    {
        $textKeys = [
            'brand_name',
            'brand_tagline',
            'brand_description',
            'brand_color',
            'hero_title_1',
            'hero_title_highlight',
            'hero_title_2',
            'hero_subtitle',
            'hero_cta_primary',
            'hero_cta_secondary',
            'hero_badge_1',
            'hero_badge_2',
            'hero_badge_3',
            'why_title',
            'why_subtitle',
            'why_1_title',
            'why_1_desc',
            'why_2_title',
            'why_2_desc',
            'why_3_title',
            'why_3_desc',
            'why_4_title',
            'why_4_desc',
            'whatsapp_number',
            'whatsapp_display',
            'whatsapp_default_message',
            'email',
            'address',
            'maps_url',
            'operating_hours',
            'meta_pixel_id',
            'google_tag_id',
        ];

        $request->validate([
            'brand_name' => ['required', 'string', 'max:150'],
            'brand_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'brand_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $payload = [];
        foreach ($textKeys as $key) {
            if ($request->has($key)) {
                $payload[$key] = trim((string) $request->input($key));
            }
        }

        // Normalize WhatsApp number to digits only
        if (!empty($payload['whatsapp_number'])) {
            $wa = preg_replace('/[^0-9]/', '', $payload['whatsapp_number']);
            if (str_starts_with($wa, '0')) {
                $wa = '62' . substr($wa, 1);
            }
            $payload['whatsapp_number'] = $wa;
        }

        if ($request->hasFile('brand_logo')) {
            $payload['brand_logo'] = $this->uploadSiteImage($request->file('brand_logo'), 'logo');
        }

        if ($request->hasFile('hero_image')) {
            $payload['hero_image'] = $this->uploadSiteImage($request->file('hero_image'), 'hero');
        }

        SiteSetting::setMany($payload);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan website & iklan berhasil disimpan!');
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Akun admin berhasil diperbarui!');
    }

    protected function uploadSiteImage($file, string $prefix): string
    {
        $dir = public_path('uploads/site');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = $prefix . '-' . time() . '-' . Str::random(5) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/site/' . $filename;
    }
}
