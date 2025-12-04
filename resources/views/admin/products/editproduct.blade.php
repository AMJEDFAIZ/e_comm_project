@extends('layouts.authlayout')
@section('content')
    <!-- contact form -->
    <div class="product-section mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3 dir="rtl"><span class="orange-text">تعديل</span> المنتجات</h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center" dir="rtl">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div class="form-title text-center">
                        <h2>قم بتعديل بيانات المنتج.</h2>

                    </div>
                    <div id="form_status"></div>
                    <div class="contact-form mb-100">



                        {{--  عمل اكشن وتحديد مسار ويتم تعريفه في الراوتس لنقل البيانات وحفظها عند الضغط على حفظ  --}}
                        <form method="POST"action="/storeproduct" id="fruitkha-contact" enctype="multipart/form-data">
                            @csrf

                            <p>
                                <input type="hidden" style="width: 100%" name="id"id="id" style="text-align: right;"
                                    value="{{ $product->id }}"> {{-- جلب الايدي لفورم التعديل زجعل الحقل مخفي  --}}

                                <input type="text" style="width: 100%" placeholder="اسم المنتج" name="name"id="name"
                                    style="text-align: right;" value="{{ $product->name }}"> {{-- وهنا نضيف قيمة واسم الحقل لارجاع البيانات داخل الحقل واعد حذفها في حال ظهور خطاء  --}}
                                <span class="text-danger">
                                    {{-- لعرض رسالة الخطاء  وعمل اسم الحقل المطلوب لاظهار الخطاء فيه ونوعه --}}
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p style="text-align: right; display: flex;">
                                <input type="number" style="width: 50%" placeholder="السعر" name="price" id="price"
                                    style="text-align: right;" value="{{ $product->price }}">
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <input type="number" class="mr-3" style="width: 50%" placeholder="الكمية"
                                    name="quantity"id="quantity" style="text-align: right;"
                                    value="{{ $product->quantity }}">
                                <span class="text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <input type="file" class="form-control mt-2" style="width: 100%; text-align: right;" name="photo" id="photo">
                                 <span class="text-danger">
                                    @error('photo')
                                        {{ $message }}
                                    @enderror
                                </span>
                                @if ($product->imagepath)
                                    <div class="mt-2">
                                        <label>الصورة الحالية:</label><br>
                                        <img src="{{ asset($product->imagepath) }}" width="150px" height="150px" alt="صورة المنتج">
                                        <input type="text" class="form-control mt-2" value="{{ $product->imagepath }}" readonly>
                                    </div>
                                @endif

                            </p>
                            <p>
                                <textarea name="description" id="description" cols="30" rows="10"
                                    placeholder="وصف المنتج"style="text-align: right;">{{ $product->description }}</textarea>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>{{-- لجعل هذا العنصر يظهر اسماء الاقسام وبنفس الوقت يرسل القيمة نقوم بتسميتة باسم الحقل في الجدول  --}}
                                <select class="form-control" name="category_id">
                                    @foreach ($allcategories as $item)
                                        @if ($item->id == $product->category_id)
                                            <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                            {{-- تحديد الاسم الظاهر مع قيمته التي سترسل الى قاعدة البيانات  --}}
                                        @else
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endif
                                        {{-- تحديد الاسم الظاهر مع قيمته التي سترسل الى قاعدة البيانات  --}}
                                    @endforeach
                                </select>
                            </p>
                            <p><input type="submit" value="حفظ المنتج" style="width: 100%"></p>
                        </form>
                        {{--  نهاية الفورم  --}}



                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
