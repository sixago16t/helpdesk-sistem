@extends('layouts.app')

@section('content')

<h2>Edit Division</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('divisions.update', $division->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nama Division</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $division->name) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('divisions.index') }}" class="btn btn-secondary">Kembali</a>

</form>

@endsection