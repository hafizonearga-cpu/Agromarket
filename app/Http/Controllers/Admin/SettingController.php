<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['settings' => Setting::values()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'required|string|max:50',
            'tagline' => 'required|string|max:120',
            'about' => 'required|string|max:1000',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:200',
            'bank_account' => 'required|string|max:150',
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Informasi website disimpan.');
    }
}
