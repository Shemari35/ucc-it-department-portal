@extends('layouts.portal')

@section('title', 'Contact HOD | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>Contact the Head of Department</h1>
        <p>
            Have a question or need assistance?
            Send a message to the Information Technology Department.
        </p>
    </div>
</section>

<section class="contact-container">

    <div class="contact-header">
        <h2>Send Us a Message</h2>
        <p>
            Complete the form below and provide the details of your enquiry.
        </p>
    </div>

    {{-- Display successful submission message --}}
    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="error-message">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="contact-form">

        @csrf

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Enter your full name"
            required
        >

        <label for="email">Email Address</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter your email address"
            required
        >

        <label for="subject">Subject</label>
        <input
            type="text"
            id="subject"
            name="subject"
            value="{{ old('subject') }}"
            placeholder="Enter the subject of your enquiry"
            required
        >

        <label for="message">Message</label>
        <textarea
            id="message"
            name="message"
            rows="6"
            placeholder="Type your message here..."
            required
        >{{ old('message') }}</textarea>

        <button type="submit" class="contact-submit-button">
            Send Message
        </button>

    </form>

</section>

@endsection
