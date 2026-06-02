@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Ubah Tag</h1>
        <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.tags.update', $tag) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Tag</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $tag->name) }}" required>
                </div>

                <button class="btn btn-primary">Perbarui</button>
            </form>
        </div>
    </div>
@endsection
