@props(['name'])

@error($name)
    <p class="fout" id="{{ $name }}-fout">{{ $message }}</p>
@enderror
