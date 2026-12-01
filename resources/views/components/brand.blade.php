@props(['size' => 'md'])
<div class="flex items-center gap-3">
    <span @class([
        'flex items-center justify-center rounded-md bg-surface font-bold text-primary',
        'size-11 text-base' => $size === 'lg',
        'size-9 text-sm' => $size === 'md',
    ])>LK</span>
    <span class="flex flex-col text-text-on-primary">
        <span @class(['font-bold', 'text-lg leading-[22px]' => $size === 'lg', 'text-base leading-[19px]' => $size === 'md'])>Layanan Konseling</span>
        <span @class(['opacity-90', 'text-[13px]' => $size === 'lg', 'text-xs' => $size === 'md'])>Telkom University</span>
    </span>
</div>
