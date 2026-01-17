<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\ExportCutiController;
use Illuminate\Support\Facades\Auth;

  
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function(){
    return redirect('login');
});

Auth::routes();


Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/home-admin', [HomeController::class, 'admin'])->name('homee');

Route::group(['middleware' => ['auth']], function() {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('products', ProductController::class);
    // Route::get('/pengajuan-cuti', [HomeController::class, 'pengajuanCuti']);
    // Route::post('/pengajuan-cuti', [HomeController::class, 'pengajuanCutiStore']);
    // Route::get('/rekap-cuti', [HomeController::class, 'rekapCuti']);
    Route::resource('pengajuan-cuti', CutiController::class);
    Route::get('/admin/export-cuti', [ExportCutiController::class, 'export'])->name('admin.export-cuti');
    Route::get('/contact', [HomeController::class, 'contact']);
    // Route::get('/data-cuti', [HomeController::class, 'dataCuti']);
    Route::resource('data-cutii', AdminController::class);
    // Route::get('/home-admin', [HomeController::class, 'admin'])->name('homee')->middleware(['auth', 'role:Admin']);
    // Route::get('/admin/create', [HomeController::class, 'dataCuti'])->name('data-cuti')->middleware(['auth', 'role:Admin']);
});

//Route::get('/data-cuti', [HomeController::class, 'dataCuti']);

Route::get('/admin', function () {
    return 'Halaman Admin';
})->middleware('role:admin');
