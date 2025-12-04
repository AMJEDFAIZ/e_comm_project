<?php

use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FristController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\HomeController;
use Illuminate\Http\Request;
use App\Models\Product;

Auth::routes();

Route::get('/', [HomeController::class, 'index'])->name('home');

/*  فتح الصفحة الرئيسية واستدعاء البيانات عن طريق الكنترولر  عبر دالة وتعريف كل كلاس */
Route::get('/', [FristController::class, 'Mainpage']);

/* فتح الصفحة الرئيسية وجلب المنتجات والفئات فيها من DB  */
Route::get('/allcategory', [FristController::class, 'getAllCategories'])->name('allcat');

/* جلب كل المنتجات */
/* Route::get('/product', [FristController::class, 'getAllProducts']);*/
/*جلب المنتجات  وعرضها في صفحة المنتجات  +++++ و جلبها ايضا بحسب معرف الفئة  */
Route::get('/products/{category_id?}', [ProductController::class, 'getProductsByCategory'])->name('prods');

Route::get('/review', [ReviewController::class, 'getAllReviews']);
Route::post('/storeReview', [ReviewController::class, 'StoreReview']);

Route::post('/search', [ProductController::class, 'SearchView']);

Route::get('/Cart', [CartController::class, 'Cart'])->name('cart')->middleware('auth');


require base_path('routes/admin.php');
