@props(['title', 'subtitle' => null])
<header class="flex flex-wrap items-start justify-between gap-4">
    <div class="flex flex-col gap-1">
        {{ $breadcrumb ?? '' }}
        <h1 class="text-2xl font-bold">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-sm text-text-secondary">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</header>
