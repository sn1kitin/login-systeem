@props(['active' => false])

<a {{ $attributes->class(['nav-link', 'actief' => $active]) }}
   aria-current="{{ $active ? 'page' : 'false' }}">{{ $slot }}</a>
