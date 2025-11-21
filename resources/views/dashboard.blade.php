@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<!-- Card Statistik User -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card p-3 text-center">
            <h5 class="card-title">Total Users</h5>
            <p class="card-text fs-3">{{ $users->count() }}</p>
        </div>
    </div>
</div>

<!-- Tabel User -->
@if($users->count() > 0)
<table class="table table-striped table-hover text-light">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Tidak ada user yang terdaftar.</p>
@endif

@endsection
