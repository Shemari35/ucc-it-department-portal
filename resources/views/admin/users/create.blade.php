@extends('layouts.portal')

@section('title', 'Create User')

@section('content')
<div class="admin-form-container">

    <h1>Create New User</h1>
    <p>Create a login for a staff member. Only administrators can create users.</p>

    @if($errors->any())
        <div class="error-message">
            <strong>Please correct the errors highlighted below.</strong>
        </div>
    @endif

    <form
        action="{{ route('admin.users.store') }}"
        method="POST"
        class="admin-form"
        novalidate
    >
        @csrf

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            autocomplete="name"
            required
            @error('name') class="input-invalid" aria-invalid="true" aria-describedby="name-error" @enderror
        >
        @error('name')
            <span class="field-error" id="name-error">{{ $message }}</span>
        @enderror

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            autocomplete="off"
            required
            @error('email') class="input-invalid" aria-invalid="true" aria-describedby="email-error" @enderror
        >
        @error('email')
            <span class="field-error" id="email-error">{{ $message }}</span>
        @enderror

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            required
            @error('password') class="input-invalid" aria-invalid="true" aria-describedby="password-error" @enderror
        >
        <small>At least 8 characters.</small>
        @error('password')
            <span class="field-error" id="password-error">{{ $message }}</span>
        @enderror

        <label for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
            required
        >

        <div class="checkbox-field">
            <input
                type="checkbox"
                id="is_admin"
                name="is_admin"
                value="1"
                @checked(old('is_admin'))
            >
            <label for="is_admin">Administrator</label>
        </div>
        <small>Administrators can manage courses, staff, messages and users. Leave unticked for a normal user.</small>

        <button type="submit" class="admin-button">
            Create User
        </button>

        <a href="{{ route('admin.users.index') }}" class="back-button">
            Cancel
        </a>

    </form>
</div>
@endsection
