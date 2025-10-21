<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEducationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'degree' => ['required', 'string', 'max:255'],
            'field_of_study' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after:start_date'],
            'is_current' => ['boolean'],
            'grade' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'degree.required' => 'الدرجة العلمية مطلوبة',
            'field_of_study.required' => 'مجال الدراسة مطلوب',
            'institution.required' => 'اسم المؤسسة التعليمية مطلوب',
            'start_date.required' => 'تاريخ البداية مطلوب',
        ];
    }
}
