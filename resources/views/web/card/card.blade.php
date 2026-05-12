@extends('web.layouts.measter')
@section('title')
@section('content')
    <div class="container py-5">
        <h1 class="mb-5">{{ __('webnav.card') }}</h1>
        <div class="row">
            <div class="col-lg-8">
                <!-- Cart Items -->
                <div class="card mb-4">
                    <div class="card-body">
                        @if (isset($card) && $card->count() > 0)
                            @foreach ($card as $item)
                                <div class="row cart-item mb-3">
                                    <div class="col-md-3">
                                        @if ($item->proudect && $item->proudect->image)
                                            <img src="{{ Storage::url($item->proudect->image) }}" alt=""width=" 100"
                                                height="100" class="img-fluid rounded">
                                        @endif
                                    </div>
                                    <div class="col-md-5">
                                        <h5 class="card-title">{{ $item->proudect->name ?? 'Product' }}</h5>
                                        @if ($item->proudect && $item->proudect->category)
                                            <p class="text-muted">Category: {{ $item->proudect->category->name }}</p>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <button class="btn btn-outline-secondary btn-sm" type="button">-</button>
                                            <input style="max-width:100px" type="number"
                                                class="form-control form-control-sm text-center quantity-input"
                                                value="{{ $item->qty }}" min="1">
                                            <button class="btn btn-outline-secondary btn-sm" type="button">+</button>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        @if ($item->proudect)
                                            <p class="fw-bold">${{ number_format($item->proudect->price, 2) }}</p>
                                        @endif
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <hr>
                            @endforeach
                        @else
                            <div class="text-center py-4">
                                <p class="text-muted">Your cart is empty</p>
                                <a href="{{ url('/') }}" class="btn btn-primary">Continue Shopping</a>
                            </div>
                        @endif
                    </div>
                </div>

                @if (isset($card) && $card->count() > 0)
                    <!-- Continue Shopping Button -->
                    <div class="text-start mb-4">
                        <a href="{{ url('/checkout') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Continue paying
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .cart-item img {
            max-width: 100px;
            height: auto;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
        }

        .cart-summary {
            background-color: #f8f9fa;
            border-radius: 10px;
        }
    </style>
@endsection
