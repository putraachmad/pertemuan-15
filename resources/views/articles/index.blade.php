@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="mb-3">Berita Terkini</h1>
            <p class="text-muted">Daftar berita publik yang telah dipublikasikan lengkap dengan kategori, tag, dan profil penulis.</p>
        </div>
        <div class="col-md-4 text-md-right">
            <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk Admin</a>
        </div>
    </div>

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    @if($article->image)
                        <img src="{{ asset('storage/articles/' . $article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2 text-muted small">
                            {{ $article->category->name ?? 'Kategori tidak tersedia' }} · {{ $article->published_at?->format('d M Y') }}
                        </div>
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text text-truncate">{{ $article->excerpt }}</p>
                        <div class="mb-2">
                            @foreach($article->tags as $tag)
                                <span class="badge badge-info">{{ $tag->name }}</span>
                            @endforeach
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada berita yang dipublikasikan.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $articles->links() }}
    </div>
</div>
@endsection
