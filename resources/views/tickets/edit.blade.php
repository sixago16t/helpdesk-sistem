@extends('layouts.app')

@section('content')

<h2>Edit Ticket</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Kode Ticket</label>
        <input type="text" name="ticket_code" class="form-control"
            value="{{ old('ticket_code', $ticket->ticket_code) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Judul Ticket</label>
        <input type="text" name="title" class="form-control"
            value="{{ old('title', $ticket->title) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required>{{ old('description', $ticket->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">User</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    {{ old('user_id', $ticket->user_id) == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Teknisi</label>
        <select name="technician_id" class="form-control">
            <option value="">-- Pilih Teknisi --</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    {{ old('technician_id', $ticket->technician_id) == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-control" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $ticket->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Priority</label>
        <select name="priority_id" class="form-control" required>
            @foreach($priorities as $priority)
                <option value="{{ $priority->id }}"
                    {{ old('priority_id', $ticket->priority_id) == $priority->id ? 'selected' : '' }}>
                    {{ $priority->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status_id" class="form-control" required>
            @foreach($statuses as $status)
                <option value="{{ $status->id }}"
                    {{ old('status_id', $ticket->status_id) == $status->id ? 'selected' : '' }}>
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">
        Update
    </button>

    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection