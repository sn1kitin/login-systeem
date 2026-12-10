@props(['name', 'label', 'type' => 'text'])

<div class="veld">
    <label for="{{ $name }}">{{ $label }}</label>

    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ $type === 'password' ? '' : old($name) }}"
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-fout" @enderror
           {{ $attributes }}>

    {{ $slot }}

    <x-form-error :name="$name" />
</div>
