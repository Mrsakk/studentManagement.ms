<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $schoolName = Setting::get('school_name', 'N P I A');
        $schoolLogo = Setting::get('school_logo');

        return view('settings.index', compact('schoolName', 'schoolLogo'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        Setting::set('school_name', $request->school_name, 'text');

        if ($request->hasFile('school_logo')) {
            $file = $request->file('school_logo');
            $filename = 'logo.'.$file->getClientOriginalExtension();

            $oldLogo = Setting::get('school_logo');
            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            $file->storeAs('public', $filename);
            Setting::set('school_logo', $filename, 'image');
        } elseif ($request->has('existing_logo')) {
            // Keep existing logo when no new file is uploaded
            Setting::set('school_logo', $request->existing_logo, 'image');
        }

        return redirect()->back()->with('success', 'ការកំណត់ត្រូវបានធ្វើបច្ចុប្បន្នភាពដោយជោគជ័យ');
    }

    public function removeLogo()
    {
        if (Setting::get('school_logo')) {
            Storage::disk('public')->delete(Setting::get('school_logo'));
            Setting::set('school_logo', null, 'image');
        }

        return redirect()->back()->with('success', 'រូបតំណាងត្រូវបានលុប');
    }
}
