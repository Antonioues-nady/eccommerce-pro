@extends('web.layouts.measter')
@section('title')
@endsection
@section('content')
    <h1 class="text-center"> {{ __('webnav.categories') }}</h1>
    <div class="py-5 ">
        <div class="container">
            <div class="row">
                @foreach ($categories as $category)
                    <div class="col-md-4">
                        <a href="{{ route('getcategorybyslug', $category->slug) }}">
                            <div class="card " style="width: 18rem;">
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
        </div>
    </div>
@endsection
