@extends('layouts.portal')

@section('title', 'Manage Courses | UCC IT Portal')

@section('content')

<section class="admin-container">

    <div class="admin-header">
        <div>
            <h1>Manage Courses</h1>
            <p>View, add, edit and delete IT Department courses.</p>
        </div>

        <a href="{{ route('admin.courses.create') }}" class="admin-button">
            Add New Course
        </a>
    </div>

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-table-container">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($courses as $course)

                    <tr>
                        <td>{{ $course->course_code }}</td>
                        <td>{{ $course->course_name }}</td>
                        <td>{{ $course->credits }}</td>

                        <td class="admin-actions">

                            <a href="{{ route('admin.courses.edit', $course) }}" class="edit-button">
                                Edit
                            </a>

                            <form action="{{ route('admin.courses.destroy', $course) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this course?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="4">No courses found.</td>
                    </tr>

                @endforelse
            </tbody>

        </table>

    </div>

</section>

@endsection
