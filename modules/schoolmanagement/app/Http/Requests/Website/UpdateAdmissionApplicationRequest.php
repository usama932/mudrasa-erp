<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\SchoolManagement\Models\AdmissionApplication;

class UpdateAdmissionApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('school_admission.manage');
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(AdmissionApplication::STATUSES)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
