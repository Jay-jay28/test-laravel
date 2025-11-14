@extends('layouts.app')

@section('title','Daftar Sepatu')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Daftar Sepatu</h1>
  </div>

  @if($shoes->isEmpty())
    <div class="alert alert-info">Belum ada produk.</div>
  @else
    <div class="row">
      @foreach($shoes as $shoe)
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            @if($shoe->image)
              <img src="{{ $shoe->image }}" class="card-img-top" alt="{{ $shoe->name }}">
            @else
              <svg class="bd-placeholder-img card-img-top" width="100%" height="180" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#868e96"></rect><text x="50%" y="50%" fill="#dee2e6" dy=".3em" text-anchor="middle">No Image</text></svg>
            @endif
            <div class="card-body d-flex flex-column">
              <h5 class="card-title">{{ $shoe->name }}</h5>
              <p class="card-text text-muted mb-2">{{ $shoe->brand }} • Size {{ $shoe->size }}</p>
              <p class="card-text fw-bold mb-3">Rp {{ number_format($shoe->price,0,',','.') }}</p>
              <a href="{{ route('shoes.show', $shoe) }}" class="mt-auto btn btn-primary">Lihat</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif

@endsection
