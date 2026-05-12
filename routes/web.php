<?php

use App\Http\Controllers\AddtoCardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProduectController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\websiteController;
use App\Http\Controllers\CheckOutController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// routes/web.php



/** OTHER PAGES THAT SHOULD NOT BE LOCALIZED **/
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ],
     function(){
        Route::group([
            'middleware' => ['is_admin', 'auth'],
            'prefix' => 'admin'
        ],function(){
                Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
                Route::resource('proudects', ProduectController::class);
                      Route::resource('categories', CategoryController::class);
            });

    //     Route::get('/', function (){
    //     return view('welcome');
    // });
    Route::get('/', [websiteController::class, 'index'])->name('index');
Route::get('/categories', [websiteController::class, 'getcategories'])->name('getcategories');
Route::get('/category/{slug}',[websiteController::class,'getcategorybyslug'])->name('getcategorybyslug');
Route::get('/category/{category_slug}/{product_slug}',[websiteController::class,'getproductbyslug'])->name('getproductbyslug');
Route::post('/product/add-to-cart', [AddtoCardController::class, 'addToCart'])->name('product.addToCart');
Route::group([
    'middleware'=>'auth'
],function(){
    Route::get('/card', [AddtoCardController::class, 'getCard'])->name('card');
    Route::delete('/cart/{id}', [AddtoCardController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [CheckOutController::class, 'index'])->name('checkout');


});
     });
