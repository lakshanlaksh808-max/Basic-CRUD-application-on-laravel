<h2>Product List</h2>

@foreach($products as $product)
    <div>
        <h3>{{ $product->name }}</h3>
        <p>Price: {{ $product->price }}</p>
        <img src="{{ asset('storage/' . $product->image) }}" width="100">
    </div>
@endforeach



<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4 text-center">Product List</h2>

    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Add Product</a>
    </div>

    <div class="row">
        @foreach($products as $product)
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" height="200">

                <div class="card-body text-center">
                    <h5>{{ $product->name }}</h5>
                    <p>Rs. {{ $product->price }}</p>

                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                        Edit
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

</body>
</html>