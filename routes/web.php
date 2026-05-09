<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    $products = \App\Models\Product::where('is_active', true)->get();
    return view('home', compact('products'));
})->name('home');

Route::get('/search', function (\Illuminate\Http\Request $request) {
    $query = strtolower($request->query('q', ''));
    
    
    $isShoeQuery = str_contains($query, 'shoe') || str_contains($query, 'sneaker');
    $isPhoneQuery = str_contains($query, 'phone') || str_contains($query, 'mobile');
    
    $products = \App\Models\Product::where('is_active', true)
        ->where(function($q) use ($query, $isShoeQuery, $isPhoneQuery) {
            $q->whereRaw('LOWER(name) LIKE ?', ["%{$query}%"])
              ->orWhereRaw('LOWER(description) LIKE ?', ["%{$query}%"])
              ->orWhereRaw('LOWER(category) LIKE ?', ["%{$query}%"]);
              
            if ($isShoeQuery) {
                $q->orWhere('category', 'sneakers');
            }
            if ($isPhoneQuery) {
                $q->orWhere('category', 'phones');
            }
        })->get();

    return view('search', compact('products', 'query'));
})->name('search');


Route::get('/payment/checkout', [PaymentController::class, 'showCheckout'])->name('payment.checkout');


Route::middleware('auth')->group(function () {
    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])->name('payment.createOrder');
    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment'])->name('payment.verify');
    Route::get('/payment/success/{paymentId}', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/failed/{paymentId}', [PaymentController::class, 'paymentFailed'])->name('payment.failed');
    Route::get('/payment/history', [PaymentController::class, 'paymentHistory'])->name('payment.history');
    Route::get('/payment/{paymentId}', [PaymentController::class, 'getPaymentDetails'])->name('payment.details');
});


Route::post('/webhook/razorpay', [PaymentController::class, 'webhook'])->name('webhook.razorpay');


require __DIR__.'/auth.php';