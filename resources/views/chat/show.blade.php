<h3>Chat dengan {{ $staff->name }}</h3>

<div style="border:1px solid #ccc; height:300px; overflow-y:scroll">
    @foreach ($messages as $msg)
        <p>
            <b>{{ $msg->sender_role }}:</b> {{ $msg->message }}
        </p>
    @endforeach
</div>

<form method="POST" action="{{ route('chat.send') }}">
    @csrf
    <input type="hidden" name="chat_id" value="{{ $chat->id }}">
    <textarea name="message" required></textarea>
    <button type="submit">Kirim</button>
</form>
