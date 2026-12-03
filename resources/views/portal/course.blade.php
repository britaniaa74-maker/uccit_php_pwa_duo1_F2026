@extends('portal.layout')
@section('content')
<a href="/courses">← All courses</a><article class="tile"><small>{{ $course->code }}</small><h1>{{ $course->name }}</h1><p>Credits: {{ $course->credits }}</p><p>Prerequisites: {{ $course->prerequisites ?: 'None' }}</p><p>{{ $course->description }}</p></article>
@endsection
