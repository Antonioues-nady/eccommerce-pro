@extends('web.layouts.measter')
@section('title')
@endsection
@section('content')
    <div class="py-5 bg-light">
        <div class="container">
            <!-- Category Header -->
            <div class="row mb-5">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $categories->name }}</li>
                        </ol>
                    </nav>
                    <div class="card border-0 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-4">
                                <img src="{{ Storage::url($categories->image) }}" class="img-fluid rounded-start"
                                    alt="{{ $categories->name }}" style="height: 250px; object-fit: cover; width: 100%;">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h1 class="h2">{{ $categories->name }}</h1>
                                    <p class="lead">{{ $categories->meta_title }}</p>
                                    <p class="card-text">{{ $categories->meta_description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="row">
                <div class="col-12 mb-4">
                    <h2 class="text-center mb-4">{{ __('web.Products') }}</h2>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                        @forelse($categories->products as $product)
                            <div class="col">
                                <div class="card h-100 product-card">
                                    @if ($product->trend == 1)
                                        <span class="position-absolute top-0 end-0 m-2">
                                            <span class="badge bg-danger">Trending</span>
                                        </span>
                                    @endif
                                    <div class="product-image-container">
                                        <img src="{{ Storage::url($product->image) }}" class="card-img-top"
                                            alt="{{ $product->meta_title }}"
                                            style="height: 200px; object-fit: contain; padding: 1rem;">
                                    </div>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $product->meta_title }}</h5>
                                        <p class="card-text text-muted small">
                                            {{ Str::limit($product->meta_description, 100) }}</p>

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            @if ($product->selling_price < $product->price)
                                                <div>
                                                    <span
                                                        class="h5 text-danger">${{ number_format($product->selling_price, 2) }}</span>
                                                    <span
                                                        class="text-muted text-decoration-line-through ms-2">${{ number_format($product->price, 2) }}</span>
                                                    <span class="badge bg-danger ms-2">
                                                        {{ round((($product->price - $product->selling_price) / $product->price) * 100) }}%
                                                        OFF
                                                    </span>
                                                </div>
                                            @else
                                                <span class="h5">${{ number_format($product->price, 2) }}</span>
                                            @endif

                                            @if ($product->qty > 0)
                                                <span class="badge bg-success">In Stock</span>
                                            @else
                                                <span class="badge bg-danger">Out of Stock</span>
                                            @endif
                                        </div>


                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center" role="alert">
                                    No products found in this category.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        .product-image-container {
            background: #fff;
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .card-title {
            min-height: 2.5em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endsection
