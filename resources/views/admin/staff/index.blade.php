@extends('layouts.portal')

@section('title', 'Manage Staff')

@section('content')
<div class="admin-container">

    <div class="admin-header">
        <div>
            <h1>Staff Management</h1>
            <p>Manage Faculty and Staff members.</p>
        </div>

        <a href="{{ route('admin.staff.create') }}" class="admin-button">
            Add New Staff
        </a>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($staff as $member)
                    <tr>
                        <td>
                            @if($member->photo)
                                <img
                                    src="{{ asset('storage/' . $member->photo) }}"
                                    alt="{{ $member->name }}"
                                    width="50"
                                    height="50"
                                    style="object-fit: cover; border-radius: 50%;"
                                >
                            @else
                                N/A
                            @endif
                        </td>

                        <td>{{ $member->name }}</td>
                        <td>{{ $member->position }}</td>
                        <td>{{ $member->department ?? 'N/A' }}</td>
                        <td>{{ $member->email }}</td>
                        <td>{{ $member->phone ?? 'N/A' }}</td>

                        <td class="admin-actions">
                            <a
                                href="{{ route('admin.staff.edit', $member) }}"
                                class="edit-button"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.staff.destroy', $member) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this staff member?');"
                            >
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
                        <td colspan="7">No staff members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
