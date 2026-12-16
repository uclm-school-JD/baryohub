@props(['label', 'value', 'icon' => '▦', 'href' => null])
@if ($href)<a href="{{ $href }}" class="bh-stat bh-stat-link">@else<div class="bh-stat">@endif
    <span class="bh-stat-icon" aria-hidden="true">{{ $icon }}</span>
    <span class="bh-stat-label">{{ $label }}</span>
    <strong>{{ $value }}</strong>
@if ($href)</a>@else</div>@endif
