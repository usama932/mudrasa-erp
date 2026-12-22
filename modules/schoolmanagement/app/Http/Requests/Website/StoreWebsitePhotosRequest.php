<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebsitePhotosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('school_website.manage');
    }

    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'min:1', 'max:20'],
            'photos.*' => ['image', 'max:5120'],
            'title' => ['nullable', 'string', 'max:191'],
        ];
    }

    public function attributes(): array
    {
        return ['photos' => bi('Photos'), 'photos.*' => bi('Photo'), 'title' => bi('Title')];
    }
}
