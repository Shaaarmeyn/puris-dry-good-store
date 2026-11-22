
@extends('layouts.admin')

@section('title', 'User Management')
@section('page-heading', 'User Management')

@section('content')

<div style="background:white; padding:20px; border-radius:10px;">

    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>System Users</h2>

        <a href="{{ route('users.create') }}"
           style="background:#172554; color:white; padding:10px 16px; border-radius:6px; text-decoration:none;">
            + Add Staff
        </a>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:12px; margin-bottom:15px; border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#172554; color:white;">
                    <th style="padding:12px;">Name</th>
                    <th style="padding:12px;">Email</th>
                    <th style="padding:12px;">Role</th>
                    <th style="padding:12px;">Branch</th>
                    <th style="padding:12px;">Status</th>
                    <th style="padding:12px;">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr style="border-bottom:1px solid #e2e8f0;">
                        <td style="padding:12px;">{{ $user->name }}</td>

                        <td style="padding:12px;">{{ $user->email }}</td>

                        <td style="padding:12px;">
                            {{ ucfirst($user->role) }}
                        </td>

                        <td style="padding:12px;">
                            {{ $user->branch_name ?? 'N/A' }}
                        </td>

                        <td style="padding:12px;">
                            @if($user->is_active)
                                <span style="background:#dcfce7; color:#166534; padding:5px 10px; border-radius:5px;">
                                    Active
                                </span>
                            @else
                                <span style="background:#fee2e2; color:#991b1b; padding:5px 10px; border-radius:5px;">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td style="padding:12px;">
                            @if($user->role === 'staff')

                                <a href="{{ route('users.edit', $user->id) }}"
                                   style="background:#d97706; color:white; padding:7px 12px; border-radius:5px; text-decoration:none;">
                                    Edit
                                </a>

                                <form action="{{ route('users.toggle-status', $user->id) }}"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to change this staff account status?');">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            style="background:{{ $user->is_active ? '#dc2626' : '#15803d' }}; color:white; padding:7px 12px; border:none; border-radius:5px; cursor:pointer; margin-top:5px;">
                                        {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>

                            @else
                                <span style="color:#64748b;">Admin Account</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:20px; text-align:center;">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
