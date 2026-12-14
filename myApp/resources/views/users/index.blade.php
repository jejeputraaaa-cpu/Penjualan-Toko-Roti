@extends('layouts.owner')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@push('styles')
<style>
    .users-heading {
        margin-bottom: 25px;
    }

    .users-heading h2 {
        margin: 0 0 8px;
        color: var(--dark);
        font-size: 24px;
    }

    .users-heading p {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .users-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .users-btn {
        display: inline-block;
        padding: 11px 17px;
        border: 1px solid var(--maroon);
        border-radius: 7px;
        background: var(--maroon);
        color: white;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .users-btn:hover {
        background: var(--red);
        border-color: var(--red);
    }

    .users-btn.secondary {
        background: white;
        color: var(--maroon);
        border-color: var(--border);
    }

    .users-btn.secondary:hover {
        background: var(--cream);
    }

    .users-btn.delete {
        background: #B83232;
        border-color: #B83232;
    }

    .users-btn.delete:hover {
        background: #982727;
    }

    .users-notice {
        padding: 14px 17px;
        margin-bottom: 18px;
        border: 1px solid #cce7d0;
        border-radius: 8px;
        background: #edf7ed;
        color: #286338;
        font-size: 13px;
    }

    .users-table-card {
        width: 100%;
        overflow: hidden;
        background: white;
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .users-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
        text-align: left;
    }

    .users-table th,
    .users-table td {
        padding: 15px 17px;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
        vertical-align: middle;
    }

    .users-table th {
        background: var(--cream);
        color: var(--maroon);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .users-table td {
        color: var(--text);
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    .users-table tbody tr:hover {
        background: #FFFEFA;
    }

    .user-name {
        color: var(--dark);
        font-weight: 700;
    }

    .user-role {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background: #FFF3D6;
        color: #875900;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .user-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .user-actions form {
        margin: 0;
    }

    .user-actions .users-btn {
        padding: 8px 12px;
        font-size: 12px;
    }

    .users-empty {
        padding: 35px !important;
        text-align: center;
        color: var(--muted) !important;
    }

    .users-pagination {
        padding: 18px;
        border-top: 1px solid var(--border);
    }

    .users-pagination nav > div:first-child {
        margin-bottom: 10px;
    }

    @media(max-width: 600px) {
        .users-toolbar {
            align-items: stretch;
            flex-direction: column;
        }

        .users-toolbar .users-btn {
            text-align: center;
        }

        .users-heading h2 {
            font-size: 21px;
        }
    }
</style>
@endpush

@section('content')

<div class="users-heading">
    <h2>Manajemen Pengguna</h2>
    <p>Kelola akun Admin dan Kasir Modern Bakery.</p>
</div>

<div class="users-toolbar">
    <a href="{{ route('owner.dashboard') }}" class="users-btn secondary">
        ← Kembali ke Dashboard
    </a>

    <a href="{{ route('owner.users.create') }}" class="users-btn">
        + Tambah Pengguna
    </a>
</div>

@if (session('success'))
    <div class="users-notice" role="status">
        ✓ {{ session('success') }}
    </div>
@endif

<div class="users-table-card">

    <div class="users-table-wrapper">
        <table class="users-table">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <span class="user-name">
                                {{ $user->nama }}
                            </span>
                        </td>

                        <td>{{ $user->username }}</td>

                        <td>
                            <span class="user-role">
                                {{ $user->role }}
                            </span>
                        </td>

                        <td>
                            <div class="user-actions">

                                <a
                                    href="{{ route('owner.users.edit', $user) }}"
                                    class="users-btn secondary"
                                >
                                    Edit
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('owner.users.destroy', $user) }}"
                                    onsubmit="return confirm('Hapus akun {{ $user->username }}?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="users-btn delete"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="4" class="users-empty">
                            Belum ada akun Admin atau Kasir.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="users-pagination">
        {{ $users->links() }}
    </div>

</div>

@endsection
