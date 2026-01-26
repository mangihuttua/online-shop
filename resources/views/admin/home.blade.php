@extends('layouts.app')

@section('content')
<div class="container my-4">
        <div class="container">
        <div class="row align-baseline">
        <div class="col-6 fw-bold fs-4">
          Managed Product
         </div>
             <div class="col-6 text-end">
             <a href="/product/create" class="btn btn-success">Add New Product</a>
             </div>
         </div>
    </div>

    <table class="table table-hover my-4">
        <thead>
            <tr class="table-secondary ">
                <th>SKU</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Discount</th>
                <th>Image</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($products as $product)
            <tr>
                <th scope="row">{{ $product->sku }}</th>
                <td>{{ $product->name }}</td>
                <td>{{ $product->description }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->price_discounted }}</td>
                <td><img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" width="100">
                </td>
                <td>{{ $product->created_at }}</td>
                <td>
                    <a href="/product/edit/{{ $product->id }}" class="btn btn-primary">Edit</a>
                    <a href="/product/delete/{{ $product->id }}" class="btn btn-danger"
                       onclick="return confirm('Anda yakin hapus?')">Hapus
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
@endsection
