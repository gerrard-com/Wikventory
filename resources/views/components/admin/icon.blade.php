@php
    $figmaIcons = [
        'archive' => 'archive',
        'dashboard' => 'dashboard',
        'boxes' => 'boxes',
        'category' => 'category',
        'stock' => 'stock',
        'borrow' => 'borrow',
        'returns' => 'dashboard',
        'maintenance' => 'returns',
        'report' => 'category',
        'settings' => 'stock',
        'help' => 'help',
        'logout' => 'logout',
        'bell' => 'notification',
        'chevron-right' => 'chevron-right',
        'chevron-down' => 'chevron-down',
    ];
@endphp

@if (isset($figmaIcons[$name]))
    <img src="{{ asset('images/figma/' . $figmaIcons[$name] . '.svg') }}" alt="" aria-hidden="true">
@else
    @switch($name)
    @case('menu')
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        @break
    @default
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
    @endswitch
@endif
