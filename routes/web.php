<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Controllers\AdminAuthController;
// use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerController;
use App\Models\User;
use Illuminate\Support\Facades\DB;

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

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () { return view('dashboard');})->middleware('auth:admin')->name('dashboard');

Route::get('/login', [AdminAuthController::class, 'showLoginForm'])
    ->middleware(RedirectIfAuthenticated::class)
    ->name('login');

Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

Route::put('/dashboard', [AdminAuthController::class, 'updateProfile'])->name('admin.updateProfile');

Route::get('/customerlist', [CustomerController::class, 'index'])->middleware('auth:admin')->name('client.index');

Route::get('/itemlist', [CustomerController::class, 'item'])->middleware('auth:admin')->name('client.item');

Route::get('/billslist', [CustomerController::class, 'bill'])->middleware('auth:admin')->name('client.bill');

Route::get('/costlist', [CustomerController::class, 'cost'])->middleware('auth:admin')->name('client.cost');

Route::get('/dashboard', [CustomerController::class, 'count'])->middleware('auth:admin')->name('dashboard');

Route::get('/userlist', [CustomerController::class, 'user'])->middleware('auth:admin')->name('client.user');

Route::get('/userview/{id}', [CustomerController::class, 'viewCustomers'])->name('user.view');

Route::get('/client/{id}/bills', [CustomerController::class, 'customerbill'])->name('client.showBills');

Route::put('/users/update/{id}', [CustomerController::class, 'update'])->name('users.update');

Route::get('/customer/{id}/bills', [CustomerController::class, 'showBiills'])->name('customer.bills');
Route::get('/feedback', [App\Http\Controllers\UserfeedbackController::class, 'feedback'])->name('client.feedback');


/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



use App\Http\Controllers\UserDashboardController;

Route::middleware(['auth:web'])->group(function () {
    Route::get('/client/dashboard', [UserDashboardController::class, 'index'])->name('client.dashboard');
});
Route::middleware(['auth:web'])->group(function () {
    Route::get('/client/customer', [UserDashboardController::class, 'customer'])->name('client.customers');
});

Route::middleware(['auth:web'])->group(function () {
    Route::get('/client/bill', [UserDashboardController::class, 'bill'])->name('client.bills');
});

Route::middleware(['auth:web'])->group(function () {
    Route::put('/client/update-profile', [UserDashboardController::class, 'updateProfile'])->name('client.updateProfile');
});

Route::get('/client/dashboard', [UserDashboardController::class, 'count'])->name('client.dashboard');

Route::middleware(['auth:web'])->group(function () {
    Route::get('/client/customer/{id}/bills', [UserDashboardController::class, 'showCustomerBills'])->name('client.customerbill');
});





Route::post('/client/customer/store', [UserDashboardController::class, 'store'])->name('client.customer.store');

Route::get('/client/allbillshow/{id}', [UserDashboardController::class, 'showAllCustomerBills'])->name('client.customerallbill');
Route::get('/client/billdetails/{id}', [UserDashboardController::class, 'show'])->name('client.billdetails');

Route::get('/client/addBill', [UserDashboardController::class, 'create'])->name('client.addBill');
Route::post('/client/storeBill', [UserDashboardController::class, 'billstore'])->name('client.storeBill');

Route::post('/validate-item', [UserDashboardController::class, 'validateItem']);




Route::get('/get-item', [UserDashboardController::class, 'getItemByCode']);


// Route::get('/get-customers', [UserDashboardController::class, 'getCustomers']);
Route::post('/save-cost', [UserDashboardController::class, 'storecost']);


Route::get('/customers', function () {
    return User::all();
});



Route::get('/all-tables', function () {
    // Query to get all table names in the database
    $tables = DB::select('SHOW TABLES');
    
    // Return the result as JSON (or you could format it into an HTML table or a view)
    return response()->json($tables);
});


Route::get('/rename-clients-to-users', function () {
    // Rename table from 'clients' to 'users'
    DB::statement('RENAME TABLE clients TO users');

    return 'Table renamed successfully from clients to users!';
});