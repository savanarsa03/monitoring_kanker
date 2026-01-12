<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Jurnal Harian Pasien</h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('patient.journal.create') }}" class="bg-blue-500 text-white px-3 py-2 rounded">
            + Tambah Jurnal
        </a>

        <div class="mt-4">
            @foreach($journals as $j)
                <div class="border p-3 rounded mb-2">
                    <b>Tanggal:</b> {{ $j->tanggal }} <br>
                    <b>Gejala:</b> {{ $j->gejala }} <br>
                    <b>Tingkat Nyeri:</b> {{ $j->tingkat_nyeri }} <br>
                    <b>Catatan:</b> {{ $j->catatan }}
                </div>
            @endforeach
        </div>
    </div>
    <a href="{{ route('pasien.dashboard') }}" 
   class="px-4 py-2 bg-gray-700 text-white rounded">
   ← Kembali ke Dashboard
</a>

</x-app-layout>
