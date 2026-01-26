@extends('layouts.app')
@section('content')
    <form action="/product/update/{{$product->id}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('POST')
  <div class="mb-3">
    <label for="" class="form-label">SKU</label>
    <input type="text" class="form-control @error('sku') is-invalid @enderror" id="" name="sku"
                 value="{{ old('sku', $product->sku) }}">
    @error('sku')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
   <div class="mb-3">
    <label for="" class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="" name="name"
                 value="{{ old('name', $product->name) }}">
    @error('name')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label for="" class="form-label">Description</label>
     <textarea name="description" id="" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
    @error('description')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
   <div class="mb-3">
    <label for="" class="form-label">price</label>
    <input type="text" class="form-control @error('price') is-invalid @enderror" id="" name="price"
                 value="{{ old('price', $product->price) }}">
    @error('price')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
   <div class="mb-3">
    <label for="" class="form-label">Discount</label>
    <input type="text" class="form-control @error('price_discounted') is-invalid @enderror" id="" name="price_discounted"
                 value="{{ old('price_discounted', $product->price_discounted) }}">
    @error('price_discounted')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
  <label for="formFile" class="form-label">Image</label>
  <input class="form-control @error('image') is-invalid @enderror" type="file" id="" name="image" accept="image/*">
    @error('image')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
    @if($product->image_path)
    <img src="{{ asset('storage/' . $product->image_path) }}" alt="">
    @endif
</div>
  <button type="submit" class="btn btn-primary">Update</button>
</form>
</div>
@endsection