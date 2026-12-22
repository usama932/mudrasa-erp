<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Admission request from the public website (no login).
 */
class StoreAdmissionApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'program' => ['required', Rule::in(array_keys(config('schoolmanagement.website.programs', [])))],
            'campus_id' => ['nullable', 'integer', Rule::exists('school_campuses', 'id')->where('status', 'active')],
            'student_name' => ['required', 'string', 'max:191'],
            'father_name' => ['required', 'string', 'max:191'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'para_quantity' => ['nullable', 'numeric', 'min:0', 'max:30'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'address' => ['nullable', 'string', 'max:500'],
            'previous_education' => ['nullable', 'string', 'max:191'],
            'message' => ['nullable', 'string', 'max:2000'],
            // Hidden from people; bots fill it in.
            'website' => ['prohibited'],
        ];
    }

    public function attributes(): array
    {
        return [
            'program' => 'شعبہ',
            'campus_id' => 'کیمپس',
            'student_name' => 'طالب علم کا نام',
            'father_name' => 'والد کا نام',
            'date_of_birth' => 'تاریخِ پیدائش',
            'para_quantity' => 'یاد شدہ پارے',
            'phone' => 'فون نمبر',
            'whatsapp' => 'واٹس ایپ نمبر',
            'address' => 'پتہ',
            'previous_education' => 'سابقہ تعلیم',
            'message' => 'مزید معلومات',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'فون نمبر درست لکھیں، مثلاً 0300-1234567',
            'whatsapp.regex' => 'واٹس ایپ نمبر درست لکھیں، مثلاً 0300-1234567',
            'website.prohibited' => 'درخواست قبول نہیں ہوئی۔',
        ];
    }
}
