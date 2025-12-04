@extends('layouts.master')



@section('categories')
    <!-- فلتر الاقسام  -->
    <div class="product-section mt-150 mb-150">
        <div class="container">
            {{--  بداية عناصر التنقل بين الاقسام وعرض المنتجات حسب القسم  --}}
            <div class="row">
                <div class="col-md-12">

                    <div class="product-filters">
                        <ul>
                            @foreach ($categories as $item)
                                {{-- هنا لفلترة العناصر بحسب معرف المستخدم داخل كلاس الفلتر ويجب ان يكون قلبة نقطة واندر سكور --}}
                                <li data-filter="._{{ $item->id }}"dir="ltr">{{ $item->name }}</li>
                            @endforeach
                            <li class="active" data-filter="*">الكل</li>

                        </ul>
                    </div>
                </div>
            </div>

            {{--  نهاية عناصر التنقل بين الاقسام وعرض المنتجات حسب القسم  --}}



            {{-- حاوية عرض العنصر المتكرره بحسب القسم  --}}

            <div class="row product-lists">
                @foreach ($products as $item)
                    {{-- عرض المنتجات بحسب الفلترة في شريط الفلترة  --}}
                    <div class="col-lg-4 col-md-6 text-center _{{ $item->category_id }}">
                        <div class="single-product-item" dir="">
                            <div class="product-image">
                                <a href="single-product.html"><img src="{{ asset($item->imagepath) }}" alt=""
                                        style="max-height: 250px !important; min-height: 250px !important"></a>
                            </div>
                            <h3>{{ $item->name }}</h3>
                            <p class="product-price"><span>السعر</span> {{ $item->price }}</p>
                            <p class="product-price"><span>الكمية</span> {{ $item->quantity }}</p>
                            <a href="cart.html" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                        </div>
                    </div>
                @endforeach
                {{--  نهاية عرض المنتجات بحسب الفلترة في شريط الفلترة  --}}

            </div>



            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <ul> 
                            <li><a href="#">Prev</a></li>
                            <li><a href="#">1</a></li>
                            <li><a class="active" href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">Next</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- نهاية فلتر الاقسام -->
@endsection
