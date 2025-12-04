@extends('layouts.authlayout')


@section('content')
    <!-- contact form -->
    @if (auth()->check())

    @else

    @endif

 <div class="product-section mt-50 mb-20 content-section " id="products-section" name="addproduct">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3 dir="rtl"class="text-3xl font-bold text-gray-800 dark:text-white mb-2"><span class="orange-text">اضف</span> المنتجات</h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center" dir="rtl">
                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div class="form-title text-center">
                        <h2>قم بادخال بيانات المنتج.</h2>

                    </div>
                    <div id="form_status"></div>
                    <div class="contact-form mb-100">



                        {{--  عمل اكشن وتحديد مسار ويتم تعريفه في الراوتس لنقل البيانات وحفظها عند الضغط على حفظ  --}}
                        <form method="POST" action="/storeproduct" id="fruitkha-contact" enctype="multipart/form-data">
                            @csrf

                            <p>
                                <input type="text" style="width: 100%" placeholder="اسم المنتج" name="name"id="name"
                                    style="text-align: right;" value="{{ old('name') }}"> {{-- وهنا نضيف قيمة واسم الحقل لارجاع البيانات داخل الحقل واعد حذفها في حال ظهور خطاء  --}}
                                <span class="text-danger">
                                    {{-- لعرض رسالة الخطاء  وعمل اسم الحقل المطلوب لاظهار الخطاء فيه ونوعه --}}
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p style="text-align: right; display: flex;">
                                <input type="number" style="width: 50%" placeholder="السعر" name="price" id="price"
                                    style="text-align: right;" value="{{ old('price') }}">
                                <span class="text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <input type="number" class="mr-3" style="width: 50%" placeholder="الكمية"
                                    name="quantity"id="quantity" style="text-align: right;" value="{{ old('quantity') }}">
                                <span class="text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <input type="file"class="form-control" style="width: 100%; text-align: right;" placeholder="صورة المنتج"
                                    name="photo" id="photo" value="{{ old('imagepath') }}">

                                <span class="text-danger">
                                    @error('photo')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <textarea name="description" id="description" cols="30" rows="10"
                                    placeholder="وصف المنتج"style="text-align: right;">{{ old('description') }}</textarea>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>{{-- لجعل هذا العنصر يظهر اسماء الاقسام وبنفس الوقت يرسل القيمة نقوم بتسميتة باسم الحقل في الجدول  --}}
                                <select class="form-control" name="category_id">
                                    @foreach ($allcategories as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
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

{{--  لمعاينة الصورة
     <input type="file" style="width: 100%; text-align: right;" placeholder="صورة المنتج" name="imagepath" id="imagepath" accept="image/*" onchange="previewImage(event)">
                                    <br>
                                    <img id="imagePreview" src="#" alt="معاينة الصورة" style="display: none; max-width: 200px; margin-top: 10px;"/>

                                    <script>
                                        function previewImage(event) {
                                            const input = event.target;
                                            const preview = document.getElementById('imagePreview');
                                            if (input.files && input.files[0]) {
                                                const reader = new FileReader();
                                                reader.onload = function(e) {
                                                    preview.src = e.target.result;
                                                    preview.style.display = 'block';
                                                }
                                                reader.readAsDataURL(input.files[0]);
                                            } else {
                                                preview.src = '#';
                                                preview.style.display = 'none';
                                            }
                                        }
                                    </script> --}}
