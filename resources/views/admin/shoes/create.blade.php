@extends('layouts.app')

@section('title','Tambah Produk Sepatu')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Tambah Produk Sepatu</h1>
    <a href="{{ route('admin.shoes.index') }}" class="btn btn-secondary">Kembali</a>
  </div>

  <form action="{{ route('admin.shoes.store') }}" method="POST" enctype="multipart/form-data">
    @include('admin.shoes._form')
    <button class="btn btn-primary">Simpan</button>
  </form>
@endsection
