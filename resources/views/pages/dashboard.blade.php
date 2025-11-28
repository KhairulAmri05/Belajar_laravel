@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<section class="card">
    <h2>Dashboard</h2>
    <p>Halo, <strong>{{ $user->name ?? auth()->user()->name }}</strong></p>
    <p class="muted">Ringkasan aktivitas artikel kamu.</p>
</section>

<section class="row" style="margin-top: 1rem;">
    <div class="card">
        <h3>Total Artikel</h3>
        <p style="font-size:2rem; margin:.25rem 0;">{{ $totalArticles }}</p>
        <p class="muted">Jumlah seluruh artikel di sistem.</p>
    </div>

    <div class="card">
        <h3>Artikel Kamu</h3>
        <p style="font-size:2rem; margin:.25rem 0;">{{ $myArticles }}</p>
        <p class="muted">Artikel yang ditulis akun kamu.</p>
    </div>

    <div class="card">
        <h3>Aksi Cepat</h3>
        <ul>
            <li><a href="{{ route('articles.create') }}">+ Tambah Artikel</a></li>
            <li><a href="{{ route('articles.index') }}">Lihat Semua Artikel</a></li>
            <li><a href="{{ route('home') }}">Lihat Home</a></li>
        </ul>
    </div>
</section>

<section class="card" style="margin-top: 1rem;">
    <h3>Artikel Terbaru</h3>

    @if($latestArticles->count())
        <div class="row">
            @foreach ($latestArticles as $article)
            <article class="card">
                <h4>
                    <a href="{{ route('articles.show', $article) }}">
                        {{ $article->title }}
                    </a>
                </h4>
                <p class="muted">
                    User #{{ $article->user_id }} • {{ $article->created_at->format('d M Y') }}
                </p>
                <p>{{ Str::limit($article->body, 100) }}</p>
            </article>
            @endforeach
        </div>
    @else
        <p class="muted">Belum ada artikel terbaru.</p>
    @endif
</section>
@endsection
