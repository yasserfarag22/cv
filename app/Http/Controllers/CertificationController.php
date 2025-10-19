<?php

// app/Http/Controllers/CertificationController.php

namespace App\Http\Controllers;

use App\Models\CV;
use App\Models\Certification;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    public function store(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'certification_name' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:500',
            'does_not_expire' => 'boolean',
        ]);

        $validated['order'] = $cv->certifications()->max('order') + 1;

        $cv->certifications()->create($validated);

        return back()->with('success', 'تم إضافة الشهادة بنجاح!');
    }

    public function update(Request $request, CV $cv, Certification $certification)
    {
        $validated = $request->validate([
            'certification_name' => 'required|string|max:255',
            'issuing_organization' => 'required|string|max:255',
            'issue_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:issue_date',
            'credential_id' => 'nullable|string|max:255',
            'credential_url' => 'nullable|url|max:500',
            'does_not_expire' => 'boolean',
        ]);

        $certification->update($validated);

        return back()->with('success', 'تم تحديث الشهادة بنجاح!');
    }

    public function destroy(CV $cv, Certification $certification)
    {
        $certification->delete();
        return back()->with('success', 'تم حذف الشهادة بنجاح!');
    }
}
