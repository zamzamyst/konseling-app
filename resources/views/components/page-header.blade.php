@props(['title', 'subtitle' => null])
<header class="flex flex-wrap items-end justify-between gap-x-6 gap-y-4">
    <div class="flex max-w-[64ch] flex-col gap-2">
        {{ $breadcrumb ?? '' }}
        <h1 class="text-[28px] font-bold leading-[1.1] tracking-tight sm:text-[32px]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="text-[15px] leading-relaxed text-text-secondary">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</header>
