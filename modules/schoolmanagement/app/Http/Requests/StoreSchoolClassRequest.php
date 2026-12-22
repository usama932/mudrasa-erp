<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Modules\SchoolManagement\Http\Requests\Concerns\UsesOwnCampus;

class StoreSchoolClassRequest extends FormRequest
{
    use UsesOwnCampus;

    public function authorize(): bool
    {
        return $this->user()->can('school_class.create');
    }

    public function rules(): array
    {
        return [
            'campus_id' => ['required', 'integer', 'exists:school_campuses,id'],
            'department_id' => ['required', 'integer', $this->inOwnCampus('school_departments')],
            'name' => ['required', 'string', 'max:255'],
            'numeric_name' => ['nullable', 'integer', 'min:1', 'max:20'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
