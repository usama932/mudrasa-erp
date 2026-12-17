<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SchoolManagement\Http\Requests\Concerns\ValidatesStudentForm;

class StoreStudentRequest extends FormRequest
{
    use ValidatesStudentForm;

    public function authorize(): bool
    {
        return $this->user()->can('school_student.create');
    }

    public function rules(): array
    {
        return [
            ...$this->studentRules(),
            'admission_no' => ['required', 'string', 'max:50', 'unique:school_students,admission_no'],
            'student_image' => ['required', 'image', 'max:2048'],
            'email' => ['nullable', 'email', 'max:191', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
