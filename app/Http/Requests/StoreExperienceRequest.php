<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExperienceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'is_current' => ['boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
            'achievements' => ['nullable', 'array'],
            'achievements.*' => ['string', 'max:500'],
            'employment_type' => ['nullable', 'string', 'in:full_time,part_time,contract,freelance,internship'],
        ];
    }

    public function messages(): array
    {
        return [
            'job_title.required' => 'المسمى الوظيفي مطلوب',
            'company.required' => 'اسم الشركة مطلوب',
            'start_date.required' => 'تاريخ البداية مطلوب',
            'end_date.after' => 'تاريخ النهاية يجب أن يكون بعد تاريخ البداية',
        ];
    }
}
