@extends('layouts.app')

@section('content')

<h2>Tambah Status</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('statuses.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Status</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('statuses.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection