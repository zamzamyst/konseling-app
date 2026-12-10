{{-- Dialog statis: dibuka lewat route state (mis. /mahasiswa/registrasi/konfirmasi) --}}
@props(['title', 'subtitle' => null])
<div class="fixed inset-0 z-50 flex animate-fade items-center justify-center bg-primary-hover/35 p-4 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div {{ $attributes->class('glass-strong max-h-[calc(100dvh-2rem)] w-full max-w-[480px] animate-pop overflow-y-auto rounded-lg p-6 sm:p-7') }}>
        {{ $icon ?? '' }}
        <h2 id="modal-title" class="text-2xl font-bold tracking-tight">{{ $title }}</h2>
        @if ($subtitle)
            <p class="mt-1.5 text-sm text-text-secondary">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</div>
