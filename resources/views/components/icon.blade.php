@props(['name'])
<svg {{ $attributes->class('icon') }} aria-hidden="true" focusable="false"><use href="{{ \App\View\Asset::url('icons/simapel.svg') }}#{{ $name }}"></use></svg>
