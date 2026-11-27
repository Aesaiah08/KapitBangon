<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingUpdateRequest;
use App\Models\Setting;
use App\Services\CmsContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => Setting::keyValueMap(),
        ]);
    }

    public function update(SettingUpdateRequest $request, CmsContentService $cms): RedirectResponse
    {
        $cms->updateSettings($request->validated(), $request->file('logo'), $request->user());

        return redirect()->route('admin.settings.edit')->with('success', 'Website settings saved.');
    }
}
