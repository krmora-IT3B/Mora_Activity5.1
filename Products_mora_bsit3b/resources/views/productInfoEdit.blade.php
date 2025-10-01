@extends('layout')

@section('title', 'Edit Product Information')

@section('content')
<div class="container">
  <h2 class="mb-4">Edit Product</h2>

  <form action="{{ route('product.update', $index) }}" method="POST">
    @csrf
    <div class="mb-3">
      <label>Product ID</label>
      <input type="text" name="id" class="form-control" value="{{ $product['id'] }}" required>
    </div>

    <div class="mb-3">
      <label>Product Name</label>
      <input type="text" name="name" class="form-control" value="{{ $product['name'] }}" required>
    </div>
    <div class="mb-3">
      <label>Product Category</label>
      <input type="text" name="productcategory" class="form-control" value="{{ $product['category'] }}" required>
    </div>
    <div class="mb-3">
      <label>Product Quantity</label>
      <input type="text" name="productquantity" class="form-control" value="{{ $product['quantity'] }}" required>
    </div>
    <div class="mb-3">
      <label>Product Price</label>
      <input type="text" name="productprice" class="form-control" value="{{ $product['price'] }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('product.list') }}" class="btn btn-secondary">Cancel</a>
  </form>
</div>
@endsection