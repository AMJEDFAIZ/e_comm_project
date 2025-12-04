<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Str;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{

    /*  لعرض صفحة المنتجات  في جدول */
public function ProductsTable(){


    $products = Product::all();
    return view('admin.products.productstable', ['products' => $products]);
}

    /* ***************************************************************************************************** */
    /*   لاضافة منتج جديد وجلب الاقسام وربط المنتج بالقسم  */
    public function addProduct()
    {
        $allcategories = Category::all();
        return view('admin.products.addproduct', ['allcategories' => $allcategories]);
    }
    /*  لعرض صفحة تعديل المنتج وجلب بيانات المنتج من DB  */
    public function EditProduct($productid = null)
    {
        if ($productid != null) {
            $currenproduct = Product::find($productid); /*  findOrFail  معناها اذا مالقيت الايدي افشل اظهر  */
            if ($currenproduct == null) {
                abort(403, 'هذا المنتج غير موجود');
            }
            $allcategories = Category::all(); // لجلب كل الفئات

            return view('Admin.products.editproduct', ['product' => $currenproduct, 'allcategories' => $allcategories]);
        } else {
            return redirect('/addproduct');
        }
    }
    /*  لاضافة منتج جديد  */
    public function Storeproduct(Request $request)
    {
        $request->validate([
            //لعمل فحص على المدخلات
            'name' => 'required|max:100', //اسم المنتج
            'price' => 'required', //سعر المنتج
            'quantity' => 'required', //كمية المنتج
            'description' => 'required', //وصف المنتج
            'photo' => 'image|mimes:jpg,jpeg,png,gif|max:2048', //لتحديد نوع الصورة وحجمها
        ]);

        // لتعديل المنتج
        if ($request->id) {
            //اذا كان هناك معرف للمنتج في الطلب
            $currentproduct = Product::find($request->id); //جلب المنتج من قاعدة البيانات بمعرفه
            $currentproduct->name = $request->name;
            $currentproduct->price = $request->price;
            $currentproduct->description = $request->description;
            $currentproduct->quantity = $request->quantity;
            $currentproduct->category_id = $request->category_id;
            if ($request->has('photo')) {
                //اذا كان هناك صورة جديدة اريد رفعها
                $path = $request->photo->move('uploads', Str::uuid()->toString() . '-' . $request->photo->getClientOriginalName());
                $currentproduct->imagepath = $path;
            }

            $currentproduct->save();
            return redirect('/products'); //--- بعد التعديل ارجع الى صفحة المنتجات
        }

        // لاضافة منتج جديد
        else {
            $newProduct = new Product(); //انشاء منتج جديد
            $newProduct->name = $request->name;
            $newProduct->price = $request->price;
            $newProduct->description = $request->description;
            $newProduct->quantity = $request->quantity;
            $path = ''; // مسار الصورة جعلي فارغ في البداية
            if ($request->has('photo')) {
                //اذا كان هناك صورة جديدة اريد رفعها
                $path = $request->photo->move('uploads', Str::uuid()->toString() . '-' . $request->photo->getClientOriginalName());
            }
            $newProduct->imagepath = $path;
            $newProduct->category_id = $request->category_id;
            $newProduct->save();

            return redirect('/'); //--- بعد الاضافة ارجع الى الصفحة الرئيسية
        }
    }

    /* لحذف المنتج */
    public function RemoveProduct($productid = null)
    {
        // لجلب معرف المنتج
        //--- لجلب معرف المنتج
        if ($productid != null) {
            //اذا كان هناك معرف للمنتج
            $currenproduct = Product::find($productid); //جلب المنتج من قاعدة البيانات بمعرفه
            $currenproduct->delete(); //حذف المنتج
            return redirect('/products'); //--- بعد الحذف ارجع الى صفحة المنتجات
        } else {
            abort(403, 'يرجى ادخال المسار'); //--- اذا لم يكن هناك معرف للمنتج اظهر خطاء
        }
    }
}
