@props(['name', 'meta' => null])
<div class="flex flex-col gap-1">
    <span class="text-[13px] font-semibold">{{ $name }}</span>
    @if ($meta)
        <span class="text-xs text-text-secondary">{{ $meta }}</span>
    @endif
</div>
