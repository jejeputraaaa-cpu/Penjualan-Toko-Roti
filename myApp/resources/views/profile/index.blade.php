@extends('layouts.admin')

@section('title', 'Profil Saya')

@push('styles')
<style>
    .profile-container {
        max-width: 750px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(50, 19, 22, 0.05);
    }

    .profile-heading {
        margin-bottom: 8px;
        color: var(--dark);
        font-size: 23px;
        font-weight: 700;
    }

    .profile-description {
        color: var(--muted);
        margin-bottom: 25px;
        font-size: 14px;
    }

    .profile-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 17px 0;
        border-bottom: 1px solid var(--border);
    }

    .profile-info:last-child {
        border-bottom: none;
    }

    .profile-label {
        color: var(--muted);
        font-size: 14px;
    }

    .profile-value {
        color: var(--dark);
        font-weight: 600;
        text-align: right;
    }

    .role-badge {
        display: inline-block;
        padding: 6px 13px;
        background: #fff3d6;
        color: var(--maroon);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        text-transform: capitalize;
    }

    @media (max-width: 500px) {
        .profile-card {
            padding: 20px;
        }

        .profile-info {
            align-items: flex-start;
            flex-direction: column;
            gap: 7px;
        }

        .profile-value {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
<div class="profile-container">

    <div class="profile-card">
        <h2 class="profile-heading">Profil Saya</h2>
        <p class="profile-description">
            Informasi akun yang sedang digunakan.
        </p>

        <div class="profile-info">
            <span class="profile-label">Nama</span>
            <span class="profile-value">{{ $user->nama }}</span>
        </div>

        <div class="profile-info">
            <span class="profile-label">Username</span>
            <span class="profile-value">{{ $user->username }}</span>
        </div>

        <div class="profile-info">
            <span class="profile-label">Role</span>
            <span class="role-badge">{{ $user->role }}</span>
        </div>
    </div>

</div>
@endsection
