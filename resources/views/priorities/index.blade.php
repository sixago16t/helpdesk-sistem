@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Priority</h2>

    <a href="{{ route('priorities.create') }}" class="btn btn-primary">
        Tambah Priority
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Priority</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($priorities as $priority)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $priority->name }}</td>

            <td>
                <a href="{{ route('priorities.edit', $priority->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('priorities.destroy', $priority->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">
                Belum ada data
            </td>
        </tr>
        @endforelse
    </tbody>

</table>

@endsection