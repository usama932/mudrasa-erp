<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Website;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWebsiteSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('school_website.manage');
    }

    public function rules(): array
    {
        return [
            'website_announcement' => ['nullable', 'string', 'max:300'],
            'website_admissions_open' => ['required', 'in:0,1'],
            'website_about' => ['nullable', 'string', 'max:5000'],
            'website_head_name' => ['nullable', 'string', 'max:191'],
            'website_head_title' => ['nullable', 'string', 'max:191'],
            'website_head_message' => ['nullable', 'string', 'max:5000'],
            'website_email' => ['nullable', 'email', 'max:191'],
            'website_whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s]{10,20}$/'],
            'website_facebook' => ['nullable', 'url:https', 'max:300'],
            'website_youtube' => ['nullable', 'url:https', 'max:300'],
            'website_instagram' => ['nullable', 'url:https', 'max:300'],
            'website_office_hours' => ['nullable', 'string', 'max:500'],
            'website_program_hifz' => ['nullable', 'string', 'max:2000'],
            'website_program_gardan' => ['nullable', 'string', 'max:2000'],
            'website_program_tarjuma' => ['nullable', 'string', 'max:2000'],
            'website_program_hifz-matric' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
