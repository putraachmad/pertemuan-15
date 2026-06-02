@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Ubah Artikel Berita</h1>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $article->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tag</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tags as $tag)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}" id="tag-{{ $tag->id }}"
                                    @checked(in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())))>
                                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar Sampul</label>
                    <input type="file" name="image" class="form-control">
                    @if($article->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/articles/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid" style="max-height: 180px;">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Ringkasan</label>
                    <input type="text" name="excerpt" class="form-control" value="{{ old('excerpt', $article->excerpt) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="body" class="form-control" rows="6" required>{{ old('body', $article->body) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Publikasi</label>
                    <input type="date" name="published_at" class="form-control" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}">
                </div>

                <button class="btn btn-primary">Perbarui</button>
            </form>
        </div>
    </div>
@endsection
