<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Isi Jurnal Harian</h2>
    </x-slot>

    <div class="p-6">
        <form action="{{ route('patient.journal.store') }}" method="POST">
            @csrf

            <label>Tanggal</label>
            <input type="date" name="tanggal" class="border p-2 w-full" required>

            <label>Gejala / Efek Samping</label>
            <input type="text" name="gejala" class="border p-2 w-full">

            <label>Tingkat Nyeri</label>
            <select name="tingkat_nyeri" class="border p-2 w-full">
                <option value="">- pilih -</option>
                <option value="Ringan">Ringan</option>
                <option value="Sedang">Sedang</option>
                <option value="Berat">Berat</option>
            </select>

            <label>Catatan</label>
            <textarea name="catatan" class="border p-2 w-full"></textarea>

            <button class="bg-green-500 text-white px-4 py-2 mt-3">Simpan</button>
        </form>
    </div>
</x-app-layout>
