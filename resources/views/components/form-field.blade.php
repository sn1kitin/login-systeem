@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="veld">
    <label for="{{ $name }}">{{ $label }}</label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ $type === 'password' ? '' : old($name, $value) }}"
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-fout" @enderror
           {{ $attributes }}>

    {{ $slot }}

    <x-form-error :name="$name" />
</div>
