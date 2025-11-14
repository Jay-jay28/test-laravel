@extends('layouts.app')

@section('title','Edit Produk Sepatu')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Edit Produk Sepatu</h1>
    <a href="{{ route('admin.shoes.index') }}" class="btn btn-secondary">Kembali</a>
  </div>

  <form action="{{ route('admin.shoes.update', $shoe) }}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.shoes._form')
    <button class="btn btn-primary">Perbarui</button>
  </form>
@endsection
