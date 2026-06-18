<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        //
    }
    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        //
    }
    public function show(Setting $setting)
    {
        //
    }
    public function edit($settingId)
    {
        $setting =  Setting::findOrFail($settingId);
        return view('admin.setting.setting', compact('setting'));
    }
    public function update(SettingRequest $request, $settingId)
    {
        $setting = Setting::findOrFail($settingId);
        $setting->update($request->all());
        return redirect()->route('setting.edit', $settingId)->with('success', 'Setting Updated Successfully');
    }
    public function destroy(Setting $setting)
    {
        //
    }
}
