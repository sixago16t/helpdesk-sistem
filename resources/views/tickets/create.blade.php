@extends('layouts.app')

@section('content')

<h2>Tambah Ticket</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Kode Ticket</label>
        <input type="text" name="ticket_code" class="form-control" value="{{ old('ticket_code') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Judul Ticket</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">User</label>
        <select name="user_id" class="form-control" required>
            <option value="">-- Pilih User --</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}">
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
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">-- Pilih Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Priority</label>
        <select name="priority_id" class="form-control" required>
            <option value="">-- Pilih Priority --</option>
            @foreach($priorities as $priority)
                <option value="{{ $priority->id }}">
                    {{ $priority->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Status</label>
        <select name="status_id" class="form-control" required>
            <option value="">-- Pilih Status --</option>
            @foreach($statuses as $status)
                <option value="{{ $status->id }}">
                    {{ $status->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection