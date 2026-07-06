<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderPesananController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\RajaOngkirControllerV2;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // return view('welcome');
    // return redirect()->route('backend.login');
    return redirect()->route('beranda');
});
Route::get('backend/beranda', [BerandaController::class, 'berandaBackend'])->name('backend.beranda')->middleware('auth');

Route::get('backend/login', [LoginController::class, 'loginBackend'])->name('backend.login');
Route::post('backend/login', [LoginController::class, 'authenticateBackend'])->name('backend.login');
Route::post('backend/logout', [LoginController::class, 'logoutBackend'])->name('backend.logout');

// Route untuk User
// Route::resource('backend/user', UserController::class)->middleware('auth');
Route::resource('backend/user', UserController::class, ['as' => 'backend'])->middleware('auth');
// Route untuk laporan user
Route::get('backend/laporan/formuser', [UserController::class, 'formUser'])->name('backend.laporan.formuser')->middleware('auth');
Route::post('backend/laporan/cetakuser', [UserController::class, 'cetakUser'])->name('backend.laporan.cetakuser')->middleware('auth');

// Route untuk customer
Route::resource('backend/customer', CustomerController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk Kategori
Route::resource('backend/kategori', KategoriController::class, ['as' => 'backend'])->middleware('auth');

// Route untuk Produk
Route::resource('backend/produk', ProdukController::class, ['as' => 'backend'])->middleware('auth');
// Route untuk menambahkan foto
Route::post('foto-produk/store', [ProdukController::class, 'storeFoto'])->name('backend.foto_produk.store')->middleware('auth');
// Route untuk menghapus foto
Route::delete('foto-produk/{id}', [ProdukController::class, 'destroyFoto'])->name('backend.foto_produk.destroy')->middleware('auth');

// Route untuk laporan produk
Route::get('backend/laporan/formproduk', [ProdukController::class, 'formProduk'])->name('backend.laporan.formproduk')->middleware('auth');
Route::post('backend/laporan/cetakproduk', [ProdukController::class, 'cetakProduk'])->name('backend.laporan.cetakproduk')->middleware('auth');

// Frontend
Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])->name('produk.detail');
Route::get('/produk/kategori/{id}', [ProdukController::class, 'produkKategori'])->name('produk.kategori');
Route::get('/produk/all', [ProdukController::class, 'produkAll'])->name('produk.all');



// Group route untuk customer
Route::middleware('is.customer')->group(function () {
    // Route untuk menampilkan halaman akun customer
    Route::get('/customer/akun/{id}', [CustomerController::class, 'akun'])
        ->name('customer.akun');

    // Route untuk mengupdate data akun customer
    Route::put('/customer/updateakun/{id}', [CustomerController::class, 'updateAkun'])
        ->name('customer.updateakun');

    // Route untuk menambahkan produk ke keranjang
    Route::post('add-to-cart/{id}', [OrderController::class, 'addToCart'])->name('order.addToCart');
    Route::get('cart', [OrderController::class, 'viewCart'])->name('order.cart');
});


//API Google
Route::get('/auth/redirect', [CustomerController::class, 'redirect'])->name('auth.redirect');
Route::get('/auth/google/callback', [CustomerController::class, 'callback'])->name('auth.callback');
// Logout
Route::post('/logout', [CustomerController::class, 'logout'])->name('logout');

// cek_raja_ongkir_v2
Route::get('/cek-ongkir', function () {
    return view('cek-ongkir');
});
Route::get('/ongkir/get-destination', [RajaOngkirControllerV2::class, 'getDestination']);
Route::post('/ongkir/calculate', [RajaOngkirControllerV2::class, 'calculateOngkir']);




// Group route untuk customer
Route::middleware('is.customer')->group(function () {

    // Route untuk menampilkan halaman akun customer
    Route::get('/customer/akun/{id}', [CustomerController::class, 'akun'])
        ->name('customer.akun');

    // Route untuk mengupdate data akun customer
    Route::put('/customer/updateakun/{id}', [CustomerController::class, 'updateAkun'])
        ->name('customer.updateakun');

    // Route keranjang belanja
    Route::post('add-to-cart/{id}', [OrderController::class, 'addToCart'])
        ->name('order.addToCart');

    Route::get('cart', [OrderController::class, 'viewCart'])
        ->name('order.cart');

    Route::post('cart/update/{id}', [OrderController::class, 'updateCart'])
        ->name('order.updateCart');

    Route::post('remove/{id}', [OrderController::class, 'removeFromCart'])
        ->name('order.remove');

    // Ongkir
    Route::post('select-shipping', [OrderController::class, 'selectShipping'])
        ->name('order.selectShipping');

    Route::get('provinces', [OrderController::class, 'getProvinces']);

    Route::get('cities', [OrderController::class, 'getCities']);

    Route::post('cost', [OrderController::class, 'getCost']);

    Route::post('updateongkir', [OrderController::class, 'updateongkir'])
        ->name('order.updateongkir');
       Route::get('select-payment', [OrderController::class, 'selectPayment'])
    ->name('order.selectpayment');
    Route::get('history-pesanan', [OrderController::class, 'history'])
    ->name('order.history');

Route::prefix('backend')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/pesanan/proses',
            [OrderPesananController::class,'statusProses'])
            ->name('backend.pesanan.proses');

        Route::get('/pesanan/selesai',
            [OrderPesananController::class,'statusSelesai'])
            ->name('pesanan.selesai');

        Route::get('/pesanan/detail/{id}',
            [OrderPesananController::class,'statusDetail'])
            ->name('pesanan.detail');

        Route::put('/pesanan/update/{id}',
            [OrderPesananController::class,'statusUpdate'])
            ->name('pesanan.update');

        Route::get('/pesanan/invoice/{id}',
            [OrderPesananController::class,'invoiceBackend'])
            ->name('pesanan.invoice');
});
Route::get('/lokasi', function () {
    return view('v_beranda.lokasi');
})->name('lokasi');

Route::get('/hubungi-kami', function () {
    return view('v_beranda.hubungi');
})->name('hubungi');
});

Route::post('/order/bayar', [OrderController::class, 'bayar'])
    ->name('order.bayar');

Route::get('/order/{id}', [OrderController::class, 'detail'])
    ->name('order.detail');

Route::get('/order/{id}/invoice', [OrderController::class, 'invoice'])
    ->name('order.invoice');



Route::get('/backend/pesanan/proses', [OrderController::class,'proses'])
    ->name('backend.pesanan.proses');

Route::get('/backend/pesanan/selesai', [OrderController::class,'selesai'])
    ->name('backend.pesanan.selesai');
    
Route::get('/customer/akun',
    [CustomerController::class,'akun'])
    ->name('customer.akun');



Route::get('/customer/edit', [CustomerController::class, 'edit'])
    ->name('customer.edit');

Route::put('/customer/update/{id}', [CustomerController::class, 'updateakun'])
    ->name('customer.updateakun');
