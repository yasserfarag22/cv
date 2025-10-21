<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'issuing_organization' => ['required', 'string', 'max:255'],
            'issue_date' => ['required', 'date', 'before_or_equal:today'],
            'expiration_date' => ['nullable', 'date', 'after:issue_date'],
            'does_not_expire' => ['boolean'],
            'credential_id' => ['nullable', 'string', 'max:255'],
            'credential_url' => ['nullable', 'url'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الشهادة مطلوب',
            'issuing_organization.required' => 'الجهة المانحة مطلوبة',
            'issue_date.required' => 'تاريخ الإصدار مطلوب',
            'issue_date.before_or_equal' => 'تاريخ الإصدار يجب ألا يكون في المستقبل',
            'expiration_date.after' => 'تاريخ الانتهاء يجب أن يكون بعد تاريخ الإصدار',
            'credential_url.url' => 'رابط الشهادة غير صحيح',
        ];
    }
}
