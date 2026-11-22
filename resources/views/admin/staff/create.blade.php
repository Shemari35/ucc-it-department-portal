@extends('layouts.portal')

@section('title', 'Add Staff Member')

@section('content')
<div class="admin-form-container">

    <h1>Add New Staff Member</h1>
    <p>Enter the staff member's information below.</p>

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
        action="{{ route('admin.staff.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="admin-form"
    >
        @csrf

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <label for="position">Position</label>
        <input
            type="text"
            id="position"
            name="position"
            value="{{ old('position') }}"
            required
        >

        <label for="department">Department</label>
        <input
            type="text"
            id="department"
            name="department"
            value="{{ old('department') }}"
        >

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >

        <label for="phone">Phone Number</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone') }}"
        >

        <label for="photo">Staff Photo</label>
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
        >{{ old('bio') }}</textarea>

        <button type="submit" class="admin-button">
            Save Staff Member
        </button>

        <a href="{{ route('admin.staff.index') }}" class="cancel-button">
            Cancel
        </a>

    </form>
</div>
@endsection
