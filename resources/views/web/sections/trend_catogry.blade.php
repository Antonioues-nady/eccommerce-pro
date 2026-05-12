<div class="text-center mt-5 text-primary">
    <h1>Trend Category</h1>
</div>
<div class="owl-carousel trend_product owl-theme py-5">

    @foreach ($categories as $category)
        <div class="item">
            <a href="{{ route('getcategorybyslug', $category->slug) }}">
                <div class="card my-5" style="width: 18rem;">
                    <div class="img">
                        <img src="{{ Storage::url($category->image) }}" class=" card-img-top img-responsive"
                            style="height: 250px; width: 250px;" alt="{{ $category->name }}">
                    </div>
                    <div class="card-body">

                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text">{{ $category->meta_description }}</p>
                        <span class="float-start">
                            {{ $category->meta_title }}
                        </span>


                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
</form>
