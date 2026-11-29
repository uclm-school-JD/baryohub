@props(['title', 'description', 'href', 'icon' => '↗'])
<a href="{{ $href }}" class="bh-action">
    <span class="bh-service-icon" aria-hidden="true">{{ $icon }}</span>
    <h3>{{ $title }}</h3><p>{{ $description }}</p>
    <span class="bh-action-open" aria-hidden="true">Open →</span>
</a>
