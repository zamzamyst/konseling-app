{{-- Figma: Admin / Audit Log (19:1409) — FR-10. Hanya baca --}}
@php $statusLaporan = ['Draf', 'Diajukan', 'Revisi', 'Disetujui']; @endphp
<x-layouts.app title="Audit Log" role="admin" active="audit">
    <x-page-header title="Audit Log" subtitle="Catatan aktivitas penting dan perubahan status laporan. Log tidak dapat diubah atau dihapus." />

    <form method="get" action="{{ route('admin.audit') }}" class="grid gap-4 sm:grid-cols-3">
        <x-field type="select" label="Jenis aktivitas" name="aksi" :value="request('aksi', '')" onchange="this.form.submit()" :options="['' => 'Semua aktivitas'] + \App\Models\AuditLog::AKSI" />
        <x-field type="select" label="Pelaku" name="peran" :value="request('peran', '')" onchange="this.form.submit()" :options="['' => 'Semua peran', 'mahasiswa' => 'Mahasiswa', 'konselor' => 'Konselor', 'admin' => 'Admin']" />
        <x-field label="Tanggal" name="tanggal" type="date" :value="request('tanggal')" onchange="this.form.submit()" />
        <noscript><x-button type="submit" variant="secondary">Terapkan</x-button></noscript>
    </form>

    <x-table>
        <x-slot:head>
            <th>Waktu</th><th>Pelaku</th><th>Aktivitas</th><th>Data</th><th>Perubahan</th>
        </x-slot:head>
        @forelse ($log as $l)
            <tr>
                <td>{{ $l->dibuat_pada->translatedFormat('j M Y, H.i') }}</td>
                <td><x-person :name="$l->pengguna->nama" :meta="ucfirst($l->pengguna->peran)" /></td>
                <td>{{ \App\Models\AuditLog::AKSI[$l->aksi] ?? $l->aksi }}</td>
                <td>{{ str_replace('_', ' ', ucfirst($l->entitas)) }}{{ $l->entitas_id ? ' #'.$l->entitas_id : '' }}</td>
                <td>
                    @if ($l->status_sesudah)
                        <span class="inline-flex items-center gap-1.5">
                            @if (in_array($l->status_sebelum, $statusLaporan, true))<x-report-status :status="$l->status_sebelum" />@elseif ($l->status_sebelum)<x-badge>{{ $l->status_sebelum }}</x-badge>@else<span class="text-text-disabled">—</span>@endif
                            <span class="text-text-secondary" aria-label="menjadi">&rarr;</span>
                            @if (in_array($l->status_sesudah, $statusLaporan, true))<x-report-status :status="$l->status_sesudah" />@else<x-badge>{{ $l->status_sesudah }}</x-badge>@endif
                        </span>
                    @else
                        <span class="text-text-disabled">—</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-text-secondary">Tidak ada aktivitas yang cocok.</td></tr>
        @endforelse
    </x-table>
    {{ $log->links() }}

    <x-note tone="primary">Audit log hanya ditulis oleh sistem dan hanya dapat dibaca oleh admin.</x-note>
</x-layouts.app>
