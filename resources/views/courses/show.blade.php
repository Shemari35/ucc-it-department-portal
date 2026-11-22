@extends('layouts.portal')

@section('title', $course->course_name . ' | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>{{ $course->course_name }}</h1>
        <p>Explore the course overview, prerequisites and description.</p>
    </div>
</section>

<section class="course-details-container">

    <div class="course-details-card">

        <div class="course-details-heading">
            <h2>Course Overview</h2>
            <p>Information about this Information Technology course.</p>
        </div>

        <div class="course-info-grid">

            <div class="course-info-item">
                <span>Course Code</span>
                <strong>{{ $course->course_code }}</strong>
            </div>

            <div class="course-info-item">
                <span>Course Name</span>
                <strong>{{ $course->course_name }}</strong>
            </div>

            <div class="course-info-item">
                <span>Credit Hours</span>
                <strong>{{ $course->credits }}</strong>
            </div>

            <div class="course-info-item">
                <span>Prerequisites</span>
                <strong>{{ $course->prerequisites ?? 'None' }}</strong>
            </div>

        </div>

        <div class="course-description">
            <h3>Course Description</h3>
            <p>
                {{ $course->description ?: 'No course description is currently available.' }}
            </p>
        </div>

        <a href="{{ route('courses.index') }}" class="back-button">
            &larr; Back to All Courses
        </a>

    </div>

</section>

@endsection
