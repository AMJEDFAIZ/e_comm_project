@extends('layouts.master')



@section('content')
    <!-- product section -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">جميع</span> المنتجات</h3>
                        <p>استمتع بتصفح جميع المنتجات.</p>
                    </div>
                </div>
            </div>

            <div class="row" dir="rtl">
                @foreach ($products as $item)
                    <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="single-product.html">
                                    <img src="{{ asset($item->imagepath) }}" alt=""
                                        style="max-height: 250px !important; min-height: 250px !important"></a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p class="product-price"><span>السعر:</span> {{ $item->price }}</p>
                            <a href="cart.html" class="cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                اضافة الى السلة
                            </a>
                            <br>
                            <span></span>
                            <br>
                            {{-- لحذف المنتج بحسب المعرف الخاص به --}}
                            <a href="{{ route('remprod', ['productid' => $item->id]) }}" class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                                حذف المنتج
                            </a>

                            <a href="{{ route('editprod', ['productid' => $item->id]) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i>
                                تعديل المنتج
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
        <div style="text-align: center; margin:0px auto; direction: ltr;" class="">
            {{ $products->links() }}
        </div>
    </div>
    <!-- end product section -->
@endsection
<style>
    svg {

        height: 50px !important;
    }
</style>
