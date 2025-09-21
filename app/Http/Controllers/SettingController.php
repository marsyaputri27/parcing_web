<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function setting()
    {
        $setting = Setting::first(); // ambil setting pertama, dan disini hanya ada satu data saja 
        return view('parking.setting', compact('setting'));
    }

    public function update(Request $request) // inget di setting hanya ada satu data saja tidak ada penambahan data lain lagi
    {
        $request->validate([
            'ticket_type'  => 'required|in:qrcode,barcode',
            'company_name' => 'nullable|string|max:100',
            'address'      => 'nullable|string|max:255',
            'phone'        => 'nullable|string|max:30',
            'email'        => 'nullable|email',
            'logo'         => 'nullable|image|max:2048', // max 2MB
        ]);

        $setting = Setting::firstOrCreate([]);

        $data = $request->only(['ticket_type','company_name','address','phone','email']);

        if ($request->hasFile('logo')) { //ini itu ambil data atau image yang di inputkan di inputan di view yang namanya logo
            $path = $request->file('logo')->store('logos', 'public');//setelah itu buatkan folder logos di  storage/app/public/logos nah disana lah disimpan image nya disimpan dengan nama acak
            $data['logo'] = $path;
        }

        $setting->update($data);

        return redirect()->back()->with('success', 'Setting berhasil disimpan!');
    }
}
