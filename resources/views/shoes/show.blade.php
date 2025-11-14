@extends('layouts.app')

@section('title', $shoe->name)

@section('content')
  <div class="row">
    <div class="col-md-6">
      @if($shoe->image)
        <img src="{{ $shoe->image }}" class="img-fluid" alt="{{ $shoe->name }}">
      @else
        <div class="border p-5 text-center text-muted">No Image</div>
      @endif
    </div>
    <div class="col-md-6">
      <h1 class="h3">{{ $shoe->name }}</h1>
      <p class="text-muted">{{ $shoe->brand }} • Size {{ $shoe->size }}</p>
      <h3 class="fw-bold">Rp {{ number_format($shoe->price,0,',','.') }}</h3>
      <p class="mt-3">{{ $shoe->description }}</p>

      <div class="mt-4">
        <a href="#" class="btn btn-success me-2">Tambah ke Keranjang</a>
        <a href="{{ route('shoes.index') }}" class="btn btn-secondary">Kembali</a>
      </div>
    </div>
  </div>
@endsection
