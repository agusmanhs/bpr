<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'        => 'required|string|max:200',
            'site_tagline'     => 'nullable|string|max:300',
            'site_description' => 'nullable|string',
            'address'          => 'nullable|string',
            'phone'            => 'nullable|string|max:50',
            'whatsapp'         => 'nullable|string|max:20',
            'email'            => 'nullable|email',
            'office_hours'     => 'nullable|string|max:200',
            'maps_url'         => 'nullable|url',
            'facebook'         => 'nullable|url',
            'instagram'        => 'nullable|url',
            'twitter'          => 'nullable|url',
            'youtube'          => 'nullable|url',
            'tiktok'           => 'nullable|url',
            'ojk_number'       => 'nullable|string|max:100',
            'lps_number'       => 'nullable|string|max:100',
            'meta_keywords'    => 'nullable|string',
            'meta_description' => 'nullable|string',
            'years_serving'    => 'nullable|string|max:20',
            'stat_nasabah'     => 'nullable|string|max:30',
            'stat_dana'        => 'nullable|string|max:30',
            'stat_kepuasan'    => 'nullable|string|max:20',
            'about_poin1_judul'=> 'nullable|string|max:80',
            'about_poin1_desc' => 'nullable|string|max:120',
            'about_poin2_judul'=> 'nullable|string|max:80',
            'about_poin2_desc' => 'nullable|string|max:120',
            'about_poin3_judul'=> 'nullable|string|max:80',
            'about_poin3_desc' => 'nullable|string|max:120',
            'about_poin4_judul'=> 'nullable|string|max:80',
            'about_poin4_desc' => 'nullable|string|max:120',
            'site_logo'        => 'nullable|image|max:2048',
            'site_favicon'     => 'nullable|image|max:512',
            'about_image'      => 'nullable|image|max:3072',
        ]);

        $textFields = [
            'site_name','site_tagline','site_description',
            'address','phone','whatsapp','email','office_hours','maps_url',
            'facebook','instagram','twitter','youtube','tiktok',
            'ojk_number','lps_number','meta_keywords','meta_description',
            'years_serving','stat_nasabah','stat_dana','stat_kepuasan',
            'about_poin1_judul','about_poin1_desc',
            'about_poin2_judul','about_poin2_desc',
            'about_poin3_judul','about_poin3_desc',
            'about_poin4_judul','about_poin4_desc',
        ];

        foreach ($textFields as $field) {
            Setting::set($field, $request->input($field, ''));
        }

        if ($request->hasFile('site_logo')) {
            Setting::set('site_logo', $request->file('site_logo')->store('settings', 'public'));
        }
        if ($request->hasFile('site_favicon')) {
            Setting::set('site_favicon', $request->file('site_favicon')->store('settings', 'public'));
        }
        if ($request->hasFile('about_image')) {
            Setting::set('about_image', $request->file('about_image')->store('settings', 'public'));
        }

        Cache::flush();

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
