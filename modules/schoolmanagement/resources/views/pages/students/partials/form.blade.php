<div class="space-y-6" x-data x-init="schoolStudentForm()">

    {{-- Account Information (optional) --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Account Information') }}
            <span class="text-xs font-normal text-gray-500 ms-2">{{ bi('(Optional — leave blank to skip login creation)') }}</span>
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-inputs.input
                    type="email"
                    name="email"
                    :label="bi('Email')"
                    :value="old('email', $student?->user?->email)"
                    :placeholder="bi('student@school.edu')"
                />
            </div>
            @if(!$student)
            <div>
                <x-inputs.password
                    name="password"
                    :label="bi('Password')"
                    :placeholder="bi('Enter Password')"
                    :autogenerate="true"
                />
            </div>
            @endif
        </div>
    </div>

    {{-- Personal Details --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Personal Details') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-inputs.input
                    name="student_name"
                    :label="bi('Student Name')"
                    :value="old('student_name', $student?->student_name)"
                    :placeholder="bi('Full name')"
                    required
                />
            </div>
            <div>
                <x-inputs.input
                    name="father_name"
                    :label="bi('Father Name')"
                    :value="old('father_name', $student?->father_name)"
                    :placeholder="bi('Father full name')"
                />
            </div>
            <div>
                <x-inputs.date-picker
                    class="form-input"
                    name="date_of_birth"
                    :label="bi('Date of Birth')"
                    :value="old('date_of_birth', $student?->date_of_birth?->format('Y-m-d'))"
                />
            </div>
            <div>
                <x-inputs.input
                    type="number"
                    name="age"
                    :label="bi('Age')"
                    :value="old('age', $student?->currentAge())"
                    :placeholder="bi('Age in years')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="b_form_no"
                    :label="bi('B-Form No.')"
                    :value="old('b_form_no', $student?->b_form_no)"
                    :placeholder="bi('Child B-Form number')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="father_cnic"
                    :label="bi('Father CNIC')"
                    :value="old('father_cnic', $student?->father_cnic)"
                    :placeholder="bi('e.g. 42101-1234567-1')"
                />
            </div>
        </div>
    </div>

    {{-- Enrollment Details --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Enrollment Details') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                @include('schoolmanagement::partials.campus-field', ['value' => $student?->campus_id, 'campuses' => $campuses ?? []])
            </div>
            <div>
                @php $ownDepartmentId = \Modules\SchoolManagement\Services\SchoolScopeService::getUserDepartmentId(auth()->user()); @endphp
                @if ($ownDepartmentId)
                    {{-- Staff of one department (the school clerk) always admit to that department. --}}
                    <span class="form-label">{{ bi('Department') }}</span>
                    <p class="flex h-10 items-center font-semibold text-gray-900 dark:text-white">{{ ($departments ?? [])[$ownDepartmentId] ?? '—' }}</p>
                    <input type="hidden" name="department_id" value="{{ $ownDepartmentId }}">
                @else
                    {{-- Lists only the departments of the chosen campus (script below). --}}
                    @php $departmentValue = (string) old('department_id', $student?->department_id); @endphp
                    <label class="form-label" for="department_id">{{ bi('Department') }}</label>
                    <select name="department_id" id="department_id" class="form-control">
                        <option value="">{{ bi('-- Select Department --') }}</option>
                        @foreach ($departments ?? [] as $id => $name)
                            <option value="{{ $id }}" data-campus="{{ $departmentCampus[$id] ?? '' }}" @selected($departmentValue === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                @endif
            </div>
            <div>
                {{-- Lists only the classes of the chosen campus and department (script below). --}}
                @php $classValue = (string) old('class_id', $student?->class_id); @endphp
                <label class="form-label" for="class_id">{{ bi('Class') }} <span class="text-red-500">*</span></label>
                <select name="class_id" id="class_id" class="form-control" required>
                    <option value="">{{ bi('-- Select Class --') }}</option>
                    @foreach ($classes ?? [] as $id => $name)
                        <option value="{{ $id }}" data-campus="{{ ($classPlacement[$id] ?? null)?->campus_id }}" data-department="{{ ($classPlacement[$id] ?? null)?->department_id }}" @selected($classValue === (string) $id)>{{ $name }}</option>
                    @endforeach
                </select>
                @error('class_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            {{-- Shown only when the chosen class has sections (the school classes). --}}
            <div id="section-field" style="display:none">
                @php $sectionValue = (string) old('section_id', $student?->section_id); @endphp
                <label class="form-label" for="section_id">{{ bi('Section') }}</label>
                <select name="section_id" id="section_id" class="form-control">
                    <option value="">{{ bi('-- Select Section --') }}</option>
                    @foreach ($sections ?? [] as $section)
                        <option value="{{ $section['id'] }}" data-class="{{ $section['class_id'] }}" @selected($sectionValue === (string) $section['id'])>{{ $section['name'] }}</option>
                    @endforeach
                </select>
                @error('section_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <x-inputs.input
                    name="admission_no"
                    :label="bi('Admission No.')"
                    :value="old('admission_no', $student?->admission_no)"
                    required
                />
            </div>
            <div>
                <x-inputs.date-picker
                    class="form-input"
                    name="admission_date"
                    :label="bi('Admission Date')"
                    :value="old('admission_date', $student?->admission_date?->format('Y-m-d') ?? today()->format('Y-m-d'))"
                    required
                />
            </div>
            <div>
                <x-inputs.input
                    type="number"
                    name="monthly_fee"
                    :label="bi('Monthly Fee (PKR)')"
                    :value="old('monthly_fee', $student?->monthly_fee ?? 0)"
                    :placeholder="bi('0.00')"
                    min="0"
                    step="any"
                    required
                />
            </div>
            <div>
                <x-inputs.select
                    name="residential_status"
                    :label="bi('Residential Status')"
                    :options="['non_resident' => bi('Non-Resident'), 'resident' => bi('Resident')]"
                    :value="old('residential_status', $student?->residential_status ?? 'non_resident')"
                />
            </div>

            {{-- Hostel charges — shown only when resident --}}
            <div id="hostel-charges-section" style="display:none">
                <x-inputs.input
                    type="number"
                    name="hostel_charges"
                    :label="bi('Hostel Charges (PKR)')"
                    :value="old('hostel_charges', $student?->hostel_charges)"
                    :placeholder="bi('0.00')"
                    min="0"
                    step="any"
                />
            </div>

            {{-- Day meal section — shown only when non_resident --}}
            <div id="food-section" class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4" style="display:none">
                <div>
                    <label class="form-label">{{ bi('Day Meal at Madrasa') }}</label>
                    <select name="food_at_madrasa" id="food_at_madrasa" class="form-control">
                        <option value="0" {{ !old('food_at_madrasa', $student?->food_at_madrasa) ? 'selected' : '' }}>{{ bi('No – Brings Own Food') }}</option>
                        <option value="1" {{ old('food_at_madrasa', $student?->food_at_madrasa) ? 'selected' : '' }}>{{ bi('Yes – Eats at Madrasa') }}</option>
                    </select>
                </div>
                <div id="food-charges-section" style="display:none">
                    <x-inputs.input
                        type="number"
                        name="food_charges"
                        :label="bi('Day Meal Charges (PKR)')"
                        :value="old('food_charges', $student?->food_charges)"
                        :placeholder="bi('0.00')"
                        min="0"
                        step="any"
                    />
                </div>
            </div>
        </div>
    </div>

    {{-- Enrollment Status --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Enrollment Status') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-inputs.select
                    name="enrollment_status"
                    :label="bi('Enrollment Status')"
                    :options="[
                        'enrolled'   => bi('Enrolled'),
                        'left_self'  => bi('Left (Self)'),
                        'expelled'   => bi('Expelled'),
                        'completed'  => bi('Completed'),
                    ]"
                    :value="old('enrollment_status', $student?->enrollment_status ?? 'enrolled')"
                />
            </div>
            <div id="leaving-date-section" style="display:none">
                <x-inputs.date-picker
                    class="form-input"
                    name="leaving_date"
                    :label="bi('Leaving Date')"
                    :value="old('leaving_date', $student?->leaving_date?->format('Y-m-d'))"
                />
            </div>
            <div id="status-remarks-section" class="md:col-span-2" style="display:none">
                <x-inputs.textarea
                    name="status_remarks"
                    :label="bi('Status Change Remarks')"
                    :value="old('status_remarks', $student?->status_remarks)"
                    :placeholder="bi('Reason for status change (required)')"
                    :rows="3"
                />
                <p class="text-xs text-amber-600 mt-1">{{ bi('Remarks are required when status is not Enrolled.') }}</p>
            </div>
        </div>
    </div>

    {{-- Education & Profession --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Education & Profession') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-inputs.input
                    name="education_level"
                    :label="bi('Education Level')"
                    :value="old('education_level', $student?->education_level)"
                    :placeholder="bi('e.g. Hifz Year 1')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="designation"
                    :label="bi('Designation / Class (Previous)')"
                    :value="old('designation', $student?->designation)"
                    :placeholder="bi('Previous class or rank')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="father_profession"
                    :label="bi('Father Profession')"
                    :value="old('father_profession', $student?->father_profession)"
                    :placeholder="bi('Father occupation')"
                />
            </div>
        </div>
    </div>

    {{-- Contact Details --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Contact Details') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-inputs.input
                    name="phone_no"
                    :label="bi('Phone No.')"
                    :value="old('phone_no', $student?->phone_no)"
                    :placeholder="bi('e.g. 0300-1234567')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="whatsapp_no"
                    :label="bi('WhatsApp No.')"
                    :value="old('whatsapp_no', $student?->whatsapp_no)"
                    :placeholder="bi('e.g. 0300-1234567')"
                />
            </div>
            <div class="col-span-2">
                <x-inputs.textarea
                    name="current_address"
                    :label="bi('Current Address')"
                    :value="old('current_address', $student?->current_address)"
                    :placeholder="bi('Current residential address')"
                    :rows="2"
                />
            </div>
            <div class="col-span-2">
                <x-inputs.textarea
                    name="permanent_address"
                    :label="bi('Permanent Address')"
                    :value="old('permanent_address', $student?->permanent_address)"
                    :placeholder="bi('Permanent home address')"
                    :rows="2"
                />
            </div>
        </div>
    </div>

    {{-- Guardian 1 --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Guardian 1') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <x-inputs.input
                    name="guardian1_name"
                    :label="bi('Name')"
                    :value="old('guardian1_name', $student?->guardian1_name)"
                    :placeholder="bi('Guardian full name')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="guardian1_relation"
                    :label="bi('Relation')"
                    :value="old('guardian1_relation', $student?->guardian1_relation)"
                    :placeholder="bi('e.g. Uncle, Brother')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="guardian1_phone"
                    :label="bi('Phone')"
                    :value="old('guardian1_phone', $student?->guardian1_phone)"
                    :placeholder="bi('Contact number')"
                />
            </div>
        </div>
    </div>

    {{-- Guardian 2 --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Guardian 2') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <x-inputs.input
                    name="guardian2_name"
                    :label="bi('Name')"
                    :value="old('guardian2_name', $student?->guardian2_name)"
                    :placeholder="bi('Guardian full name')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="guardian2_relation"
                    :label="bi('Relation')"
                    :value="old('guardian2_relation', $student?->guardian2_relation)"
                    :placeholder="bi('e.g. Uncle, Neighbour')"
                />
            </div>
            <div>
                <x-inputs.input
                    name="guardian2_phone"
                    :label="bi('Phone')"
                    :value="old('guardian2_phone', $student?->guardian2_phone)"
                    :placeholder="bi('Contact number')"
                />
            </div>
        </div>
    </div>

    {{-- Photo & Documents --}}
    <div>
        <h3 class="text-base font-semibold text-gray-900 dark:text-white pb-2 border-b border-gray-200 dark:border-gray-700 mb-4">
            {{ bi('Photo & Documents') }}
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">{{ bi('Status') }}</label>
                <select name="status" class="form-control">
                    <option value="1" {{ old('status', $student?->status ?? true) ? 'selected' : '' }}>{{ bi('Active') }}</option>
                    <option value="0" {{ !old('status', $student?->status ?? true) ? 'selected' : '' }}>{{ bi('Inactive') }}</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="student_image">
                    {{ bi('Student Photo') }}
                    @if(!$student?->student_image)
                        <span class="text-red-500">*</span>
                    @endif
                </label>
                <input type="file" name="student_image" id="student_image" class="form-control" accept="image/*" @required(!$student?->student_image)>
                @if($student?->student_image)
                <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                    {{ bi('Current:') }}
                    <img src="{{ $student->photoUrl() }}" alt="{{ $student->student_name }}" class="w-16 h-16 rounded-full object-cover">
                </div>
                @endif
            </div>
            <div>
                <label class="form-label">{{ bi('Document File') }}</label>
                <input type="file" name="document_file" class="form-control">
                @if($student?->document_file)
                <p class="text-xs text-gray-500 mt-1">{{ bi('Current:') }} {{ basename($student->document_file) }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="flex mt-4">
        <x-buttons.submit-buttons cancelUrl="{{ route('school.students.index') }}" />
    </div>

</div>

@push('scripts')
<script>
// x-card adds the form to the page only once Alpine runs, so the form calls this itself (x-init).
window.schoolStudentForm = function () {
    var residentialSel  = document.getElementById('residential_status');
    var foodSection     = document.getElementById('food-section');
    var foodAtMadrasa   = document.getElementById('food_at_madrasa');
    var foodCharges     = document.getElementById('food-charges-section');
    var hostelCharges   = document.getElementById('hostel-charges-section');
    var enrollmentSel   = document.getElementById('enrollment_status');
    var leavingSection  = document.getElementById('leaving-date-section');
    var remarksSection  = document.getElementById('status-remarks-section');

    function toggleFood() {
        var isNonResident = residentialSel && residentialSel.value === 'non_resident';
        if (foodSection) foodSection.style.display = isNonResident ? '' : 'none';
        // Optional: the amount may not be decided yet.
        if (hostelCharges) hostelCharges.style.display = isNonResident ? 'none' : '';
        if (!isNonResident && foodAtMadrasa) foodAtMadrasa.value = '0';
        toggleFoodCharges();
    }

    function toggleFoodCharges() {
        var eats = foodAtMadrasa && foodAtMadrasa.value === '1';
        if (!foodCharges) return;
        foodCharges.style.display = eats ? '' : 'none';
        foodCharges.querySelector('input').required = eats;
    }

    function toggleEnrollmentFields() {
        var status = enrollmentSel ? enrollmentSel.value : 'enrolled';
        var notEnrolled = status !== 'enrolled';
        if (leavingSection) leavingSection.style.display = notEnrolled ? '' : 'none';
        if (remarksSection) remarksSection.style.display = notEnrolled ? '' : 'none';
        // The date picker keeps a hidden input next to the visible one; set both.
        var leavingInputs = leavingSection  ? leavingSection.querySelectorAll('input') : [];
        var remarksInput  = remarksSection  ? remarksSection.querySelector('textarea') : null;
        leavingInputs.forEach(function (input) { input.required = notEnrolled; });
        if (remarksInput)  remarksInput.required  = notEnrolled;
    }

    if (residentialSel) residentialSel.addEventListener('change', toggleFood);
    if (foodAtMadrasa)  foodAtMadrasa.addEventListener('change', toggleFoodCharges);
    if (enrollmentSel)  enrollmentSel.addEventListener('change', toggleEnrollmentFields);

    // Fill the age from the date of birth (the picker's hidden input holds Y-m-d).
    var dobInput = document.getElementById('date_of_birth');
    var ageInput = document.getElementById('age');

    // dob: [year, month, day]
    function setAge(dob) {
        var today = new Date();
        var month = today.getMonth() + 1;
        var age   = today.getFullYear() - dob[0];
        if (month < dob[1] || (month === dob[1] && today.getDate() < dob[2])) age--;
        ageInput.value = age >= 1 ? age : '';
    }

    function fillAge() {
        if (dobInput.value) setAge(dobInput.value.split('-').map(Number));
    }

    if (dobInput && ageInput) {
        dobInput.addEventListener('change', fillAge);
        // While typing dd/mm/yyyy in the visible field: fill the age as soon as the date is complete,
        // without waiting for the field to be left. (The picker adds that field after this runs.)
        document.addEventListener('input', function (event) {
            if (event.target.id !== 'date_of_birth-display') return;
            var m = event.target.value.trim().match(/^(\d{1,2})[\/.-](\d{1,2})[\/.-](\d{4})$/);
            if (m && +m[2] >= 1 && +m[2] <= 12 && +m[1] >= 1 && +m[1] <= 31) setAge([+m[3], +m[2], +m[1]]);
        });
    }

    // Dependent dropdowns: campus -> department -> class -> section.
    // (Campus staff have the campus, and the school clerk the department, as hidden fields.)
    var form         = document.getElementById('class_id') ? document.getElementById('class_id').form : null;
    var campusField  = form ? form.querySelector('[name="campus_id"]') : null;
    var deptField    = form ? form.querySelector('[name="department_id"]') : null;
    var classSel     = document.getElementById('class_id');
    var sectionSel   = document.getElementById('section_id');
    var sectionField = document.getElementById('section-field');

    // Shows the options whose data matches; clears a choice that no longer fits. Returns how many fit.
    function keepOptions(select, fits) {
        var shown = 0;
        Array.prototype.forEach.call(select.options, function (opt) {
            if (!opt.value) return;
            var match = fits(opt);
            opt.hidden = !match;
            opt.disabled = !match;
            if (match) shown++;
            if (!match && opt.selected) select.value = '';
        });
        return shown;
    }

    function filterSections() {
        if (!classSel || !sectionSel) return;
        var shown = keepOptions(sectionSel, function (opt) { return opt.dataset.class === classSel.value; });
        sectionField.style.display = shown ? '' : 'none';
    }

    function filterClasses() {
        if (!classSel) return;
        var campus = campusField ? campusField.value : '';
        var dept   = deptField ? deptField.value : '';
        keepOptions(classSel, function (opt) {
            return (!campus || opt.dataset.campus === campus) && (!dept || opt.dataset.department === dept);
        });
        filterSections();
    }

    function filterDepartments() {
        if (deptField && deptField.tagName === 'SELECT') {
            var campus = campusField ? campusField.value : '';
            keepOptions(deptField, function (opt) { return !campus || opt.dataset.campus === campus; });
        }
        filterClasses();
    }

    // A class chosen before its department fills the department in.
    function classChosen() {
        var opt = classSel.options[classSel.selectedIndex];
        if (deptField && deptField.tagName === 'SELECT' && opt && opt.value && opt.dataset.department && !deptField.value) {
            deptField.value = opt.dataset.department;
        }
        filterClasses();
    }

    if (campusField && campusField.tagName === 'SELECT') campusField.addEventListener('change', filterDepartments);
    if (deptField && deptField.tagName === 'SELECT') deptField.addEventListener('change', filterClasses);
    if (classSel) classSel.addEventListener('change', classChosen);

    // init on page load
    toggleFood();
    toggleEnrollmentFields();
    // An older record may have a department that differs from its class: the class wins.
    var savedClass = classSel ? classSel.options[classSel.selectedIndex] : null;
    if (savedClass && savedClass.value && savedClass.dataset.department && deptField && deptField.tagName === 'SELECT') {
        deptField.value = savedClass.dataset.department;
    }
    filterDepartments();
};
</script>
@endpush
