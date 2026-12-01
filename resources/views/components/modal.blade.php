{{-- Dialog statis: dibuka lewat route state (mis. /mahasiswa/registrasi/konfirmasi) --}}
@props(['title', 'subtitle' => null])
<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div {{ $attributes->class('w-full max-w-[480px] rounded-lg bg-surface p-6 shadow-modal') }}>
        {{ $icon ?? '' }}
        <h2 id="modal-title" class="text-lg font-bold">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1 text-sm text-text-secondary">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
