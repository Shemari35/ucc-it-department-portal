@extends('layouts.portal')

@section('title', 'Edit Course | UCC IT Portal')

@section('content')

<section class="admin-form-container">

    <h1>Edit Course</h1>
    <p>Update the information for {{ $course->course_name }}.</p>

    @if ($errors->any())
        <div class="error-message">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.courses.update', $course) }}" method="POST" class="admin-form">

        @csrf
        @method('PUT')

        <label for="course_code">Course Code</label>
        <input
            type="text"
            id="course_code"
            name="course_code"
            value="{{ old('course_code', $course->course_code) }}"
            required
        >

        <label for="course_name">Course Name</label>
        <input
            type="text"
            id="course_name"
            name="course_name"
            value="{{ old('course_name', $course->course_name) }}"
            required
        >

        <label for="credits">Credits</label>
        <input
            type="number"
            id="credits"
            name="credits"
            value="{{ old('credits', $course->credits) }}"
            min="1"
            required
        >

        <label for="prerequisites">Prerequisites</label>
        <textarea
            id="prerequisites"
            name="prerequisites"
            rows="3"
        >{{ old('prerequisites', $course->prerequisites) }}</textarea>

        <label for="description">Course Description</label>
        <textarea
            id="description"
            name="description"
            rows="5"
            required
        >{{ old('description', $course->description) }}</textarea>

        <button type="submit" class="admin-button">
            Update Course
        </button>

        <a href="{{ route('admin.courses.index') }}" class="back-button">
            Cancel
        </a>

    </form>

</section>

@endsection
