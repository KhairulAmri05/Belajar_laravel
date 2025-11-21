@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container">

    <h1 class="mb-4">Dashboard</h1>

    <!-- Card Statistik User -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card p-3 text-center bg-dark text-light border-secondary"
             style="width: 200px; height: 50px; border-radius:5px;">
             <h6 class="card-title fs-6">Total User : {{ $users->count() }}</h6>
            </div>
        </div>
    </div>

    <!-- Table User -->
    @if($users->count() > 0)
    <table class="table table-dark table-striped table-hover mt-3">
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

</div>

@endsection
