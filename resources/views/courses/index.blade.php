@extends('layouts.portal')

@section('title', 'Courses | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>Information Technology Courses</h1>
        <p>
            Explore the courses offered by the IT Department
            and discover opportunities to develop your technology skills.
        </p>
    </div>
</section>

<section class="courses-container">

    @forelse ($courses as $course)

        <div class="course-card">

            <h2>{{ $course->course_name }}</h2>

            <p>
                <strong>Course Code:</strong>
                {{ $course->course_code }}
            </p>

            <p>
                <strong>Credits:</strong>
                {{ $course->credits }}
            </p>

            <p>
                <strong>Prerequisites:</strong>
                {{ $course->prerequisites ?? 'None' }}
            </p>

            <p>{{ $course->description }}</p>

            <a href="{{ route('courses.show', $course) }}">
                View Course Details
            </a>

        </div>

    @empty

        <div class="empty-state">
            <h2>No Courses Available</h2>
            <p>There are currently no courses available. Please check again later.</p>
        </div>

    @endforelse

</section>

@endsection
