@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Data Ticket</h2>

    <a href="{{ route('tickets.create') }}" class="btn btn-primary">
        Tambah Ticket
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode Ticket</th>
            <th>Judul</th>
            <th>User</th>
            <th>Teknisi</th>
            <th>Category</th>
            <th>Priority</th>
            <th>Status</th>
            <th width="170">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($tickets as $ticket)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $ticket->ticket_code }}</td>
            <td>{{ $ticket->title }}</td>
            <td>{{ $ticket->user->name ?? '-' }}</td>
            <td>{{ $ticket->technician->name ?? '-' }}</td>
            <td>{{ $ticket->category->name ?? '-' }}</td>
            <td>{{ $ticket->priority->name ?? '-' }}</td>
            <td>{{ $ticket->status->name ?? '-' }}</td>

            <td>
                <a href="{{ route('tickets.edit', $ticket->id) }}"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('tickets.destroy', $ticket->id) }}"
                    method="POST"
                    class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus ticket?')">
                        Hapus
                    </button>

                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="9" class="text-center">
                Belum ada data ticket.
            </td>
        </tr>
        @endforelse
    </tbody>

</table>

@endsection