@extends('admin.measter')
@section('title')
    {{ __('admin_sidebar.edit') }}
@stop
@section('head')
    {{ __('admin_sidebar.edit') }}
@stop
@section('css')

@stop
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="card-body">
        @if (session('error_catch'))
            <div class="bg-danger">{{ session('error_catch') }}</div>
        @endif
        <form action="{{ route('categories.update', $category->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col">
                    <label for="name_ar">{{ __('admin_sidebar.name_ar') }}</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('name_ar') is-invalid @enderror"
                            name="name_ar"value="{{ $category->getTranslation('name', 'ar') }}">
                    </div>
                    @error('name_ar')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="name_en">{{ __('admin_sidebar.name_en') }}</label>
                    <div class="input-group mb-3 col">
                        <input type="text" class="form-control @error('name_en') is-invalid @enderror" name="name_en"
                            value="{{ $category->getTranslation('name', 'en') }}">

                    </div>
                    @error('name_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="slug">{{ __('admin_sidebar.slug') }}</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control  @error('slug') is-invalid @enderror" name="slug"
                            value="{{ $category->slug }}">
                    </div>
                    @error('slug')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="image">{{ __('admin_sidebar.image') }}</label>
                    <div class="input-group mb-3 col">
                        <input type="file" class="form-control  @error('image') is-invalid @enderror" name="image">
                        <img src="{{ Storage::url($category->image) }}" alt=""width=" 100" height="100">
                    </div>
                    @error('image')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="row">
                <div class="col">
                    <label for="description_ar">{{ __('admin_sidebar.description_ar') }}</label>
                    <div class="input-group mb-3">
                        <textarea name="description_ar" rows="3" cols="3"
                            class="form-control @error('description_ar') is-invalid @enderror">{{ $category->getTranslation('description', 'ar') }}</textarea>
                    </div>
                    @error('description_ar')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="description_en">{{ __('admin_sidebar.description_en') }}</label>
                    <div class="input-group mb-3">
                        <textarea name="description_en" rows="3" cols="3"
                            class="form-control @error('description_en') is-invalid @enderror">{{ $category->getTranslation('description', 'en') }}</textarea>
                    </div>
                    @error('description_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label for="is_showing">{{ __('admin_sidebar.is_showing') }}</label>
                    <div class="input-group mb-3">
                        <input type="hidden" name="is_showing" value="0">
                        <input type="checkbox" class="" id="is_showing" name="is_showing" value="1"
                            {{ old('is_showing', $category->is_showing) ? 'checked' : '' }}>
                    </div>
                </div>
                <div class="col">
                    <label for="is_popular">{{ __('admin_sidebar.is_popular') }}</label>
                    <div class="input-group mb-3 col">
                        <input type="hidden" name="is_popular" value="0">
                        <input type="checkbox" class="" id="is_popular" name="is_popular" value="1"
                            {{ old('is_popular', $category->is_popular) ? 'checked' : '' }}>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <label for="meta_title_ar">{{ __('admin_sidebar.meta_title_ar') }}</label>
                    <div class="input-group mb-3">
                        <input type="text" name="meta_title_ar"
                            class="form-control @error('meta_title_ar') is-invalid @enderror"
                            value="{{ $category->getTranslation('meta_title', 'ar') }}">
                    </div>
                    @error('meta_title_ar')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="meta_title_en">{{ __('admin_sidebar.meta_title_en') }}</label>
                    <div class="input-group mb-3">
                        <input type="text" name="meta_title_en"
                            class="form-control @error('meta_title_en') is-invalid @enderror"
                            value="{{ $category->getTranslation('meta_title', 'en') }}">
                    </div>
                    @error('meta_title_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <label for="meta_description_ar">{{ __('admin_sidebar.meta_description_ar') }}</label>
                    <div class="input-group mb-3">
                        <textarea name="meta_description_ar" rows="3" cols="3"
                            class="form-control @error('meta_description_ar') is-invalid @enderror">{{ $category->getTranslation('meta_description', 'ar') }}</textarea>
                    </div>
                    @error('meta_description_ar')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col">
                    <label for="meta_description_en">{{ __('admin_sidebar.meta_description_en') }}</label>
                    <div class="input-group mb-3">
                        <textarea name="meta_description_en" rows="3" cols="3"
                            class="form-control @error('meta_description_en') is-invalid @enderror">{{ $category->getTranslation('meta_description', 'en') }}</textarea>
                    </div>
                    @error('meta_description_en')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <label for="meta_keywords">{{ __('admin_sidebar.meta_keyword') }}</label><span
                        class="text-danger"></span>
                    <div class="input-group mb-3">
                        <textarea name="meta_keywords" rows="3" cols="3"
                            class="form-control @error('meta_keywords') is-invalid @enderror">{{ $category->meta_keywords }}</textarea>
                    </div>
                    @error('meta_keywords')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-outline-primary">{{ __('admin_sidebar.save') }}</button>
        </form>
    </div>


@endsection
@section('js')
@stop
