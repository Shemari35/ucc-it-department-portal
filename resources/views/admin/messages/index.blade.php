@extends('layouts.portal')

@section('title', 'Contact Messages')

@section('content')
<div class="admin-container">

    <div class="admin-header">
        <div>
            <h1>Contact Messages</h1>
            <p>View messages submitted to the Head of Department.</p>
        </div>
    </div>

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Date Received</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($messages as $message)
                    <tr>
                        <td>{{ $message->name }}</td>
                        <td>{{ $message->email }}</td>
                        <td>{{ $message->subject }}</td>
                        <td>{{ $message->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <a
                                href="{{ route('admin.messages.show', $message) }}"
                                class="edit-button"
                            >
                                View Message
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">No contact messages received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
