@extends('layouts.app')

@section('content')

<h2>Tambah Category</h2>

<form action="{{ route('categories.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Category</label>
        <input type="text" name="name" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">
        Simpan
    </button>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>

@endsection