@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-md mx-auto bg-white rounded-lg shadow">
        <div class="px-6 py-4">
            <h1 class="text-2xl font-bold mb-6 text-center">Checkout</h1>

            <form id="paymentForm">
                @csrf

                <div class="mb-4">
                    <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">
                        Amount (INR)
                    </label>
                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        step="0.01"
                        min="1"
                        required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter amount"
                    >
                </div>

                <div class="mb-6">
                    <label for="description" class="block text-gray-700 text-sm font-bold mb-2">
                        Description (Optional)
                    </label>
                    <input
                        type="text"
                        id="description"
                        name="description"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Payment description"
                    >
                </div>

                <button
                    type="button"
                    onclick="initiatePayment()"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md transition duration-200"
                >
                    Pay Now
                </button>
            </form>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    async function initiatePayment() {
        const amount = document.getElementById('amount').value;
        const description = document.getElementById('description').value;

        if (!amount || amount < 1) {
            alert('Please enter a valid amount');
            return;
        }

        try {
            // Create order
            const orderResponse = await fetch('{{ route("payment.createOrder") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                },
                body: JSON.stringify({
                    amount: amount,
                    description: description,
                }),
            });

            const orderData = await orderResponse.json();

            if (!orderData.success) {
                alert('Error creating order: ' + orderData.message);
                return;
            }

            // Open Razorpay checkout
            const options = {
                key: '{{ config("razorpay.key_id") }}',
                amount: orderData.amount,
                currency: orderData.currency,
                name: '{{ config("app.name") }}',
                order_id: orderData.order_id,
                handler: handlePaymentSuccess,
                prefill: {
                    email: '{{ auth()->check() ? auth()->user()->email : "" }}',
                    contact: '{{ auth()->check() ? auth()->user()->phone ?? "" : "" }}',
                },
            };

            const razorpay = new Razorpay(options);
            razorpay.open();
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        }
    }

    async function handlePaymentSuccess(response) {
        try {
            // Verify payment
            const verifyResponse = await fetch('{{ route("payment.verify") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                },
                body: JSON.stringify({
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_signature: response.razorpay_signature,
                }),
            });

            const verifyData = await verifyResponse.json();

            if (verifyData.success) {
                // Redirect to success page
                window.location.href = `/payment/success/${verifyData.payment_id}`;
            } else {
                alert('Payment verification failed: ' + verifyData.message);
            }
        } catch (error) {
            console.error('Verification error:', error);
            alert('An error occurred during verification. Please contact support.');
        }
    }
</script>
@endsection
