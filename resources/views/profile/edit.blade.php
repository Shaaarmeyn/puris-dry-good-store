
@extends('layouts.portal')

@section('title', 'My Account')
@section('page-heading', 'My Account')

@section('content')

<style>
    .account-page {
        color: #172554;
    }

    .account-heading {
        margin-bottom: 25px;
    }

    .account-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .account-heading p {
        color: #64748b;
        font-size: 14px;
    }

    .account-grid {
        display: grid;
        gap: 22px;
    }

    .account-card {
        background: #ffffff;
        padding: 26px;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(23, 37, 84, 0.05);
    }

    .account-card h3 {
        color: #172554;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .account-card .card-description {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .account-form {
        max-width: 650px;
    }

    .account-form label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .account-form input:not([type="checkbox"]):not([type="hidden"]) {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        color: #172554;
        font-size: 14px;
        outline: none;
        box-sizing: border-box;
        margin-top: 5px;
    }

    .account-form input:focus {
        border-color: #c49a42;
        box-shadow: 0 0 0 3px rgba(196, 154, 66, 0.13);
    }

    .account-form button[type="submit"] {
        background: #172554;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 12px;
    }

    .account-form button[type="submit"]:hover {
        background: #243b78;
    }

    .delete-card {
        border-left: 4px solid #dc6262;
    }

    .delete-card h3 {
        color: #991b1b;
    }

    .delete-card button {
        cursor: pointer;
    }

    @media (max-width: 600px) {
        .account-card {
            padding: 18px;
        }
    }
</style>

<div class="account-page">

    <div class="account-heading">
        <h2>Account Settings</h2>
        <p>Manage your personal information and account security.</p>
    </div>

    <div class="account-grid">

        <!-- Profile Information -->
        <div class="account-card">
            <h3>Profile Information</h3>
            <p class="card-description">
                Update your account name and email address.
            </p>

            <div class="account-form">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Update Password -->
        <div class="account-card">
            <h3>Update Password</h3>
            <p class="card-description">
                Keep your account secure by maintaining a strong password.
            </p>

            <div class="account-form">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="account-card delete-card">
            <h3>Delete Account</h3>
            <p class="card-description">
                Permanently remove your account and its associated data.
            </p>

            <div class="account-form">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</div>

@endsection
