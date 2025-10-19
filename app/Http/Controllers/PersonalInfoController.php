<?php


namespace App\Http\Controllers;

use App\Models\CV;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonalInfoController extends Controller
{
    public function update(Request $request, CV $cv)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'linkedin' => 'nullable|url|max:255',
            'github' => 'nullable|url|max:255',
            'website' => 'nullable|url|max:255',
            'portfolio' => 'nullable|url|max:255',
            'professional_summary' => 'nullable|string|max:1000',
            'job_title' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image
            if ($cv->personalInfo->profile_image) {
                Storage::disk('public')->delete($cv->personalInfo->profile_image);
            }

            $path = $request->file('profile_image')->store('profile-images', 'public');
            $validated['profile_image'] = $path;
        }

        $cv->personalInfo()->updateOrCreate(
            ['cv_id' => $cv->id],
            $validated
        );

        return back()->with('success', 'تم تحديث المعلومات الشخصية بنجاح!');
    }
}
