@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h1 class="text-2xl font-bold">Payment History</h1>
        </div>

        <div class="px-6 py-4">
            @if ($payments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Order ID</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Payment ID</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Amount</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Date</th>
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-3 px-4 font-mono text-sm">{{ substr($payment->order_id, 0, 12) }}...</td>
                                    <td class="py-3 px-4 font-mono text-sm">
                                        @if ($payment->payment_id)
                                            {{ substr($payment->payment_id, 0, 12) }}...
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 font-semibold">₹{{ number_format($payment->amount, 2) }}</td>
                                    <td class="py-3 px-4">
                                        @if ($payment->isCompleted())
                                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                Completed
                                            </span>
                                        @elseif ($payment->isPending())
                                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                Pending
                                            </span>
                                        @else
                                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">
                                                Failed
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-sm">{{ $payment->created_at->format('M d, Y') }}</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('payment.details', $payment->id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $payments->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z" />
                    </svg>
                    <p class="text-gray-500">No payments found</p>
                    <a href="{{ route('payment.checkout') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition duration-200">
                        Make a Payment
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
