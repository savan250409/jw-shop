<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerController;
use App\Models\Customer;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Api\AuthController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


//////////////////////////////////////////////////////////////////////////////////////////////



//customer

Route::post('customer/store', [CustomerController::class, 'store'])->name('customer.store');
Route::post('customer/update/{id}', [CustomerController::class, 'update'])->name('customer.update');
// Route::get('customer/show', [CustomerController::class, 'show'])->name('customer.show');
Route::get('customer/show/{userId}', [CustomerController::class, 'show'])->name('customer.show');


//items

Route::post('item/store', [CustomerController::class, 'storeitem'])->name('item.store');
Route::post('item/update/{id}', [CustomerController::class, 'updateitem'])->name('item.update');
Route::get('item/show', [CustomerController::class, 'showitem'])->name('item.show');


//cost

Route::post('cost/add', [CustomerController::class, 'storecost'])->name('cost.store');


//bills
Route::get('bill/showbillss/{userId}', [CustomerController::class, 'showbillss'])->name('bill.showbillss');

// Route::get('bill/showbillss', [CustomerController::class, 'showbillss'])->name('bill.showbillss');
Route::post('bill/storewithitems', [CustomerController::class, 'billes'])->name('bill.storewithitems');
Route::get('customer/{id}', [CustomerController::class, 'showbillbycustomer'])->name('bill.showbycustomer');


//login

Route::post('customer/login', [CustomerController::class, 'login'])->name('customer.login');
Route::post('client/feedback', [App\Http\Controllers\UserfeedbackController::class, 'clientfeeedback']);


//register

Route::post('customer/register', [CustomerController::class, 'register'])->name('customer.register');


//total

// Route::get('total', [CustomerController::class, 'showtotalcustomer'])->name('customer.total');
Route::get('total/{userId}', [CustomerController::class, 'showtotalcustomer'])->name('customer.total');



/////////////////////////////////////////////////////////////////////////////////////////////////////////

Route::delete('customer/delete/{id}', [CustomerController::class, 'deleteCustomer'])->name('customer.delete');
Route::delete('bill/delete/{id}', [CustomerController::class, 'deleteBillss'])->name('bill.delete');

Route::get('cost/show', [CustomerController::class, 'showCost'])->name('cost.show');


Route::delete('/bills/drop-item-name', [CustomerController::class, 'dropItemNameColumn']);

Route::post('client/register', [AuthController::class, 'register']);
Route::post('client/login', [AuthController::class, 'login']);
Route::post('client/profile_update', [App\Http\Controllers\Api\AuthController::class, 'updateprofile']);
Route::post('client/forget_passwrod', [App\Http\Controllers\Api\AuthController::class, 'forget_password']);
Route::post('client/otp_verify', [App\Http\Controllers\Api\AuthController::class, 'verifyOtp']);
Route::post('client/update_password', [App\Http\Controllers\Api\AuthController::class, 'updatePassword']);
Route::post('client/logout', [AuthController::class, 'logout']); 