@extends('layout')

@section('title', 'Product Information')

@section('content')
  <h1 class="text-center mb-4">Product Information</h1>

  <!-- Add Product Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <form class="row g-3" method="POST" action="{{route('products.add')}}" method="POST">
        @csrf
        <div class="col-md-6">
            <input type="text" name = "productid" class="form-control" placeholder="Enter Product ID" required>
        </div>
        <div class="col-md-6">
          <input type="text" name = "productname" class="form-control" placeholder="Enter Product Name" required>
        </div>
        <div class="col-md-3">
          <input type="text" name = "productcategory" class="form-control" placeholder="Enter Category" required >
        </div>
        <div class="col-md-6">
          <input type="number" name = "productquantity" class="form-control" placeholder="Enter Quantity" required>
        </div>
         <div class="col-md-3">
          <input type="number" name = "productprice" step="0.01" class="form-control" placeholder="Enter Price" required>
        </div>
        <div class="col-md-1 d-grid">
          <button type = "submit" class="btn btn-primary">Add</button>
        </div>
      </div>
    </form>
    </div>

  <!-- Table for Product List -->
  <div class="card shadow-sm">
    <div class="card-body">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0">Product List</h5>
        <!-- Search -->
        <div class="input-group mb-2">
          <form action="{{route('products.search')}}" method="GET" class="d-flex w-100">
            <input class="form-control me-2" type="search" name="keyword" placeholder="Search product name...">
                <button class="btn btn-outline-primary" type="submit">Search</button>
          </form>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>Product ID</th>
              <th>Product Name</th>
              <th>Product Category</th>
              <th>Product Quantity</th>
              <th>Product Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>101</td>
              <td>Sample Product</td>
              <td>Category A</td>
              <td>10</td>
              <td>500.00</td>
              <td>
                <button class="btn btn-sm btn-warning me-1">Edit</button>
                <!-- Delete button -->
                <form action="{{ route('products.delete', 101) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            <tr>
              <td>102</td>
              <td>Another Product</td>
              <td>Category B</td>
              <td>5</td>
              <td>250.00</td>
              <td>
                <button class="btn btn-sm btn-warning me-1">Edit</button>
                <!-- Delete button -->
                <form action="{{ route('products.delete', 102) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            <!-- More rows can be added here -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const searchBox = document.querySelector("input[name='keyword']");
    if (searchBox) {
      searchBox.focus();
      searchBox.setSelectionRange(searchBox.value.length, searchBox.value.length);
    }
  </script>
@endsection
