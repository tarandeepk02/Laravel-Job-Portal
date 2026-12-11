<?php

namespace App\Http\Controllers\Resource;

use App\Http\Controllers\Controller;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingResource extends Controller
{
    public function index()
    {
        $setting = DB::table('settings')->first();
        return view('admin.setting.index', compact('setting'));
    }
    public function update(Request $request)
    {
        $data = $request->validate([
            'project_title' => 'nullable|string|max:255',
            'project_icon' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'contact_no' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'privacy_policy' => 'nullable|string',
        ]);
        $setting = DB::table('settings')->first();
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }
        $data['updated_at'] = now();
        DB::table('settings')->where('id', $setting->id)->update($data);
        return redirect()->route('admin.setting.index')->with('flash_success', 'Settings updated successfully.');
    }
}
