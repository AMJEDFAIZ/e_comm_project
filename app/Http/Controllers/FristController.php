<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FristController extends Controller
{
    public function Mainpage()
    {
        if (auth()->check()) { //--- اذا كان المستخدم مسجل دخول
            $result = Category::all();//--- جلب كل الفئات
        } else {//--- اذا كان المستخدم زائر
            $result = Category::paginate(4);//--- جلب اول فئتين فقط
        }
        return view('welcome', ['categories' => $result]);
    }


    public function getAllCategories()
    {
        $categories = Category::all();
        $products = Product::all();

        return view('category', ['categories' => $categories, 'products' => $products]);
    }

    // --- لعرض كل المنتجات ---
    public function getAllProducts()
    {
        $result = Product::all();

        return view('product', ['products' => $result]);
    }
}
