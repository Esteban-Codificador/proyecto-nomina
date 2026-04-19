@props([
    'label',
    'href' => '#',
    'icon' => null,
    'active' => false,
    'children' => null,
    'permission' => null,
])

@php
    $hasChildren = isset($children) && $children->isNotEmpty();
    // Items sin hijos: activo si la URL matchea
    // Items con hijos: solo marcar activo si se pasó :active="true" explícitamente, NUNCA expandir por default
    $isActive = $hasChildren
        ? (bool) $active
        : ($active || ($href !== '#' && request()->is(trim(parse_url($href, PHP_URL_PATH) ?? '', '/') . '*')));
@endphp

@if($permission)
    @can($permission)
        @include('components.layouts._sidebar-item-content')
    @endcan
@else
    @include('components.layouts._sidebar-item-content')
@endif
