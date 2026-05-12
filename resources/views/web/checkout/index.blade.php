@extends('web.layouts.measter')
@section('title')
@endsection
@section('content')
    <div class="container">
        <div class="row py-5">
            <div class="col-7">
                <div class="card">
                    <div class="card-title text-center">
                        <div class="card-body">
                            <form action="">
                                <div class="">
                                    <div class="col">
                                        <label for="firstname" class="form-label">first name</label>
                                        <input type="text" class="form-control" name="firstname"
                                            value="{{ $user->fname }}" id="firstname" placeholder="your first name">
                                    </div>
                                    <div class="col">
                                        <label for="lastname" class="form-label">last name</label>
                                        <input type="text" class="form-control" value="{{ $user->lname }}"
                                            name="lastname" id="lastname" placeholder="your last name">
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label for="email" class="form-label">email</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $user->email }}" id="email" placeholder="your email">
                                    </div>
                                    <div class="col">
                                        <label for="phone" class="form-label">phone</label>
                                        <input type="phone" class="form-control" name="phone"
                                            value="{{ $user->phone }}" id="phone" placeholder="your phone">
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label for="address1" class="form-label">address1</label>
                                        <input type="text" class="form-control" value="{{ $user->address1 }}"
                                            name="address1" id="address1" placeholder="address1">
                                    </div>
                                    <div class="col">
                                        <label for="address2" class="form-label">address2</label>
                                        <input type="text" class="form-control" value="{{ $user->address2 }}"
                                            name="address2" id="address2" placeholder="address2">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <label for="city" class="form-label">city</label>
                                        <input type="text" class="form-control" value="{{ $user->city }}"
                                            name="city" id="city" placeholder="city">
                                    </div>
                                    <div class="col">
                                        <label for="country" class="form-label">country</label>
                                        <input type="text" class="form-control" value="{{ $user->country }}"
                                            name="country" id="country" placeholder="country">
                                    </div>
                                    <div class="col">
                                        <label for="pincode" class="form-label">pincode</label>
                                        <input type="text" class="form-control" value="{{ $user->pincode }}"
                                            name="pincode" id="pincode" placeholder="pincode">
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-5">
            <div class="card">
                <div class="card-title text-center">
                    <h3>{{ __('Order Details') }}</h3>
                </div>
                <div class="card-body">

                    <table class="table table-hover">
                        <thead>

                            <tr>
                                <th>#</th>
                                <th>{{ trans('admin_sidebar.Products') }}</th>
                                <th>{{ trans('product_trans.price') }}</th>
                                <th>{{ trans('product_trans.qty') }}</th>
                                <th>{{ trans('product_trans.selling_price') }}</th>
                            </tr>
                        </thead>
                        </tbody>
                        @php $i = 1 @endphp
                        @foreach ($card as $item)
                            <tr>
                                <td>{{ $i++ }}</td>
                                <td>{{ $item->proudect->name }}</td>
                                <td>{{ $item->proudect->price }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ $item->proudect->selling_price }}</td>
                            </tr>
                        @endforeach
                    </table>
                </div>
                <button class="text-center text-primary"> تقديم الطلب </button>
            </div>
        </div>

    </div>
    </div>
@endsection
