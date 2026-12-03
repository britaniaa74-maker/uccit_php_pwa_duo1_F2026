@extends('portal.layout')
@section('content')
<a href="/admin">← Admin</a><h1>Messages</h1>@forelse($messages as $message)<article class="tile"><h2>{{ $message->subject }}</h2><p>{{ $message->name }} · {{ $message->email }} · {{ $message->created_at }}</p><p>{{ $message->message }}</p></article>@empty<p>No messages yet.</p>@endforelse
@endsection
