<?php

use Illuminate\Support\Facades\Route;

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
Route::get('/', 'App\Http\Controllers\ProductController@showProducts')->name('list_products');

Route::get('/add', function () {
    return view('add_products_page');
})->name('add');
Route::post('/add_products', 'App\Http\Controllers\ProductController@addProducts')->name('add_products');
Route::get('/edit_products/{id}', 'App\Http\Controllers\ProductController@editProducts')->name('editProducts');
Route::post('/add_products/{id}', 'App\Http\Controllers\ProductController@addProducts')->name('updateProduct');

Route::post('/delete_products/{id}', 'App\Http\Controllers\ProductController@deleteProducts')->name('deleteProduct');

Route::get('/billing', 'App\Http\Controllers\BillingController@billProducts')->name('billProducts');
Route::get('/get-cat-data', 'App\Http\Controllers\BillingController@search1')->name('get-cat-data');

Route::get('/get-cust-data', 'App\Http\Controllers\BillingController@getCustomerSelect')->name('get-cust-data');


Route::post('/get_price', 'App\Http\Controllers\BillingController@getPriceFromProducts')->name('getPriceFromProducts');

Route::post('/billing_store','App\Http\Controllers\BillingController@storeBillingData')->name('storeBilling');

Route::get('/get_invoice_summary', 'App\Http\Controllers\InvoiceController@getInvoiceSummary')->name('getInvoiceSummary');
Route::post('/delete_invoice/{id}', 'App\Http\Controllers\InvoiceController@deleteInvoice')->name('deleteInvoice');

Route::get('/add_customer', 'App\Http\Controllers\CustomerController@addCustomer')->name('add_customer');

Route::post('/save_customer', 'App\Http\Controllers\CustomerController@saveCustomer')->name('save_customer');

Route::get('/list_customer', 'App\Http\Controllers\CustomerController@listCustomer')->name('listCustomer');

Route::get('/edit_customer/{id}', 'App\Http\Controllers\CustomerController@editCustomer')->name('edit_customer');

Route::post('/save_customer/{id}', 'App\Http\Controllers\CustomerController@saveCustomer')->name('updateCustomer');

Route::post('/delete_customer/{id}', 'App\Http\Controllers\CustomerController@deleteCustomer')->name('deleteCustomer');
