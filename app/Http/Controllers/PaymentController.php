<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    protected $api;

    public function __construct()
    {
        $this->api = new Api(
            config('razorpay.key_id'),
            config('razorpay.key_secret')
        );
    }

    /**
     * Show payment checkout form
     */
    public function showCheckout()
    {
        return view('payment.checkout');
    }

    /**
     * Create Razorpay order and initiate payment
     */
    public function createOrder(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to make a payment',
            ], 401);
        }

        $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
        ]);

        try {
            $orderData = [
                'receipt' => 'receipt_' . time(),
                'amount' => $request->amount * 100, // Razorpay expects amount in paise
                'currency' => 'INR',
                'description' => $request->description ?? 'Payment',
            ];

            $order = $this->api->order->create($orderData);

            // Save payment record
            $payment = Payment::create([
                'user_id' => auth()->id(),
                'order_id' => $order['id'],
                'amount' => $request->amount,
                'currency' => 'INR',
                'status' => 'pending',
                'description' => $request->description,
                'response' => $order,
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $order['id'],
                'amount' => $order['amount'],
                'currency' => $order['currency'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify payment signature and complete payment
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ];

            // Verify signature
            $this->api->utility->verifyPaymentSignature($attributes);

            // Find and update payment
            $payment = Payment::where('order_id', $request->razorpay_order_id)->firstOrFail();
            $payment->update([
                'payment_id' => $request->razorpay_payment_id,
                'signature' => $request->razorpay_signature,
                'status' => 'completed',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment verified successfully',
                'payment_id' => $payment->id,
            ]);
        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            // Update payment as failed
            $payment = Payment::where('order_id', $request->razorpay_order_id)->first();
            if ($payment) {
                $payment->update(['status' => 'failed']);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed',
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle Razorpay webhook
     */
    public function webhook(Request $request)
    {
        $secret = config('razorpay.key_secret');
        $webhookBody = $request->getContent();
        $webhookSignature = $request->header('X-Razorpay-Signature');

        try {
            // Verify webhook signature
            $this->api->utility->verifyWebhookSignature($webhookBody, $webhookSignature, $secret);

            $event = $request->json('event');
            $data = $request->json('payload.payment.entity');

            if ($event === 'payment.authorized') {
                $payment = Payment::where('payment_id', $data['id'])->first();
                if ($payment) {
                    $payment->update(['status' => 'completed']);
                }
            } elseif ($event === 'payment.failed') {
                $payment = Payment::where('payment_id', $data['id'])->first();
                if ($payment) {
                    $payment->update(['status' => 'failed']);
                }
            }

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Show payment success page
     */
    public function paymentSuccess($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        if (!$payment->isCompleted()) {
            abort(403, 'Payment not completed');
        }

        return view('payment.success', compact('payment'));
    }

    /**
     * Show payment failure page
     */
    public function paymentFailed($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        return view('payment.failed', compact('payment'));
    }

    /**
     * Get payment history for user
     */
    public function paymentHistory()
    {
        $payments = Payment::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('payment.history', compact('payments'));
    }

    /**
     * Get payment details
     */
    public function getPaymentDetails($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);

        // Check authorization
        if ($payment->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return response()->json($payment);
    }
}
