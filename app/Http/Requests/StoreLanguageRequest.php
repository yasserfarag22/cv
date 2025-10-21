<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLanguageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'proficiency' => ['required', 'in:elementary,limited,professional,full_professional,native'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم اللغة مطلوب',
            'proficiency.required' => 'مستوى الإجادة مطلوب',
            'proficiency.in' => 'مستوى الإجادة غير صحيح',
        ];
    }
}
