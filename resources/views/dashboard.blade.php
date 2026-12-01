@extends('layouts.portal')

@section('title', 'Dashboard')
@section('content')
@php
    $isAdmin = (bool) auth()->user()->is_admin;
    $maxCredits = max(1, $coursesByCredits->max());
@endphp

<div class="admin-container dashboard">

    {{-- ===== Welcome ===== --}}
    <div class="admin-header">
        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, <strong>{{ auth()->user()->name }}</strong>. Today is {{ now()->format('l, j F Y') }}.</p>
        </div>
        <a href="{{ route('home') }}" class="admin-button">View public site</a>
    </div>

    {{-- ===== Headline stat cards ===== --}}
    <section class="stat-grid" aria-label="Portal totals">
        <div class="stat-card">
            <span class="stat-label">Total Staff</span>
            <span class="stat-value">{{ $stats['total_staff'] }}</span>
            <span class="stat-detail">{{ $stats['lecturers'] }} lecturers · {{ $stats['support_staff'] }} support staff</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">Lecturers</span>
            <span class="stat-value">{{ $stats['lecturers'] }}</span>
            <span class="stat-detail">{{ $stats['lecturer_percent'] }}% of all staff</span>
        </div>

        <div class="stat-card">
            <span class="stat-label">Courses Offered</span>
            <span class="stat-value">{{ $stats['total_courses'] }}</span>
            <span class="stat-detail">{{ $stats['total_credits'] }} credits in total</span>
        </div>

        <div class="stat-card stat-card-accent">
            <span class="stat-label">Messages to HOD</span>
            <span class="stat-value">{{ $stats['total_messages'] }}</span>
            <span class="stat-detail">{{ $stats['messages_this_week'] }} in the last 7 days</span>
        </div>
    </section>

    {{-- ===== Quick actions (admins only) ===== --}}
    @if ($isAdmin)
        <section class="dashboard-panel">
            <h2>Quick Actions</h2>
            <div class="quick-actions">
                <a href="{{ route('admin.courses.create') }}" class="quick-action">+ Add a course</a>
                <a href="{{ route('admin.staff.create') }}" class="quick-action">+ Add a staff member</a>
                <a href="{{ route('admin.courses.index') }}" class="quick-action">Manage courses</a>
                <a href="{{ route('admin.staff.index') }}" class="quick-action">Manage staff</a>
                <a href="{{ route('admin.messages.index') }}" class="quick-action">Read messages</a>
                <a href="{{ route('admin.users.create') }}" class="quick-action">+ Create a user</a>
                <a href="{{ route('admin.users.index') }}" class="quick-action">Manage users</a>
            </div>
        </section>
    @endif

    {{-- ===== Breakdowns ===== --}}
    <div class="dashboard-columns">

        <section class="dashboard-panel">
            <h2>Courses by Credits</h2>
            @if ($stats['total_courses'] === 0)
                <p class="dashboard-empty">No courses yet.</p>
            @else
                <ul class="bar-list">
                    @foreach ($coursesByCredits as $credits => $count)
                        <li>
                            <span class="bar-label">{{ $credits }} {{ Str::plural('credit', $credits) }}</span>
                            <span class="bar-track" aria-hidden="true">
                                <span class="bar-fill" style="width: {{ round($count / $maxCredits * 100) }}%"></span>
                            </span>
                            <span class="bar-count">{{ $count }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="dashboard-panel">
            <h2>Staff by Position</h2>
            @if ($staffByPosition->isEmpty())
                <p class="dashboard-empty">No staff members yet.</p>
            @else
                <ul class="count-list">
                    @foreach ($staffByPosition as $row)
                        <li>
                            <span>{{ $row->position }}</span>
                            <span class="count-badge">{{ $row->total }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- ===== Recent activity ===== --}}
    <div class="dashboard-columns">
        @if ($isAdmin)
            <section class="dashboard-panel">
                <div class="panel-head">
                    <h2>Latest Messages</h2>
                    <a href="{{ route('admin.messages.index') }}">View all</a>
                </div>
                @if ($recentMessages->isEmpty())
                    <p class="dashboard-empty">No messages have been received yet.</p>
                @else
                    <ul class="activity-list">
                        @foreach ($recentMessages as $msg)
                            <li>
                                <a href="{{ route('admin.messages.show', $msg) }}">{{ $msg->subject }}</a>
                                <span class="activity-meta">
                                    From {{ $msg->name }} ·
                                    <time datetime="{{ $msg->created_at?->toIso8601String() }}">{{ $msg->created_at?->diffForHumans() }}</time>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        <section class="dashboard-panel">
            <div class="panel-head">
                <h2>Recently Added Courses</h2>
                <a href="{{ route('courses.index') }}">View all</a>
            </div>
            @if ($recentCourses->isEmpty())
                <p class="dashboard-empty">No courses yet.</p>
            @else
                <ul class="activity-list">
                    @foreach ($recentCourses as $course)
                        <li>
                            <a href="{{ $isAdmin ? route('admin.courses.edit', $course) : route('courses.show', $course) }}">
                                {{ $course->course_code }} – {{ $course->course_name }}
                            </a>
                            <span class="activity-meta">
                                {{ $course->credits }} {{ Str::plural('credit', $course->credits) }}
                                @if ($course->created_at)
                                    · added {{ $course->created_at->diffForHumans() }}
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

</div>
@endsection
