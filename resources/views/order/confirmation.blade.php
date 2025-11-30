<x-main-layout title="Order Confirmation">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Order Confirmed!</h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                            <h3 class="mt-3">Thank You for Your Order!</h3>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>Order Details</h5>
                                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                                <p><strong>Service Type:</strong> {{ $order->service_type }}</p>
                                <p><strong>Total Amount:</strong> ${{ $order->calculated_price }}</p>
                                <p><strong>Order Date:</strong> {{ $order->created_at }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Delivery Information</h5>
                                <p><strong>From:</strong> {{ $order->sending_from }}</p>
                                <p><strong>To:</strong> {{ $order->destination }}</p>
                                <p><strong>Pickup Day:</strong> {{ $order->pickup_day }}</p>
                                <p><strong>Delivery Day:</strong> {{ $order->delivery_day }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-3 bg-light rounded">
                            <h6>What's Next?</h6>
                            <ul>
                                <li>You will receive a confirmation email shortly</li>
                                <li>Our team will contact you for pickup details</li>
                                <li>Track your order using your order number</li>
                            </ul>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                            <a href="#" class="btn btn-outline-primary">Print Receipt</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main-layout>