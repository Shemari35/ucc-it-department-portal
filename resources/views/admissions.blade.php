@extends('layouts.portal')

@section('title', 'Admissions | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>Admissions</h1>
        <p>
            Start your journey towards a future in Information Technology.
            Discover how to apply to the University of the Commonwealth Caribbean.
        </p>
    </div>
</section>

<section class="admissions-container">

    <div class="admissions-content">

        <h2>Join the University of the Commonwealth Caribbean</h2>

        <p>
            The University of the Commonwealth Caribbean provides
            opportunities for students to pursue higher education
            and develop the knowledge and skills needed for their
            chosen careers.
        </p>

        <h2>Why Study Information Technology?</h2>

        <p>
            Information Technology offers opportunities in areas
            such as networking, cybersecurity, software development,
            database management and cloud computing.
        </p>

        <h2>How to Apply</h2>

        <p>
            Prospective students can visit UCC's official undergraduate
            application page to review admission requirements, prepare
            supporting documents and complete the online application.
        </p>

        <a href="https://ucc.edu.jm/apply/undergraduate"
           target="_blank"
           rel="noopener noreferrer"
           class="admissions-button">
            Apply Online at UCC
        </a>

        <h2>Need More Information?</h2>

        <p>
            Contact the Information Technology Department if you
            have questions about its courses or programmes.
        </p>

        <a href="{{ route('contact') }}" class="admissions-contact">
            Contact the Department
        </a>

    </div>

</section>

@endsection
