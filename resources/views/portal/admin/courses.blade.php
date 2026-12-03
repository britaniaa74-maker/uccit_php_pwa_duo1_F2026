
@extends('portal.layout')

@section('content')

<a href="/admin">← Admin</a>

<h1>Manage Courses</h1>

<a class="btn" href="{{ route('admin.courses.create') }}">
    Add Course
</a>

@foreach($courses as $course)

    <article class="tile">

        <h2>{{ $course->code }} — {{ $course->name }}</h2>

        <a href="{{ route('admin.courses.edit', $course) }}">
            Edit
        </a>

        <!-- Delete course using the custom popup -->
        <form method="POST"
              action="{{ route('admin.courses.destroy', $course) }}"
              onsubmit="return openDeleteModal(this, 'Are you sure you want to delete this course?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="danger">
                Delete
            </button>

        </form>

    </article>

@endforeach

@endsection
