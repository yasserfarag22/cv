<?php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'language_name' => 'required|string|max:100',
            'proficiency_level' => 'required|in:native,fluent,professional,intermediate,basic',
        ]);

        $validated['order'] = $cv->languages()->max('order') + 1;

        $cv->languages()->create($validated);

        return back()->with('success', 'تم إضافة اللغة بنجاح!');
    }

    public function update(Request $request, CV $cv, Language $language)
    {
        $validated = $request->validate([
            'language_name' => 'required|string|max:100',
            'proficiency_level' => 'required|in:native,fluent,professional,intermediate,basic',
        ]);

        $language->update($validated);

        return back()->with('success', 'تم تحديث اللغة بنجاح!');
    }

    public function destroy(CV $cv, Language $language)
    {
        $language->delete();
        return back()->with('success', 'تم حذف اللغة بنجاح!');
    }
}
