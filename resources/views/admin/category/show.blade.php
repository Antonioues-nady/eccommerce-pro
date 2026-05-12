@extends('admin.measter')
@section('title')
    {{ __('admin_sidebar.show') }}
@stop
@section('head')
    {{ __('admin_sidebar.show') }}
@stop
@section('css')

@stop
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="card-body">
        @if (session('error_catch'))
            <div class="bg-danger">{{ session('error_catch') }}</div>
        @endif

        <div class="row">
            <div class="col">
                <label for="name_ar">{{ __('admin_sidebar.name_ar') }}</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control "
                        name="name_ar"value="{{ $category->getTranslation('name', 'ar') }}" readonly>
                </div>

            </div>
            <div class="col">
                <label for="name_en">{{ __('admin_sidebar.name_en') }}</label>
                <div class="input-group mb-3 col">
                    <input type="text" class="form-control " name="name_en"
                        value="{{ $category->getTranslation('name', 'en') }}" readonly>

                </div>

            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="slug">{{ __('admin_sidebar.slug') }}</label>
                <div class="input-group mb-3">
                    <input type="text" class="form-control " name="slug" value="{{ $category->slug }}"readonly>
                </div>

            </div>
            <div class="col">
                <label for="image">{{ __('admin_sidebar.image') }}</label>
                <div class="input-group mb-3 col">
                    <img src="{{ Storage::url($category->image) }}" alt=""width=" 100" height="100">
                </div>

            </div>

        </div>

        <div class="row">
            <div class="col">
                <label for="description_ar">{{ __('admin_sidebar.description_ar') }}</label>
                <div class="input-group mb-3">
                    <textarea name="description_ar" rows="3" cols="3" class="form-control" readonly>{{ $category->getTranslation('description', 'ar') }}</textarea>
                </div>

            </div>
            <div class="col">
                <label for="description_en">{{ __('admin_sidebar.description_en') }}</label>
                <div class="input-group mb-3">
                    <textarea name="description_en" rows="3" cols="3" class="form-control " readonly>{{ $category->getTranslation('description', 'en') }}</textarea>
                </div>

            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="is_showing">{{ __('admin_sidebar.is_showing') }}</label>
                <div class="input-group mb-3">
                    @if ($category->is_showing == 1)
                        <td class="text-success">showing</td>
                    @else
                        <td class="text-danger">hidden</td>
                    @endif
                </div>
            </div>
            <div class="col">
                <label for="is_popular">{{ __('admin_sidebar.is_popular') }}</label>
                <div class="input-group mb-3 col">
                    @if ($category->is_popular == 1)
                        <td class="text-success">popular</td>
                    @else
                        <td class="text-danger">not popular</td>
                    @endif
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="meta_title_ar">{{ __('admin_sidebar.meta_title_ar') }}</label>
                <div class="input-group mb-3">
                    <input type="text" name="meta_title_ar" class="form-control "readonly
                        value="{{ $category->getTranslation('meta_title', 'ar') }}">
                </div>
            </div>
            <div class="col">
                <label for="meta_title_en">{{ __('admin_sidebar.meta_title_en') }}</label>
                <div class="input-group mb-3">
                    <input type="text" name="meta_title_en" class="form-control "readonly
                        value="{{ $category->getTranslation('meta_title', 'en') }}">
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="meta_description_ar">{{ __('admin_sidebar.meta_description_ar') }}</label>
                <div class="input-group mb-3">
                    <textarea name="meta_description_ar" rows="3" cols="3" class="form-control "readonly>{{ $category->getTranslation('meta_description', 'ar') }}</textarea>
                </div>

            </div>
            <div class="col">
                <label for="meta_description_en">{{ __('admin_sidebar.meta_description_en') }}</label>
                <div class="input-group mb-3">
                    <textarea name="meta_description_en" rows="3" cols="3" class="form-control"readonly>{{ $category->getTranslation('meta_description', 'en') }}</textarea>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col">
                <label for="meta_keywords">{{ __('admin_sidebar.meta_keyword') }}</label><span class="text-danger"></span>
                <div class="input-group mb-3">
                    <textarea name="meta_keywords" rows="3" cols="3" class="form-control"readonly>{{ $category->meta_keywords }}</textarea>
                </div>

            </div>
        </div>

    </div>


@endsection
@section('js')
@stop
