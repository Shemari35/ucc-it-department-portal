@extends('layouts.portal')

@section('title', 'Home | UCC IT Portal')

@section('content')

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to the UCC IT Department</h1>

        <p>
            Discover our Information Technology programmes,
            meet our faculty and staff, and explore opportunities
            to develop your skills in the world of technology.
        </p>

        <a href="{{ route('courses.index') }}" class="hero-button">
            Explore Our Courses
        </a>
    </div>
</section>

<section class="welcome-section">
    <div class="admissions-content">
    <h2>About the IT Department</h2>

    <p>
        The Information Technology Department at the University
        of the Commonwealth Caribbean provides students with
        opportunities to develop technical knowledge, practical
        skills and professional experience in computing and technology.
    </p>
    </div>
</section>

<section class="features-section">

    <div class="feature-card">
        <h3>Our Courses</h3>
        <p>Explore the courses offered by our department.</p>
        <a href="{{ route('courses.index') }}">View Courses</a>
    </div>

    <div class="feature-card">
        <h3>Faculty & Staff</h3>
        <p>Get to know the lecturers and staff members.</p>
        <a href="{{ route('staff.index') }}">Meet Our Staff</a>
    </div>

    <div class="feature-card">
        <h3>Admissions</h3>
        <p>Learn more about joining the University.</p>
        <a href="{{ route('admissions') }}">Learn More</a>
    </div>

</section>

@endsection
