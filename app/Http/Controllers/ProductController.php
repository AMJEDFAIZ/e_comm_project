<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Str;
use Illuminate\Support\Facades\Auth;
class ProductController extends Controller
{
    // دالة البحث في الصفحة الرئيسية

   public function SearchView(Request $request)
{
    $keywords = explode(' ', trim($request->searchkey));

    $products = Product::where(function($query) use ($keywords) {
        foreach ($keywords as $key) {
            $query->where('name', 'like', "%{$key}%");
        }
    })->paginate(6);

    return view('product', ['products' => $products]);
}
    // جلب المنتجات وعرضها بحسب معرف الفئة او كل المنتجات اذا لم يكن هناك معرف فئة

    public function getProductsByCategory($category_id = null)
    {

        if ($category_id) {
            $products = Product::where('category_id', $category_id)->paginate(6);
            return view('product', ['products' => $products]);
        } else {
            $products = Product::paginate(perPage: 9); //---    لعرض عدد معين المنتجات مع الترقيم للتنقل ---

            // abort(403, 'Method Not Allowed'); --- لعرض واجهة تحذير او خطاء  ---}
            return view('product', ['products' => $products]);
        }
    }

}
