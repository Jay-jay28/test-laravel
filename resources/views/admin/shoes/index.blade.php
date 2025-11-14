@extends('layouts.app')

@section('title','Admin - Produk Sepatu')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Produk Sepatu (Admin)</h1>
    <a href="{{ route('admin.shoes.create') }}" class="btn btn-primary">Tambah Produk</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  @if($shoes->isEmpty())
    <div class="alert alert-info">Belum ada produk.</div>
  @else
    <table class="table table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Brand</th>
          <th>Size</th>
          <th>Harga</th>
          <th>Stock</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($shoes as $shoe)
          <tr>
            <td>{{ $shoe->id }}</td>
            <td>{{ $shoe->name }}</td>
            <td>{{ $shoe->brand }}</td>
            <td>{{ $shoe->size }}</td>
            <td>Rp {{ number_format($shoe->price,0,',','.') }}</td>
            <td>{{ $shoe->stock }}</td>
            <td class="text-end">
              <a href="{{ route('shoes.show', $shoe) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
              <a href="{{ route('admin.shoes.edit', $shoe) }}" class="btn btn-sm btn-primary">Edit</a>
              <form action="{{ route('admin.shoes.destroy', $shoe) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus produk ini?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    {{ $shoes->links() }}
  @endif
@endsection
