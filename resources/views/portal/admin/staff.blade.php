
@extends('portal.layout')

@section('content')

<style>
    .field-error {
        color: #b91c1c;
        font-size: 13px;
        display: block;
        margin-top: 5px;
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

    .staff-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 15px;
    }

    .staff-actions form {
        margin: 0;
    }
</style>

<a href="/admin">← Admin</a>

<h1>Manage Staff</h1>

<!-- Add new staff member -->
<form class="tile" method="POST"
      enctype="multipart/form-data"
      action="{{ route('admin.staff.store') }}"
      novalidate>

    @csrf

    <!-- Full Name -->
    <label>
        Full Name
        <input name="name"
               value="{{ old('name') }}"
               placeholder="Enter full name"
               class="@error('name') invalid-field @enderror">
    </label>

    @error('name')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Job Position -->
    <label>
        Position
        <input name="position"
               value="{{ old('position') }}"
               placeholder="Enter job position"
               class="@error('position') invalid-field @enderror">
    </label>

    @error('position')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- International Telephone Number -->
    <label>
        Phone Number
        <input type="tel"
               name="phone"
               value="{{ old('phone') }}"
               placeholder="+18765550101"
               class="@error('phone') invalid-field @enderror">
    </label>

    <span class="field-help">
        Include the country code. Do not use spaces or dashes.
    </span>

    @error('phone')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Email Address -->
    <label>
        Email Address
        <input type="email"
               name="email"
               value="{{ old('email') }}"
               placeholder="name@example.com"
               class="@error('email') invalid-field @enderror">
    </label>

    @error('email')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <!-- Staff Photo -->
    <label>
        Staff Photo
        <input type="file"
               name="photo"
               accept="image/png,image/jpeg"
               class="@error('photo') invalid-field @enderror">
    </label>

    <span class="field-help">
        Accepted formats: JPG, JPEG and PNG. Maximum size: 2 MB.
    </span>

    @error('photo')
        <span class="field-error">{{ $message }}</span>
    @enderror

    <button type="submit">Add Staff</button>

</form>

<!-- Display existing staff members -->
<h2>Existing Staff Members</h2>

@foreach($staff as $person)

    <article class="tile">

        <img class="portrait"
             src="{{ asset('storage/'.$person->photo) }}"
             alt="Photo of {{ $person->name }}">

        <h2>{{ $person->name }}</h2>

        <p>{{ $person->position }}</p>
        <p>{{ $person->phone }}</p>
        <p>{{ $person->email }}</p>

        <!-- Staff management buttons -->
        <div class="staff-actions">

            <!-- Edit staff member -->
            <a class="btn"
               href="{{ route('admin.staff.edit', $person) }}">
                Edit
            </a>

            <!-- Delete staff using custom confirmation popup -->
            <form method="POST"
                  action="{{ route('admin.staff.destroy', $person) }}"
                  onsubmit="return openDeleteModal(this, 'Are you sure you want to delete this staff member and their photo?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="danger">
                    Delete
                </button>

            </form>

        </div>

    </article>

@endforeach

@endsection
