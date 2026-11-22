@extends('layouts.portal')

@section('title', 'Edit Staff Member')

@section('content')
<div class="admin-form-container">

    <h1>Edit Staff Member</h1>
    <p>Update the staff member's information below.</p>

    @if($errors->any())
        <div class="error-message">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.staff.update', $staff) }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form"
    >
        @csrf
        @method('PUT')

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $staff->name) }}"
            required
        >

        <label for="position">Position</label>
        <input
            type="text"
            id="position"
            name="position"
            value="{{ old('position', $staff->position) }}"
            required
        >

        <label for="department">Department</label>
        <input
            type="text"
            id="department"
            name="department"
            value="{{ old('department', $staff->department) }}"
        >

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $staff->email) }}"
            required
        >

        <label for="phone">Phone Number</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone', $staff->phone) }}"
        >

        <label>Current Photo</label>

        @if($staff->photo)
            <img
                src="{{ asset('storage/' . $staff->photo) }}"
                alt="{{ $staff->name }}"
                width="120"
                style="display: block; margin-bottom: 15px; border-radius: 8px;"
            >
        @else
            <p>No photo uploaded.</p>
        @endif

        <label for="photo">Replace Photo</label>
        <input
            type="file"
            id="photo"
            name="photo"
            accept="image/*"
        >

        <small>Optional. Maximum file size: 2 MB.</small>

        <label for="bio">Biography</label>
        <textarea
            id="bio"
            name="bio"
            rows="5"
        >{{ old('bio', $staff->bio) }}</textarea>

        <button type="submit" class="admin-button">
            Update Staff Member
        </button>

        <a href="{{ route('admin.staff.index') }}" class="cancel-button">
            Cancel
        </a>

    </form>
</div>
@endsection
