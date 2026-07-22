@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Division</h2>

    <a href="{{ route('divisions.create') }}" class="btn btn-primary">
        Tambah Division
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
            <th>Nama Division</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($divisions as $division)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $division->name }}</td>

            <td>
                <a href="{{ route('divisions.edit', $division->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('divisions.destroy', $division->id) }}" method="POST" class="d-inline">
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