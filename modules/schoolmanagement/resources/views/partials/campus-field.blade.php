{{--
    Campus of a form. Staff of one campus do not choose: their campus is filled in.
    $campuses (id => name, already limited to what the user may see), $value (campus of the record, or null).
--}}
@php $ownCampusId = \Modules\SchoolManagement\Services\SchoolScopeService::getUserCampusId(auth()->user()); @endphp
@if ($ownCampusId)
    @php $campusValue = $value ?: $ownCampusId; @endphp
    <span class="form-label">{{ bi('Campus') }}</span>
    <p class="flex h-10 items-center font-semibold text-gray-900 dark:text-white">{{ $campuses[$campusValue] ?? '—' }}</p>
    <input type="hidden" name="campus_id" value="{{ $campusValue }}">
@else
    <x-inputs.select
        name="campus_id"
        :label="bi('Campus')"
        :options="['' => bi('-- Select Campus --')] + $campuses"
        :value="old('campus_id', $value)"
        required
    />
@endif
