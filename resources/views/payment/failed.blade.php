@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow">
        <div class="px-6 py-4 text-center">
            <div class="mb-6">
                <svg class="w-16 h-16 mx-auto text-red-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-red-600 mb-2">Payment Failed</h1>
            <p class="text-gray-600 mb-6">Unfortunately, your payment could not be processed</p>

            <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left">
                <div class="mb-3">
                    <span class="text-gray-600 text-sm">Order ID:</span>
                    <p class="font-mono text-sm">{{ $payment->order_id }}</p>
                </div>
                <div class="mb-3">
                    <span class="text-gray-600 text-sm">Amount:</span>
                    <p class="font-bold text-lg">₹{{ number_format($payment->amount, 2) }}</p>
                </div>
                <div>
                    <span class="text-gray-600 text-sm">Status:</span>
                    <p class="text-sm">
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs font-semibold">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="space-y-2">
                <a href="{{ route('payment.checkout') }}" class="block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition duration-200">
                    Try Again
                </a>
                <a href="/" class="block bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-md transition duration-200">
                    Back to Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
