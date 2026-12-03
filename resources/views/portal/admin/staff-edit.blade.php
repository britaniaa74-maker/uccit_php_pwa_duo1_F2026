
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

    .field-help {
        color: #66756f;
        font-size: 12px;
        display: block;
        margin-bottom: 12px;
    }
</style>

<a href="{{ route('admin.staff.index') }}">
    ← Back to Staff
</a>

<h1>Edit Staff Member</h1>

<form class="tile" method="POST"
      action="{{ route('admin.staff.update', $staff) }}"
      enctype="multipart/form-data"
      novalidate>

    @csrf
    @method('PUT')

    <!-- Full Name -->
    <label>
        Full Name
        <input name="name"
               value="{{ old('name', $staff->name) }}"
               class="@error('name') invalid-field @enderror">
    </label>

    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Position -->
    <label>
        Position
        <input name="position"
               value="{{ old('position', $staff->position) }}"
               class="@error('position') invalid-field @enderror">
    </label>

    @error('position')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Phone Number -->
    <label>
        Phone Number
        <input type="tel"
               name="phone"
               value="{{ old('phone', $staff->phone) }}"
               class="@error('phone') invalid-field @enderror">
    </label>

    <span class="field-help">
        Include the country code without spaces or dashes.
    </span>

    @error('phone')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Email Address -->
    <label>
        Email Address
        <input type="email"
               name="email"
               value="{{ old('email', $staff->email) }}"
               class="@error('email') invalid-field @enderror">
    </label>

    @error('email')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Display current staff photo -->
    <h3>Current Photo</h3>

    <img class="portrait"
         src="{{ asset('storage/'.$staff->photo) }}"
         alt="Photo of {{ $staff->name }}">

    <!-- Optional replacement photo -->
    <label>
        Change Photo (Optional)
        <input type="file"
               name="photo"
               accept="image/png,image/jpeg"
               class="@error('photo') invalid-field @enderror">
    </label>

    <span class="field-help">
        Leave empty to keep the current photo.
        Accepted formats: JPG, JPEG and PNG.
        Maximum size: 2 MB.
    </span>

    @error('photo')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <button type="submit">Save Changes</button>

    <a href="{{ route('admin.staff.index') }}">
        Cancel
    </a>

</form>

@endsection

