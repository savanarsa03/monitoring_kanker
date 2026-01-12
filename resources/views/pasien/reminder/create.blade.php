<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Tambah Reminder</h2>
    </x-slot>

<div class="p-6">
<form action="{{ route('pasien.reminder.store') }}" method="POST">
@csrf

<label>Judul</label>
<input type="text" name="judul" class="border p-2 w-full">

<label>Deskripsi</label>
<textarea name="deskripsi" class="border p-2 w-full"></textarea>

<label>Tanggal</label>
<input type="date" name="tanggal" class="border p-2 w-full">

<label>Waktu</label>
<input type="time" name="waktu" class="border p-2 w-full">

<button class="mt-3 bg-blue-500 text-white px-4 py-2 rounded">Simpan</button>

</form>
</div>
</x-app-layout>
