
@extends('layouts.admin')

@section('title', 'Edit Staff')
@section('page-heading', 'Edit Staff Account')

@section('content')

<div style="background:white; padding:25px; border-radius:10px; max-width:700px;">

    <h2 style="margin-bottom:20px;">Update Staff Information</h2>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label>Full Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                style="width:100%; padding:10px; margin-top:5px; border:1px solid #cbd5e1; border-radius:6px;">
            @error('name') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:15px;">
            <label>Email Address</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                style="width:100%; padding:10px; margin-top:5px; border:1px solid #cbd5e1; border-radius:6px;">
            @error('email') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label>Branch</label>
            <input type="text" name="branch_name"
                value="{{ old('branch_name', $user->branch_name) }}"
                style="width:100%; padding:10px; margin-top:5px; border:1px solid #cbd5e1; border-radius:6px;">
            @error('branch_name') <p style="color:red;">{{ $message }}</p> @enderror
        </div>

        <button type="submit"
            style="background:#172554; color:white; padding:11px 20px; border:0; border-radius:6px; cursor:pointer;">
            Save Changes
        </button>

        <a href="{{ route('users.index') }}"
            style="margin-left:10px; color:#475569; text-decoration:none;">
            Cancel
        </a>

    </form>
</div>

@endsection
