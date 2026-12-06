@extends('layouts.admin')
@section('title', 'Admin · Pengguna')

@section('admin-content')
<h1 class="section-title h4 mb-3">Pengguna Terdaftar</h1>
<div class="table-responsive card-kosara">
    <table class="table table-kosara mb-0">
        <thead><tr><th>#</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Kontrak</th><th>Bergabung</th></tr></thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>{{ $u->id }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email ?? '-' }}</td>
                    <td><span class="badge {{ $u->role==='admin' ? 'bg-dark' : 'bg-secondary' }}">{{ $u->role }}</span></td>
                    <td>{{ $u->contracts()->count() }}</td>
                    <td>{{ $u->created_at->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $users->links() }}</div>
@endsection
