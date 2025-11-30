<x-main-layout title="Thank You">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card text-center">
                    <div class="card-body py-5">
                        <i class="fas fa-gift text-primary" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Thank You!</h2>
                        <p class="lead">Your order has been successfully placed.</p>
                        <p><strong>Order #: {{ $order->order_number }}</strong></p>
                        
                        <div class="mt-4">
                            <a href="{{ route('order.confirmation', ['encryptedOrderId' => base64_encode($order->id)]) }}" 
                               class="btn btn-primary btn-lg">
                                View Order Details
                            </a>
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ url('/') }}" class="btn btn-outline-secondary">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>