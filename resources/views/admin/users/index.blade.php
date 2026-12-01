@extends('layouts.portal')

@section('title', 'Manage Users')

@section('content')
<div class="admin-container">

    <div class="admin-header">
        <div>
            <h1>User Accounts</h1>
            <p>Everyone who can log in to the portal. New accounts are created here by an administrator.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="admin-button">
            Create New User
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
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>
                            {{ $user->name }}
                            @if($user->is(auth()->user()))
                                <small>(you)</small>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->is_admin)
                                <span class="role-badge role-admin">Administrator</span>
                            @else
                                <span class="role-badge">User</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at?->format('j M Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection
