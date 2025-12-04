{{-- للعرض واجراء تعديل او حذف وغيرها  --}}
{{--  في واجهات العرض --}}


@foreach ($collection as $item)
    <a href="{{ route('prods') }}">المنتجات</a>


    <a href="{{ route('nameroute', ['category_id' => $item->id]) }}">




        <img src="{{ url($item->imagepath) }}">

        <img src="{{ asset($item->imagepath) }}"></a>
    <link rel="stylesheet" href="{{ asset('assets/css/all.min.css') }}">

    <h3>{{ $item->name }}</h3>



    <a href="{{ route('remprod', ['productid' => $item->id]) }}">
        {{--  لجلب بيانات بحسب معرف المنتج المعرف في المتغير داخل الدالة في المتحكم لعمل شي معين حذف او جلب المنتج الى صفحة التعديل --}}
@endforeach



{{-- خاصة بالتصميم --}}


@extends('layouts.master')


@yield('content')


@section('content')
@endsection


@foreach ($collection as $item)
@endforeach






{{--  لاظهار الترقيم في الاسفل بحسب دالة ال paginate  في الدالة   --}}
{{ $products->links() }}








{{--  لاضافة منتج جديد  --}}


<form method="POST" action="/storeproduct" id="fruitkha-contact" enctype="multipart/form-data">

    @csrf

    {{-- وهنا نضيف قيمة واسم الحقل لارجاع البيانات داخل الحقل واعد حذفها في حال ظهور خطاء  --}}

    <input type="text" placeholder="اسم المنتج" name="name" id="name" value="{{ old('name') }}">

    <span class="text-danger">
        {{-- لعرض رسالة الخطاء  وعمل اسم الحقل المطلوب لاظهار الخطاء فيه ونوعه --}}
        @error('name')
            {{ $message }}
        @enderror
    </span>
    {{-- لجعل هذا العنصر يظهر اسماء الاقسام وبنفس الوقت يرسل القيمة نقوم بتسميتة باسم الحقل في الجدول  --}}

    <select class="form-control" name="category_id">

        @foreach ($allcategories as $item)
            <option value="{{ $item->id }}">{{ $item->name }}</option>

            {{-- تحديد الاسم الظاهر مع قيمته التي سترسل الى قاعدة البيانات  --}}
        @endforeach
    </select>

    <input type="submit" value="حفظ المنتج">
</form>

{{--  بداية عناصر التنقل بين الاقسام وعرض المنتجات حسب القسم  --}}


<div class="product-filters">
    <ul>
        @foreach ($categories as $item)

            {{-- هنا لفلترة العناصر بحسب معرف المستخدم داخل كلاس الفلتر ويجب ان يكون قلبة نقطة واندر سكور --}}

            <li data-filter="._{{ $item->id }}"dir="ltr">{{ $item->name }}</li>

        @endforeach

        <li class="active" data-filter="*">الكل</li>

    </ul>
</div>

{{--  نهاية عناصر التنقل بين الاقسام وعرض المنتجات حسب القسم  --}}

 <div class="row product-lists">
                @foreach ($products as $item)
                    {{-- عرض المنتجات بحسب الفلترة في شريط الفلترة  --}}
                    <div class=" _{{ $item->category_id }}"></div>

                     <h3>{{ $item->name }}</h3>
                    <p class="product-price"><span>السعر</span> {{ $item->price }}</p>

                @endforeach
                {{--  نهاية عرض المنتجات بحسب الفلترة في شريط الفلترة  --}}
            </div>
