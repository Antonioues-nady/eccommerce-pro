<div class="text-center mt-5">
    <h1>Trend Product</h1>
</div>

<div class="owl-carousel trend_product owl-theme py-5">
    @foreach ($products as $product)
        <a href="{{ route('getproductbyslug', [$product->category->slug, $product->slug]) }}">
            <div class="item">
                <div class="card my-5" style="width: 18rem;">
                    <div class="img">
                        <img src="{{ Storage::url($product->image) }}" class=" card-img-top img-responsive"
                            style="height: 250px; width: 250px;" alt="...">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->meta_title }}</h5>
                        <p class="card-text">{{ $product->meta_description }}</p>
                        <span class="float-start">
                            {{ $product->selling_price }}
                        </span>
                        <span class="float-end">
                            <s>{{ $product->price }}</s>
                        </span>

                    </div>
                </div>
            </div>
        </a>
    @endforeach
</div>
