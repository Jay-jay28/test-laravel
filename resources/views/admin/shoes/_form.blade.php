@csrf

<div class="mb-3">
  <label for="name" class="form-label">Nama</label>
  <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $shoe->name ?? '') }}" required>
  @error('name') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
  <label for="sku" class="form-label">SKU</label>
  <input type="text" name="sku" id="sku" class="form-control" value="{{ old('sku', $shoe->sku ?? '') }}">
  @error('sku') <div class="text-danger">{{ $message }}</div> @enderror
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="brand" class="form-label">Brand</label>
    <input type="text" name="brand" id="brand" class="form-control" value="{{ old('brand', $shoe->brand ?? '') }}">
  </div>
  <div class="col-md-3 mb-3">
    <label for="size" class="form-label">Size</label>
    <input type="text" name="size" id="size" class="form-control" value="{{ old('size', $shoe->size ?? '') }}">
  </div>
  <div class="col-md-3 mb-3">
    <label for="stock" class="form-label">Stock</label>
    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $shoe->stock ?? 0) }}" min="0">
  </div>
</div>

<div class="row">
  <div class="col-md-6 mb-3">
    <label for="price" class="form-label">Harga (Rp)</label>
    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $shoe->price ?? 0) }}" step="0.01" min="0">
  </div>
  <div class="col-md-6 mb-3">
    <label for="image" class="form-label">Gambar (opsional)</label>
    <input type="file" name="image" id="image" class="form-control">
    @if(!empty($shoe->image))
      <div class="mt-2">
        <img src="{{ $shoe->image }}" alt="{{ $shoe->name }}" style="max-width:150px;">
      </div>
    @endif
  </div>
</div>

<div class="mb-3">
  <label for="description" class="form-label">Deskripsi</label>
  <textarea name="description" id="description" class="form-control" rows="4">{{ old('description', $shoe->description ?? '') }}</textarea>
</div>
