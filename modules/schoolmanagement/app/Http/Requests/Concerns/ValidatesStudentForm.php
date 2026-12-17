<?php

declare(strict_types=1);

namespace Modules\SchoolManagement\Http\Requests\Concerns;

use Illuminate\Validation\Rule;
use Modules\SchoolManagement\Services\SchoolScopeService;

/**
 * Rules shared by the new-student and edit-student forms. They follow the
 * school_students columns, so bad input never reaches the database.
 */
trait ValidatesStudentForm
{
    /**
     * Staff of one campus always save to their own campus.
     */
    protected function prepareForValidation(): void
    {
        $campusId = SchoolScopeService::getUserCampusId($this->user());

        if ($campusId !== null) {
            $this->merge(['campus_id' => $campusId]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function studentRules(): array
    {
        // Non-residents who eat at the madrasa pay for the day meal.
        $paysForMeal = $this->input('residential_status') !== 'resident' && $this->boolean('food_at_madrasa');

        return [
            'student_name' => ['required', 'string', 'max:191'],
            'campus_id' => ['required', 'integer', 'exists:school_campuses,id'],
            'department_id' => ['nullable', 'integer', 'exists:school_departments,id'],
            'class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:school_sections,id'],
            'admission_date' => ['required', 'date'],
            'father_name' => ['nullable', 'string', 'max:191'],
            'b_form_no' => ['nullable', 'string', 'max:50'],
            'father_cnic' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date', 'before_or_equal:today'],
            'age' => ['nullable', 'integer', 'min:1', 'max:100'],
            'education_level' => ['nullable', 'string', 'max:191'],
            'father_profession' => ['nullable', 'string', 'max:191'],
            'designation' => ['nullable', 'string', 'max:191'],
            'monthly_fee' => ['required', 'numeric', 'min:0', 'max:9999999'],
            'phone_no' => ['nullable', 'string', 'max:30'],
            'whatsapp_no' => ['nullable', 'string', 'max:30'],
            'current_address' => ['nullable', 'string', 'max:2000'],
            'permanent_address' => ['nullable', 'string', 'max:2000'],
            'residential_status' => ['filled', 'in:resident,non_resident'],
            'food_at_madrasa' => ['nullable', 'boolean'],
            'food_charges' => [Rule::requiredIf($paysForMeal), 'nullable', 'numeric', 'min:0', 'max:9999999'],
            'hostel_charges' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'enrollment_status' => ['filled', 'in:enrolled,left_self,expelled,completed'],
            'leaving_date' => ['required_unless:enrollment_status,enrolled', 'nullable', 'date'],
            'status_remarks' => ['required_unless:enrollment_status,enrolled', 'nullable', 'string', 'max:2000'],
            'guardian1_name' => ['nullable', 'string', 'max:191'],
            'guardian1_relation' => ['nullable', 'string', 'max:100'],
            'guardian1_phone' => ['nullable', 'string', 'max:30'],
            'guardian2_name' => ['nullable', 'string', 'max:191'],
            'guardian2_relation' => ['nullable', 'string', 'max:100'],
            'guardian2_phone' => ['nullable', 'string', 'max:30'],
            'agreement_date' => ['nullable', 'date'],
            'document_file' => ['nullable', 'file', 'max:5120'],
            'status' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'leaving_date.required_unless' => bi('Leaving date is required when the student is not enrolled.'),
            'status_remarks.required_unless' => bi('Remarks are required when status is not Enrolled.'),
        ];
    }

    public function attributes(): array
    {
        return [
            'student_name' => bi('Student Name'),
            'campus_id' => bi('Campus'),
            'department_id' => bi('Department'),
            'class_id' => bi('Class'),
            'section_id' => bi('Section'),
            'admission_no' => bi('Admission No.'),
            'admission_date' => bi('Admission Date'),
            'father_name' => bi('Father Name'),
            'b_form_no' => bi('B-Form No.'),
            'father_cnic' => bi('Father CNIC'),
            'date_of_birth' => bi('Date of Birth'),
            'age' => bi('Age'),
            'education_level' => bi('Education Level'),
            'father_profession' => bi('Father Profession'),
            'designation' => bi('Designation / Class (Previous)'),
            'monthly_fee' => bi('Monthly Fee'),
            'phone_no' => bi('Phone No.'),
            'whatsapp_no' => bi('WhatsApp No.'),
            'current_address' => bi('Current Address'),
            'permanent_address' => bi('Permanent Address'),
            'residential_status' => bi('Residential Status'),
            'food_charges' => bi('Day Meal Charges'),
            'hostel_charges' => bi('Hostel Charges'),
            'enrollment_status' => bi('Enrollment Status'),
            'leaving_date' => bi('Leaving Date'),
            'status_remarks' => bi('Status Change Remarks'),
            'guardian1_name' => bi('Guardian 1') . ' ' . bi('Name'),
            'guardian1_relation' => bi('Guardian 1') . ' ' . bi('Relation'),
            'guardian1_phone' => bi('Guardian 1') . ' ' . bi('Phone'),
            'guardian2_name' => bi('Guardian 2') . ' ' . bi('Name'),
            'guardian2_relation' => bi('Guardian 2') . ' ' . bi('Relation'),
            'guardian2_phone' => bi('Guardian 2') . ' ' . bi('Phone'),
            'agreement_date' => bi('Agreement Date'),
            'student_image' => bi('Student Photo'),
            'document_file' => bi('Document File'),
            'email' => bi('Email'),
            'password' => bi('Password'),
        ];
    }
}
