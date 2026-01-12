<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Reminder Pasien</h2>
    </x-slot>

<div class="p-6">
    <a href="{{ route('pasien.reminder.create') }}" class="text-blue-500">+ Tambah Reminder</a>

      @forelse($reminders as $r)
            <div class="border p-4 mt-4 rounded shadow-sm bg-white">
                <p><strong>Judul:</strong> {{ $r->judul }}</p>
                <p><strong>Tanggal:</strong> {{ $r->tanggal }}</p>
                <p><strong>Waktu:</strong> {{ $r->waktu ?? '-' }}</p>
                <p><strong>Deskripsi:</strong> {{ $r->deskripsi ?? '-' }}</p>
                <p><strong>Status:</strong> {{ $r->status ?? 'Belum selesai' }}</p>
            </div>
        @empty
            <p class="mt-4 text-gray-500">Belum ada reminder</p>
        @endforelse
    </div>
</x-app-layout>
