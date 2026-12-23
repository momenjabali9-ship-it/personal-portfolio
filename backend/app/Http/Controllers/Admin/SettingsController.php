<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(SiteSettings $settings): View
    {
        return view('admin.settings', ['fields' => SiteSettings::FIELDS, 'values' => $settings->all()]);
    }

    public function update(Request $request, SiteSettings $settings): RedirectResponse
    {
        $settings->save($request->validate(
            array_map(fn ($field) => $field[2], SiteSettings::FIELDS),
            [],
            array_map(fn ($field) => $field[0], SiteSettings::FIELDS),
        ));

        return back()->with('success', 'حُفظت الإعدادات.');
    }
}
