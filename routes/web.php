<?php

use App\Http\Controllers\Admin\bookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\classificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\typeController;
use App\Http\Controllers\Auth\authController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\userBookController;
use Illuminate\Support\Facades\Route;

Route::get('/adminLogin', [authController::class, 'adminLogin'])->name('admin.login');
Route::post('/adminCheckLogin', [authController::class, 'adminCheckLogin'])->name('admin.CheckLogin');

Route::get('/',[homeController::class, 'index'])->name('home.index');
Route::get('about',[homeController::class, 'about'])->name('home.about');
Route::get('contact',[homeController::class, 'contact'])->name('home.contact');


Route::get('/userLogin', [authController::class, 'userLogin'])->name('user.login');
Route::post('/userCheckLogin', [authController::class, 'userCheckLogin'])->name('user.CheckLogin');
Route::get('/userRegister', [authController::class, 'userRegister'])->name('user.register');
Route::post('/userCheckRegister', [authController::class, 'userCheckRegister'])->name('user.CheckRegister');


Route ::middleware('auth:admin')->group(function(){
Route::resource('classification',classificationController::class)->names([
    'index'=>'classification.index',
    'create'=>'classification.create',
    'show'=>'classification.show',
    'edit'=>'classification.edit',
    'store'=>'classification.store',
    'update'=>'classification.update',
    'destroy'=>'classification.destroy',

]);



Route::resource('category', CategoryController::class)->names([
    'index'=>'category.index',
    'create'=>'category.create',
    'show'=>'category.show',
    'edit'=>'category.edit',
    'store'=>'category.store',
    'update'=>'category.update',
    'destroy'=>'category.destroy',

]);


Route::resource('type', typeController::class , [
    'index'=>'type.index',
    'create'=>'type.create',
    'show'=>'type.show',
    'edit'=>'type.edit',
    'store'=>'type.store',
    'update'=>'type.update',
    'destroy'=>'type.destroy',
]);


Route::resource('book', bookController::class,[
    'index'=>'book.index',
    'create'=>'book.create',
    'show'=>'book.show',
    'edit'=>'book.edit',
    'store'=>'book.store',
    'update'=>'book.update',
    'destroy'=>'book.destroy',
]);


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

Route::post('/adminLogout', [authController::class, 'adminLogout'])->name('admin.logout');
});

Route ::middleware('auth:web')->group(function(){
Route::get('user/books',[userBookController::class, 'index'])->name('user.book.index');
Route::get('user/search',[userBookController::class, 'search'])->name('user.book.search');
Route::post('/Logout', [authController::class, 'adminLogout'])->name('user.logout');
 Route::resource('cart', CartController::class)->names(
            ['index'=>'user.cart.index',
            'show'=>'user.cart.show',
            'create'=>'user.cart.create',
            'update'=>'user.cart.update',
            'edit'=>'user.cart.edit',
            'store'=>'user.cart.store',
            'destroy'=>'user.cart.destroy',
        ]);
        Route::post('cart/{book}/remove', [CartController::class, 'remove'])
            ->name('user.cart.remove');

        Route::resource('orders', OrderController::class)
            ->only(['index', 'show', 'store'])
            ->names([
                'index' => 'orders.index',
                'show'  => 'orders.show',
                'store' => 'orders.store',
            ]);

        Route::get('checkout', [OrderController::class, 'checkout'])
            ->name('orders.checkout');

});

