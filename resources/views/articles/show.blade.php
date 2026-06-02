@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('content')
<div class="container py-5">
    <div class="row mb-5 align-items-center">
        <div class="col-lg-8">
            <div class="mb-3">
                <span class="badge bg-secondary">{{ $article->category->name ?? 'Kategori tidak tersedia' }}</span>
            </div>

            <h1 class="display-5 fw-bold">{{ $article->title }}</h1>
            <p class="text-muted mb-2">{{ $article->published_at?->format('d M Y') }}</p>

            <div class="mb-3">
                @foreach($article->tags as $tag)
                    <span class="badge bg-primary me-1">{{ $tag->name }}</span>
                @endforeach
            </div>

            <p class="lead text-secondary">{{ Str::limit($article->excerpt, 180) }}</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">Kembali ke Berita</a>
        </div>
    </div>

    @if($article->image)
        <div class="row mb-4">
            <div class="col-12">
                <img src="{{ asset('storage/articles/' . $article->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $article->title }}">
            </div>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-sm-row gap-2 align-items-center">
            <span class="text-muted">Bagikan artikel ini:</span>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title . ' - ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-primary">Twitter</a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-primary">Facebook</a>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="copyArticleUrl()">Salin Link</button>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="article-body fs-6 text-dark">
                        {!! nl2br(e($article->body)) !!}
                    </div>

                    @if($article->excerpt)
                        <blockquote class="blockquote mt-4 p-4 bg-light rounded border-start border-4 border-primary">
                            <p class="mb-0">{{ $article->excerpt }}</p>
                        </blockquote>
                    @endif
                </div>
            </div>

            @if(!empty($relatedArticles) && $relatedArticles->count())
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Related Articles</h5>
                        <div class="row gy-3">
                            @foreach($relatedArticles as $related)
                                <div class="col-12">
                                    <a href="{{ route('articles.show', $related) }}" class="text-decoration-none text-dark">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1">
                                                <p class="mb-1 text-muted small">{{ $related->category->name ?? 'Umum' }}</p>
                                                <h6 class="mb-1">{{ $related->title }}</h6>
                                                <p class="mb-0 text-muted small">{{ $related->published_at?->format('d M Y') }}</p>
                                            </div>
                                            @if($related->image)
                                                <img src="{{ asset('storage/articles/' . $related->image) }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;" alt="{{ $related->title }}">
                                            @endif
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">Profil Penulis</h5>
                    <div class="mb-3">
                        <p class="mb-1 fw-semibold">{{ $article->author->name }}</p>
                        <p class="text-muted mb-0">{{ $article->author->email }}</p>
                    </div>

                    @if($article->author->profile)
                        @if($article->author->profile->bio)
                            <p class="mb-3">{{ $article->author->profile->bio }}</p>
                        @endif
                        @if($article->author->profile->phone)
                            <p class="mb-2"><strong>Telepon:</strong><br>{{ $article->author->profile->phone }}</p>
                        @endif
                        @if($article->author->profile->website)
                            <p class="mb-0"><strong>Website:</strong><br><a href="{{ $article->author->profile->website }}" target="_blank">{{ $article->author->profile->website }}</a></p>
                        @endif
                    @else
                        <p class="text-muted">Profil penulis belum dilengkapi.</p>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-uppercase text-muted mb-3">Info Tambahan</h6>
                    <p class="mb-2"><strong>Kategori:</strong> {{ $article->category->name ?? 'Umum' }}</p>
                    <p class="mb-2"><strong>Tags:</strong> {{ $article->tags->pluck('name')->join(', ') ?: 'Tidak ada tag' }}</p>
                    <p class="mb-0"><strong>Tanggal Publikasi:</strong> {{ $article->published_at?->format('d M Y') ?? 'Belum ditetapkan' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyArticleUrl() {
        const url = '{{ url()->current() }}';
        navigator.clipboard.writeText(url).then(() => {
            alert('Link artikel berhasil disalin ke clipboard.');
        }).catch(() => {
            alert('Gagal menyalin link. Silakan salin secara manual.');
        });
    }
</script>
@endsection
