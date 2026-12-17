@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'value' => null,
    'placeholder' => 'dd/mm/yyyy',
    'hint' => null,
    'required' => false,
    'disabled' => false,
    'min' => null,
    'max' => null,
    // Flatpickr format shown to the user. The form always submits Y-m-d.
    'displayFormat' => 'd/m/Y',
])

@php
    $id ??= $name;

    // disableMobile: the native mobile picker would ignore the display format.
    $pickerOptions = array_filter([
        'dateFormat' => 'Y-m-d',
        'altInput' => true,
        'altFormat' => $displayFormat,
        'allowInput' => true,
        'disableMobile' => true,
        'minDate' => $min,
        'maxDate' => $max,
    ]);
@endphp

<div>
    @if($label)
        <label class="form-label" for="{{ $id }}">
            {{ $label }}

            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    {{--
        Flatpickr hides this input (it keeps its id, name and Y-m-d value) and adds a visible one.
        Labels are moved to the visible field, and clicks in the calendar are kept from reaching
        the page so that they do not close a modal. x-effect shows values set through x-model.
    --}}
    <input
        type="text"
        @if($name) name="{{ $name }}" @endif
        @if($id) id="{{ $id }}" @endif
        value="{{ $name ? old($name, $value) : $value }}"
        placeholder="{{ $placeholder }}"
        @if($required) required @endif
        @if($disabled) disabled @endif
        {{ $attributes->class(['form-control', 'datepicker']) }}
        x-data
        x-init="
            const labels = [...$el.labels];
            flatpickr($el, {
                ...@js($pickerOptions),
                altInputClass: $el.className,
                onReady: (dates, value, picker) => {
                    const visible = picker.altInput;
                    visible.autocomplete = 'off';
                    if ($el.id) visible.id = $el.id + '-display';
                    if ($el.ariaLabel) visible.ariaLabel = $el.ariaLabel;
                    labels.forEach((label) => label.htmlFor = visible.id);
                    picker.calendarContainer.addEventListener('click', (event) => event.stopPropagation());
                },
            });
        "
        @if($attributes->has('x-model'))
            x-effect="$el._flatpickr.setDate($el._x_model.get() || null, false)"
        @endif
        autocomplete="off"
    >
    @if($hint)
        <div class="text-xs text-gray-400 mt-1">{{ $hint }}</div>
    @endif
</div>
