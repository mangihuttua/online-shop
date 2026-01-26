@extends('layouts.app')

@section('content')
<div class="container">
<form action="/product/store" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="mb-3">
    <label class="form-label">SKU</label>
    <input type="text" class="form-control @error('sku') is-invalid @enderror" id="" name="sku" value="{{ old('sku') }}">
    @error('sku')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="" name="name" value="{{ old('name') }}">
    @error('name')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
  <label class="form-label">Description</label>
  <textarea class="form-control @error('description') is-invalid @enderror" id="" rows="5" name="description">{{ old('description') }}</textarea>
  @error('description')
    <div class="text-danger mt-2">{{ $message }}</div>
  @enderror
</div>
  <div class="mb-3">
    <label class="form-label">Price</label>
    <input type="text" class="form-control @error('price') is-invalid @enderror" id="" name="price" value="{{ old('price') }}">
    @error('price')
      <div class="text-danger mt-2">{{ $message }}</div>
    @enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Discount</label>
    <input type="text" class="form-control @error('price_discounted') is-invalid @enderror" id="" name="price_discounted" value="{{ old('price_discounted') }}">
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
</div>
  <button type="submit" class="btn btn-primary">Submit</button>
  <a href="/home" class="link btn btn-primary">Cancel</a>
</form>
</div>
@endsection