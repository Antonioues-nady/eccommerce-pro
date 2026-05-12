@extends('web.layouts.measter')
@section('title')
@endsection
@section('content')
    <div class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm border-0">
                        <div class="row g-0">
                            <!-- Product Image Column -->
                            <div class="col-md-5 p-4">
                                <div class="product-image-container">
                                    <img src="{{ Storage::url($product->image) }}" class="img-fluid rounded-3"
                                        alt="{{ $product->name }}"
                                        style="max-height: 400px; width: 100%; object-fit: contain;">
                                </div>
                            </div>

                            <!-- Product Info Column -->
                            <div class="col-md-7">
                                <div class="card-body p-4">
                                    @if ($product->trend == 1)
                                        <span class="badge bg-danger">trend</span>
                                    @else
                                        <span class="badge bg-danger">not trend</span>
                                    @endif

                                    <!-- Category Badge -->
                                    <div class="mb-3">
                                        <span class="badge bg-secondary">{{ $product->category->name }}</span>
                                    </div>

                                    <!-- Product Title -->
                                    <h1 class="h2 fw-bold mb-3">{{ $product->name }}</h1>

                                    <!-- Price Section -->
                                    <div class="d-flex align-items-center mb-4">
                                        @if ($product->selling_price < $product->price)
                                            <h3 class="text-danger me-3 mb-0">
                                                ${{ number_format($product->selling_price, 2) }}</h3>
                                            <h5 class="text-muted text-decoration-line-through mb-0">
                                                ${{ number_format($product->price, 2) }}</h5>
                                            <span class="badge bg-danger ms-2">
                                                {{ round((($product->price - $product->selling_price) / $product->price) * 100) }}%
                                                OFF
                                            </span>
                                        @else
                                            <h3 class="mb-0">${{ number_format($product->price, 2) }}</h3>
                                        @endif
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-4">
                                        <h5 class="fw-bold mb-2">Description</h5>
                                        <p class="text-muted mb-0">{{ $product->description }}</p>
                                    </div>
                                    <div class="mb-4">
                                        @if ($product->qty > 0)
                                            <span class="badge bg-success">In found</span>
                                        @else
                                            <span class="badge bg-danger">Out of found</span>
                                        @endif

                                    </div>

                                    <!-- Add to Cart -->
                                    <div class="d-grid gap-2 d-md-flex">
                                        <div class="input-group mb-3 me-3" style="max-width: 150px;">
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="decrement">-</button>
                                            <input type="number" class="form-control text-center" value="1"
                                                min="1" id="quantity">
                                            <button class="btn btn-outline-secondary" type="button"
                                                id="increment">+</button>
                                        </div>
                                        <button class="btn btn-dark btn-lg px-4" type="button" onclick="addToCart()">
                                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                        </button>
                                        <input type="hidden" name="product_id" id="product_id" value="{{ $product->id }}">
                                    </div>

                                    <!-- Additional Info -->
                                    <div class="mt-4 pt-3 border-top">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-shield-check text-success me-2"></i>
                                                    <span>Secure Checkout</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="d-flex align-items-center mb-2">
                                                    <i class="bi bi-arrow-return-left text-success me-2"></i>
                                                    <span>Easy Returns</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
        .product-image-container {
            background: #fff;
            border-radius: 0.5rem;
            padding: 1rem;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image-container img {
            transition: transform 0.3s ease;
        }

        .product-image-container:hover img {
            transform: scale(1.05);
        }

        .card {
            border-radius: 1rem;
            overflow: hidden;
        }
    </style>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const incrementBtn = document.getElementById('increment');
            const decrementBtn = document.getElementById('decrement');

            incrementBtn.addEventListener('click', function() {
                quantityInput.value = parseInt(quantityInput.value) + 1;
            });

            decrementBtn.addEventListener('click', function() {
                if (parseInt(quantityInput.value) > 1) {
                    quantityInput.value = parseInt(quantityInput.value) - 1;
                }
            });
        });

        function addToCart() {
            var product_id = $('#product_id').val();
            var quantity = $('#quantity').val();

            $.ajax({
                url: '{{ route('product.addToCart') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: product_id,
                    quantity: quantity // This should match the controller's expected parameter name
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        // Update cart count if needed
                        if (response.cart_count) {
                            $('#cart-count').text(response.cart_count);
                        }
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Error adding product to cart';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    alert(errorMessage);
                }
            });
        }
    </script>
@endsection
