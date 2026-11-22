@extends('layouts.portal')

@section('title', 'View Contact Message')

@section('content')
<div class="admin-form-container">

    <h1>Contact Message</h1>

    <div class="message-details">

        <p>
            <strong>Sender:</strong>
            {{ $message->name }}
        </p>

        <p>
            <strong>Email:</strong>
            <a href="mailto:{{ $message->email }}">
                {{ $message->email }}
            </a>
        </p>

        <p>
            <strong>Subject:</strong>
            {{ $message->subject }}
        </p>

        <p>
            <strong>Date Received:</strong>
            {{ $message->created_at->format('d M Y, h:i A') }}
        </p>

        <hr>

        <h3>Message Content</h3>

        <div class="message-content">
            {{ $message->message }}
        </div>

    </div>

    <a
        href="{{ route('admin.messages.index') }}"
        class="cancel-button"
    >
        Back to Messages
    </a>

</div>
@endsection
