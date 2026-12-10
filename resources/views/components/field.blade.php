@props(['label', 'name', 'type' => 'text', 'required' => false, 'hint' => null, 'value' => null, 'options' => [], 'rows' => 4, 'placeholder' => null])
@php
    $id = $attributes->get('id', $name);
    $control = ($errors->has($name) ? 'border-danger ' : 'border-border-strong hover:border-primary-border ').'w-full rounded-lg border bg-surface/85 px-4 text-sm text-text shadow-xs transition-colors placeholder:text-text-disabled focus:border-primary focus:bg-surface focus:outline-4 focus:outline-offset-0 focus:outline-primary/15';
    $invalid = $errors->has($name) ? 'aria-invalid="true" aria-describedby="'.e($id).'-error"' : '';
@endphp
<div {{ $attributes->only('class')->class('flex flex-col gap-2') }}>
    <label for="{{ $id }}" class="text-[13px] font-semibold leading-4 text-text">
        {{ $label }}@if ($required)<span class="ml-1 text-primary" aria-hidden="true">*</span>@endif
    </label>
    @if ($type === 'select')
        <div class="relative">
            <select id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes->except(['id', 'class']) }} {!! $invalid !!} class="{{ $control }} appearance-none py-3 pr-10 invalid:text-text-disabled">
                @if ($placeholder)
                    <option value="" disabled @selected($value === null)>{{ $placeholder }}</option>
                @endif
                {{-- options: daftar teks, atau [nilai => label] --}}
                @foreach ($options as $key => $option)
                    @php $optionValue = array_is_list($options) ? $option : $key; @endphp
                    <option value="{{ $optionValue }}" @selected((string) $optionValue === (string) $value)>{{ $option }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 size-5 -translate-y-1/2 text-text-secondary" />
        </div>
    @elseif ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @required($required) {{ $attributes->except(['id', 'class']) }} {!! $invalid !!} class="{{ $control }} py-3 leading-[21px]">{{ $value }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes->except(['id', 'class']) }} {!! $invalid !!} class="{{ $control }} py-3">
    @endif
    @if ($hint)
        <p class="text-xs text-text-secondary">{{ $hint }}</p>
    @endif
    @error($name)
        <p id="{{ $id }}-error" class="text-xs font-semibold text-danger">{{ $message }}</p>
    @enderror
</div>
