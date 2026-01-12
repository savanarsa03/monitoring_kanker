<x-app-layout>
<x-slot name="header">
<h2 class="font-semibold text-xl">Profil Pasien</h2>
</x-slot>

<div class="p-6">

@if($patient)

<h3 class="font-bold text-lg">Data Pasien</h3>
<p>Nama: {{ $patient->nama }}</p>
<p>Alamat: {{ $patient->alamat }}</p>
<p>No HP: {{ $patient->no_hp }}</p>
<p>TTL: {{ $patient->tempat_lahir }}, {{ $patient->tanggal_lahir }}</p>
<p>Pendidikan: {{ $patient->pendidikan }}</p>
<p>Pekerjaan: {{ $patient->pekerjaan }}</p>
<p>Jenis Kelamin: {{ $patient->jenis_kelamin }}</p>
<p>Stadium Kanker: {{ $patient->stadium_kanker }}</p>
<p>Siklus Kemoterapi: {{ $patient->siklus_kemoterapi }}</p>

<hr class="my-3">

<h3 class="font-bold text-lg">Dukungan Keluarga</h3>
<p>Nama: {{ $patient->keluarga_nama }}</p>
<p>Alamat: {{ $patient->keluarga_alamat }}</p>
<p>No HP: {{ $patient->keluarga_no_hp }}</p>
<p>Hubungan: {{ $patient->keluarga_hubungan }}</p>

@else
<p>Belum ada profile</p>
<a href="{{ route('pasien.profile.create') }}" class="text-blue-500 underline">
    Isi Profile Sekarang
</a>
@endif

</div>
</x-app-layout>
