<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function createPaymentIntent(Request $request): JsonResponse
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount' => $request->amount,
                'currency' => $request->currency ?? 'cad',
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
                'metadata' => [
                    'order_id' => $request->order_id,
                ],
            ]);

            return response()->json([
                'clientSecret' => $paymentIntent->client_secret,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function paymentSuccess(Request $request)
    {
        // Handle webhook or redirect after successful payment
        $paymentIntentId = $request->input('payment_intent');
        
        if ($paymentIntentId) {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            
            $orderId = $paymentIntent->metadata->order_id;
            
            // Update order status
            $orderController = new OrderController();
            $orderController->updateOrderAfterPayment($orderId, $paymentIntentId);
            
            return redirect()->route('order.confirmation', ['order' => $orderId]);
        }
        
        return view('payment.success');
    }
}