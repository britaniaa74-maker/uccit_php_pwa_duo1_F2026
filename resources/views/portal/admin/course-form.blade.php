
@extends('portal.layout')

@section('content')

<style>
    .field-error {
        color: #b91c1c;
        font-size: 13px;
        display: block;
        margin-bottom: 12px;
    }

    .invalid-field {
        border: 1px solid #b91c1c !important;
        background: #fff5f5;
    }

    select {
        width: 100%;
        padding: 12px;
        border: 1px solid #b8cbb9;
        border-radius: 8px;
        background: white;
        font-size: 15px;
    }
</style>

<a href="{{ route('admin.courses.index') }}">
    ← Back to Courses
</a>

<h1>{{ $course->exists ? 'Edit Course' : 'Add Course' }}</h1>

<form class="tile" method="POST"
      action="{{ $course->exists ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
      novalidate>

    @csrf

    @if($course->exists)
        @method('PUT')
    @endif

    <!-- Course Code -->
    <label>
        Course Code
        <input name="code"
               placeholder="e.g. ITT307"
               value="{{ old('code', $course->code) }}"
               class="@error('code') invalid-field @enderror">
    </label>

    @error('code')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Course Name -->
    <label>
        Course Name
        <input name="name"
               placeholder="Enter course name"
               value="{{ old('name', $course->name) }}"
               class="@error('name') invalid-field @enderror">
    </label>

    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Credits Dropdown -->
    <label>
        Credits

        <select name="credits"
                class="@error('credits') invalid-field @enderror">

            <option value="">Select Credits</option>

            @for($i = 1; $i <= 6; $i++)
                <option value="{{ $i }}"
                    @selected(old('credits', $course->credits) == $i)>
                    {{ $i }} {{ $i == 1 ? 'Credit' : 'Credits' }}
                </option>
            @endfor

        </select>
    </label>

    @error('credits')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Prerequisites -->
    <label>
        Prerequisites
        <input name="prerequisites"
               placeholder="Enter prerequisites, if any"
               value="{{ old('prerequisites', $course->prerequisites) }}"
               class="@error('prerequisites') invalid-field @enderror">
    </label>

    @error('prerequisites')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Course Description -->
    <label>
        Description
        <textarea name="description"
                  rows="5"
                  placeholder="Enter course description"
                  class="@error('description') invalid-field @enderror">{{ old('description', $course->description) }}</textarea>
    </label>

    @error('description')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <button type="submit">Save Course</button>

    <a href="{{ route('admin.courses.index') }}">
        Cancel
    </a>

</form>

@endsection
