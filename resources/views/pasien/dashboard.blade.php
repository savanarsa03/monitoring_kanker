<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Pasien
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3>Selamat datang, {{ auth()->user()->name }} 👋</h3>
                <p>Ini adalah dashboard pasien sistem monitoring kanker.</p>
            </div>
        </div>
    </div>
    <hr class="my-4">

@if(!$patient)
    <div class="p-4 bg-yellow-100 border rounded">
        Profil pasien belum diisi.
        <a href="{{ route('pasien.profile.create') }}" class="text-blue-600 underline">
            Isi Profile Sekarang
        </a>
    </div>
@else
    <div class="p-4 bg-green-100 border rounded">
        <h4 class="font-semibold">Ringkasan Profil</h4>
        <p><b>Nama:</b> {{ $patient->nama }}</p>
        <p><b>Alamat:</b> {{ $patient->alamat }}</p>
        <p><b>No HP:</b> {{ $patient->no_hp }}</p>
        <p><b>Tempat Lahir</b>{{$patient->tempat_lahir}}</p>
        <p><b>Tanggal Lahir</b>{{$patient->tanggal_lahir}}</p>
        <p><b>Pendidikan</b>{{$patient->Pendidikan}}</p>
        <p><b>Stadium Kanker</b>{{$patient->stadium_kanker}}</p>
        <p><b>Siklus Kemoterapi</b>{{$patient->siklus_kemoterapi}}</p>
        <h4 class="font-semibold">Ringkasan Profil</h4>
        <p><b>Nama Keluarga</b>{{$patient->keluarga_nama}}</p>
        <p><b>Alamat Keluarga</b>{{$patient->keluarga_alamat}}</p>
        <p><b>No Hp Keluarga</b>{{$patient->keluarga_no_hp}}</p>
        <p><b>Hubungan Keluarga</b>{{$patient->keluarga_hubungan}}</p>
    </div>
@endif

 {{-- <div class="mt-6">
    <h3 class="text-lg font-semibold mb-3">Jurnal Harian Kamu</h3>

    <a href="{{ route('patient.journal.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Buat Jurnal Baru
    </a>

    <hr class="my-4"> --}}

    {{-- Jika ada jurnal --}}
    {{-- @if(isset($journals) && $journals->count() > 0)
        <ul>
            @foreach($journals as $j)
                <li class="mb-2">
                    <strong>{{ $j->tanggal }}</strong> - 
                    {{ Str::limit($j->keluhan, 50) }}
                    <a href="{{ route('patient.journal.show', $j->id) }}" class="text-blue-500">
                        Lihat
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>Belum ada jurnal. Silakan buat jurnal pertama kamu 😊</p>
    @endif
</div> --}} 

<hr class="my-4">

<h3 class="font-semibold text-lg">Jurnal Harian Terbaru</h3>

    <a href="{{ route('patient.journal.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded">
        + Buat Jurnal Baru
    </a>

@if($journals->count() > 0)
    @foreach($journals as $j)
        <div class="p-4 my-2 border rounded">
            <strong>Tanggal:</strong> {{ $j->tanggal }} <br>
            <strong>Gejala:</strong> {{ $j->gejala }} <br>
            <strong>Tingkat Nyeri:</strong> {{ $j->tingkat_nyeri }} <br>
            <strong>Catatan:</strong> {{ $j->catatan ?? '-' }}
        </div>
    @endforeach
@else
    <p>Belum ada jurnal harian.</p>
@endif

<h2 class="text-lg font-semibold mt-6">Reminder</h2>
<a href="{{ route('pasien.reminder.create') }}" class="text-blue-500 text-sm">+ Buat Reminder</a>

@if($reminders->count() > 0)
    @foreach($reminders as $r)
        <div class="mt-3 p-3 border rounded bg-gray-50">
            <p><strong>Judul:</strong> {{ $r->judul }}</p>
            <p><strong>Tanggal:</strong> {{ $r->tanggal }}</p>
            <p><strong>Waktu:</strong> {{ $r->waktu }}</p>
            <p><strong>Deskripsi:</strong> {{ $r->Deskripsi }}</p>
            <p><strong>Status:</strong> {{ $r->Status }}</p>
        </div>
    @endforeach
@else
    <p class="text-gray-500 text-sm mt-2">Belum ada reminder.</p>
@endif

<a href="{{ route('chat.list') }}" class="btn btn-primary">
    Chat Tenaga Medis
</a>


</x-app-layout>
