<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" crossorigin="anonymous"
    referrerpolicy="no-referrer"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
{{-- استخدام مكتبة جي كويري لعمل جدول الcrud  --}}
@extends('layouts.authlayout')

@section('content')
    <div class="product-section mt-50 mb-20">
        <div class="container">
            <div class="row">
                <div class="col-lg-12  text-center">
                    <div class="section-title">
                        <h3 dir="rtl"><span class="orange-text">جميع</span> المنتجات</h3>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center mb-100" >
                <div class="col-lg-12 mb-5 mb-lg-0 d-flex justify-content-end">


                    <a href="{{ route('addprd') }}" class="btn btn-primary ">
                        اضافة المنتج
                        <i class="fas fa-plus"></i>

                    </a>

                </div>
                <div class="container mt-5 mb-5  ">
                    <table id="myTable" class="display" dir="rtl" >
                        <thead>
                            <tr>
                                <th>معرف المنتج</th>
                                <th>اسم المنتج</th>
                                <th> صورة المنتج</th>
                                <th>وصف المنتج</th>
                                <th> السعر</th>
                                <th> الكمية</th>
                                <th> اعدادات</th>


                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        <img src="{{ $item->imagepath }}" alt="" width="100" height="100">
                                    </td>
                                    <td>{{ $item->description }}</td>
                                    <td>{{ $item->price }}</td>
                                    <td>{{ $item->quantity }}</td>

                                    <td class="text-center">
                                        {{-- لحذف المنتج بحسب المعرف الخاص به --}}
                                        <a href="{{ route('remprod', ['productid' => $item->id]) }}" class="btn btn-danger">
                                            <i class="fas fa-trash">
                                                حذف المنتج
                                            </i>
                                        </a>
                                        <br><br>
                                        <a href="{{ route('editprod', ['productid' => $item->id]) }}"
                                            class="btn btn-primary">
                                            <i class="fas fa-edit">
                                                تعديل المنتج
                                            </i>
                                        </a>
                                    </td>


                                </tr>
                            @endforeach


                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    </div>
    </div>
@endsection
<style>
    .dt-layout-row {
        direction: ltr
    }
</style>
<script>
    $(document).ready(function() {
        let table = new DataTable('#myTable');
    });
</script>
