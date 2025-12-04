<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\HomeController;





/* لعرض صفحة اضافة وتعديل منتج ونستخدم get  */
Route::get('/dashboard', [AdminDashboardController::class, 'admin'])->middleware('auth'); //--- لعرض صفحة لوحة التحكم ونستخدم get
Route::get('/add-product', [AdminProductController::class, 'addProduct'])->name('addprd')->middleware('auth'); //--- لعرض صفحة اضافة منتج ونستخدم get
Route::get('/edit-product/{productid?}', [AdminProductController::class, 'EditProduct'])->name('editprod')->middleware('auth'); //-- لعرض صفحة تعديل منتج ونستخدم get ونستخدم معرف المنتج
Route::post('/storeproduct', [AdminProductController::class, 'Storeproduct']); //--- لاضافة منتج جديد او تعديل منتج موجود ونستخدم post
Route::get('/products-table', [AdminProductController::class, 'ProductsTable'])->name('products-show')->middleware('auth'); //--- لعرض صفحة إدارة المنتجات
Route::get('/removeproduct/{productid?}', [AdminProductController::class, 'RemoveProduct'])->name('remprod'); //--- لحذف منتج معين عن طريق معرف المنتج

