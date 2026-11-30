@extends('layouts.portal')

@section('title', 'Faculty & Staff | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>Faculty & Staff Directory</h1>
        <p>
            Meet the people supporting the Information Technology Department.
            Find staff contact information and learn more about their roles.
        </p>
    </div>
</section>

<section class="staff-container">

    @forelse ($staff as $member)

        <div class="staff-card">

            @if ($member->photo)
                <img
                    src="{{ asset('storage/' . $member->photo) }}"
                    alt="Photo of {{ $member->name }}"
                    class="staff-photo"
                >
            @else
                <div class="staff-placeholder">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
            @endif

            <h2>{{ $member->name }}</h2>

            <p>
                <strong>Position:</strong>
                {{ $member->position }}
            </p>

            @if ($member->department)
                <p>
                    <strong>Department:</strong>
                    {{ $member->department }}
                </p>
            @endif

            @if ($member->phone)
                <p>
                    <strong>Phone:</strong>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $member->phone) }}">
                        {{ $member->phone }}
                    </a>
                </p>
            @endif

            <p>
                <strong>Email:</strong>
                <a href="mailto:{{ $member->email }}">
                    {{ $member->email }}
                </a>
            </p>

            @if ($member->bio)
                <p class="staff-bio">{{ $member->bio }}</p>
            @endif

        </div>

    @empty

        <div class="empty-state">
            <h2>No Staff Members Available</h2>
            <p>Staff information will appear here when records are added.</p>
        </div>

    @endforelse

</section>

@endsection
