@extends('portal.layout')
@section('content')
<h1>Contact the HOD</h1><form class="tile" method="POST" action="/contact">@csrf<label>Name<input name="name" value="{{ old('name') }}"></label><label>Email<input name="email" value="{{ old('email') }}"></label><label>Subject<input name="subject" value="{{ old('subject') }}"></label><label>Message<textarea name="message">{{ old('message') }}</textarea></label><button>Send message</button></form>
@endsection
