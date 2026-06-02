@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 text-gray-800">Daftar Tag</h1>
        <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">Tambah Tag</a>
    </div>

    @include('admin.partials.alerts')

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Tag</th>
                            <th>Slug</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                            <tr>
                                <td>{{ $loop->iteration + ($tags->currentPage() - 1) * $tags->perPage() }}</td>
                                <td>{{ $tag->name }}</td>
                                <td>{{ $tag->slug }}</td>
                                <td>
                                    <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus tag ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada tag.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tags->links() }}
        </div>
    </div>
@endsection
