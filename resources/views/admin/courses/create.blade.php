@extends('layouts.portal')

@section('title', 'Add Course | UCC IT Portal')

@section('content')

<section class="admin-form-container">

    <h1>Add New Course</h1>
    <p>Enter the information for the new IT Department course.</p>

    @if ($errors->any())
        <div class="error-message">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.courses.store') }}" method="POST" class="admin-form">

        @csrf

        <label for="course_code">Course Code</label>
        <input
            type="text"
            id="course_code"
            name="course_code"
            value="{{ old('course_code') }}"
            required
        >

        <label for="course_name">Course Name</label>
        <input
            type="text"
            id="course_name"
            name="course_name"
            value="{{ old('course_name') }}"
            required
        >

        <label for="credits">Credits</label>
        <input
            type="number"
            id="credits"
            name="credits"
            value="{{ old('credits') }}"
            min="1"
            required
        >

        <label for="prerequisites">Prerequisites</label>
        <textarea
            id="prerequisites"
            name="prerequisites"
            rows="3"
        >{{ old('prerequisites') }}</textarea>

        <label for="description">Course Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
        >{{ old('description') }}</textarea>

        <button type="submit" class="admin-button">
            Save Course
        </button>

        <a href="{{ route('admin.courses.index') }}" class="back-button">
            Cancel
        </a>

    </form>

</section>

@endsection
