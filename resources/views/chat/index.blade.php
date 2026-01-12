<h3>Pilih Tenaga Medis</h3>

@foreach ($staff as $s)
    <div>
        <p>{{ $s->name }} ({{ ucfirst($s->role) }})</p>
        <a href="{{ route('chat.show', $s->id) }}">Mulai Chat</a>
    </div>
@endforeach
