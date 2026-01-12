<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl">
        Isi Profil Pasien
    </h2>
</x-slot>

<div class="p-6">

<form method="POST" action="{{ route('pasien.profile.store') }}">
@csrf

<h3 class="font-bold text-lg mb-2">Data Pasien</h3>

<label>Nama</label>
<input type="text" name="nama" class="border p-2 w-full" required>

<label>Alamat</label>
<input type="text" name="alamat" class="border p-2 w-full">

<label>No HP</label>
<input type="text" name="no_hp" class="border p-2 w-full">

<label>Tempat Lahir</label>
<input type="text" name="tempat_lahir" class="border p-2 w-full">

<label>Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="border p-2 w-full">

<label>Pendidikan</label>
<input type="text" name="pendidikan" class="border p-2 w-full">

<label>Pekerjaan</label>
<input type="text" name="pekerjaan" class="border p-2 w-full">

<label>Jenis Kelamin</label>
<select name="jenis_kelamin" class="border p-2 w-full">
    <option value="">-- pilih --</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select>

<label>Stadium Kanker</label>
<input type="text" name="stadium_kanker" class="border p-2 w-full">

<label>Siklus Kemoterapi</label>
<input type="text" name="siklus_kemoterapi" class="border p-2 w-full">

<hr class="my-4">

<h3 class="font-bold text-lg mb-2">Dukungan Keluarga</h3>

<label>Nama Keluarga</label>
<input type="text" name="keluarga_nama" class="border p-2 w-full">

<label>Alamat Keluarga</label>
<input type="text" name="keluarga_alamat" class="border p-2 w-full">

<label>No HP Keluarga</label>
<input type="text" name="keluarga_no_hp" class="border p-2 w-full">

<label>Hubungan Keluarga</label>
<input type="text" name="keluarga_hubungan" class="border p-2 w-full">

<button class="bg-blue-600 text-white p-2 mt-4">
    Simpan
</button>

</form>

</div>
</x-app-layout>
