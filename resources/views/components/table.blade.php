<div {{ $attributes->class('overflow-x-auto rounded-lg border border-border bg-surface') }}>
    <table class="w-full text-left text-sm [&_td]:px-5 [&_td]:py-3.5 [&_td]:whitespace-nowrap [&_th]:whitespace-nowrap [&_th]:px-5 [&_th]:py-[11px] [&_th]:font-semibold">
        <thead class="border-b border-border bg-surface-muted text-xs text-text-secondary">
            <tr>{{ $head }}</tr>
        </thead>
        <tbody class="divide-y divide-border">
            {{ $slot }}
        </tbody>
    </table>
</div>
