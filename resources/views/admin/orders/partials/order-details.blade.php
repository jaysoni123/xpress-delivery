<div class="row">
    <!-- Order Header Summary -->
    <div class="col-12 mb-4">
        <div class="card bg-light border-0">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <h5 class="mb-1 text-primary">Order #{{ $order->order_number }}</h5>
                        <p class="mb-0 text-muted">
                            <i class="uil uil-calendar-alt me-1"></i>
                            {{ $order->created_at->format('M d, Y \a\t H:i') }}
                        </p>
                    </div>
                    <div class="col-md-4 text-center">
                        <span class="badge bg-{{ app('App\Http\Controllers\OrderController')->getStatusClass($order->status) }} px-3 py-2 fs-6 mb-1">
                            <i class="uil uil-{{ $order->status === 'delivered' ? 'package' : ($order->status === 'in_transit' ? 'truck' : 'clock') }} me-1"></i>
                            {{ ucwords(str_replace('_', ' ', $order->status)) }}
                        </span>
                    </div>
                    <div class="col-md-4 text-end">
                        <span class="badge bg-{{ app('App\Http\Controllers\OrderController')->getPaymentStatusClass($order->payment_status) }} px-3 py-2 fs-6 mb-1">
                            <i class="uil uil-{{ $order->payment_status === 'paid' ? 'bill' : 'money-bill' }} me-1"></i>
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-user me-2"></i>Sender Details
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Name:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-center">
                            <i class="uil uil-user-circle text-primary me-2"></i>
                            <div>
                                {{ $order->customer ? $order->customer->name : 'Guest User' }}
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($order->customer && $order->customer->email)
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-muted">Email:</strong>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <i class="uil uil-envelope text-info me-2"></i>
                                <div>
                                    {{ $order->customer->email }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($order->customer && $order->customer->phone)
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-muted">Contact:</strong>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <i class="uil uil-phone text-success me-2"></i>
                                <div>
                                    {{ $order->customer->phone }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($order->customer)
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-muted">Customer ID:</strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-secondary">#{{ $order->customer->id }}</span>
                        </div>
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-sm-4">
                        <strong class="text-muted">Location:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-start">
                            <i class="uil uil-location-point text-danger me-2 mt-1"></i>
                            <div class="small">
                                {{ $order->sending_from ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-users-alt me-2"></i>Receiver Details
                </h6>
            </div>
            <div class="card-body">
                @if($order->receiver_fullname && $order->receiver_fullname)
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-muted">Name:</strong>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <i class="uil uil-user-circle text-primary me-2"></i>
                                <div>
                                    {{ $order->receiver_fullname ? $order->receiver_fullname : 'Guest User' }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if($order->receiver_phone_number && $order->receiver_phone_number)
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-muted">Contact:</strong>
                        </div>
                        <div class="col-sm-8">
                            <div class="d-flex align-items-center">
                                <i class="uil uil-phone text-success me-2"></i>
                                <div>
                                    {{ $order->receiver_phone_number }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                
            
                @if($order->receiver_name)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Name:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-center">
                            <i class="uil uil-user-check text-success me-2"></i>
                            <div>
                                {{ $order->receiver_name }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                @if($order->receiver_email)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Email:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-center">
                            <i class="uil uil-envelope-alt text-info me-2"></i>
                            <div>
                                {{ $order->receiver_email }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                @if($order->receiver_phone)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Contact:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-center">
                            <i class="uil uil-phone-alt text-success me-2"></i>
                            <div>
                                {{ $order->receiver_phone }}
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Destination:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-start">
                            <i class="uil uil-map-marker text-warning me-2 mt-1"></i>
                            <div class="small">
                                {{ $order->destination ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-sm-4">
                        <strong class="text-muted">Delivery To:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-start">
                            <i class="uil uil-location-arrow text-primary me-2 mt-1"></i>
                            <div class="small">
                                {{ $order->sending_to ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-info-circle me-2"></i>Order Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Order Number:</strong>
                    </div>
                    <div class="col-sm-8">
                        <code class="bg-light px-2 py-1 rounded">{{ $order->order_number }}</code>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Order Date:</strong>
                    </div>
                    <div class="col-sm-8">
                        <i class="uil uil-calendar-alt text-primary me-1"></i>
                        {{ $order->created_at->format('M d, Y H:i') }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Service Type:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="badge bg-primary">{{ $order->service_type ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Item Type:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="badge bg-secondary">{{ ucfirst($order->item_type ?? 'N/A') }}</span>
                    </div>
                </div>
                <!-- New Fields Added -->
                @if($order->order_date)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Scheduled Date:</strong>
                    </div>
                    <div class="col-sm-8">
                        <i class="uil uil-schedule text-info me-1"></i>
                        {{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}
                    </div>
                </div>
                @endif
                @if($order->envelope_type)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Envelope Type:</strong>
                    </div>
                    <div class="col-sm-8">
                        {{ ucfirst($order->envelope_type) }}
                    </div>
                </div>
                @endif
                <div class="row">
                    <div class="col-sm-4">
                        <strong class="text-muted">Last Updated:</strong>
                    </div>
                    <div class="col-sm-8">
                        <i class="uil uil-history text-muted me-1"></i>
                        {{ $order->updated_at->format('M d, Y H:i') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-info-circle me-2"></i>Order Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Pickup Day:</strong>
                    </div>
                    <div class="col-sm-8">
                        <i class="uil uil-calendar-alt text-warning me-1"></i>
                        {{ $order->pickup_day ?? 'N/A' }}
                        @if($order->pickup_date)
                        <small class="text-muted ms-1">({{ \Carbon\Carbon::parse($order->pickup_date)->format('M d') }})</small>
                        @endif
                    </div>
                </div>
                <div class="row mb-0">
                    <div class="col-sm-4">
                        <strong class="text-muted">Delivery Day:</strong>
                    </div>
                    <div class="col-sm-8">
                        <i class="uil uil-calendar text-success me-1"></i>
                        {{ $order->delivery_day ?? 'N/A' }}
                        @if($order->dropoff_date)
                        <small class="text-muted ms-1">({{ \Carbon\Carbon::parse($order->dropoff_date)->format('M d') }})</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-package me-2"></i>Package Details
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Weight:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="fw-bold">{{ $order->weight }}</span>
                        <span class="text-muted ms-1">{{ ($order->dimension_unit) ? $order->dimension_unit : 'LB' }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Dimensions:</strong>
                    </div>
                    <div class="col-sm-8">
                        @if($order->formatted_dimensions)
                        <code class="bg-light px-2 py-1 rounded d-inline-block">{{ $order->formatted_dimensions }}</code>
                        @else
                        <span class="text-muted">N/A</span>
                        @endif
                    </div>
                </div>
                <!-- New Fields Added -->
                @if($order->actual_weight)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Actual Weight:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="fw-bold">{{ $order->actual_weight }}</span>
                        <span class="text-muted ms-1">{{ ($order->weight_unit) ? $order->weight_unit : 'kg' }}</span>
                    </div>
                </div>
                @endif
                @if($order->weight_category_id)
                <div class="row">
                    <div class="col-sm-4">
                        <strong class="text-muted">Weight Category:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="badge bg-info">ID: {{ $order->weight_category_id }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-user me-2"></i>Customer & Pricing
                </h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Customer:</strong>
                    </div>
                    <div class="col-sm-8">
                        <div class="d-flex align-items-center">
                            <i class="uil uil-user-circle text-primary me-2"></i>
                            <div>
                                <div class="fw-semibold">{{ $order->customer ? $order->customer->name : 'Guest' }}</div>
                                @if($order->customer)
                                <small class="text-muted">Customer ID: {{ $order->customer->id }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Calculated Price:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="h5 text-success fw-bold">${{ $order->calculated_price }}</span>
                    </div>
                </div>
                <!-- New Fields Added -->
                @if($order->service_type_id)
                <div class="row mb-3">
                    <div class="col-sm-4">
                        <strong class="text-muted">Service Type ID:</strong>
                    </div>
                    <div class="col-sm-8">
                        <span class="badge bg-secondary">{{ $order->service_type_id }}</span>
                    </div>
                </div>
                @endif
                <div class="row mb-0">
                    <div class="col-sm-4">
                        <strong class="text-muted">Special Conditions:</strong>
                    </div>
                    <div class="col-sm-8">
                        @if($order->special_conditions)
                        <div class="alert alert-warning py-2 mb-0 small">
                            <i class="uil uil-exclamation-triangle me-1"></i>
                            {{ $order->special_conditions }}
                        </div>
                        @else
                        <span class="text-muted">None</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($order->stripe_payment_intent_id)
<div class="row">
    <div class="col-12">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-credit-card me-2"></i>Payment Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-sm-3">
                        <strong class="text-muted">Stripe Payment ID:</strong>
                    </div>
                    <div class="col-sm-9">
                        <div class="d-flex align-items-center">
                            <code class="bg-light px-3 py-2 rounded flex-grow-1">{{ $order->stripe_payment_intent_id }}</code>
                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="copyToClipboard('{{ $order->stripe_payment_intent_id }}')">
                                <i class="uil uil-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-transparent border-bottom-0 pt-3">
                <h6 class="card-title mb-0 text-primary">
                    <i class="uil uil-bolt me-2"></i>Quick Actions
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 flex-wrap">
                    @if($order->status === 'pending')
                    <button class="btn btn-success px-4" onclick="approveOrder({{ $order->id }})">
                        <i class="uil uil-check-circle me-1"></i> Approve Order
                    </button>
                    <button class="btn btn-danger px-4" onclick="rejectOrder({{ $order->id }})">
                        <i class="uil uil-times-circle me-1"></i> Reject Order
                    </button>
                    @endif
                    
                    @if($order->status === 'approved')
                    <button class="btn btn-info px-4" onclick="markInTransit({{ $order->id }})">
                        <i class="uil uil-truck me-1"></i> Mark In Transit
                    </button>
                    @endif
                    
                    @if($order->status === 'in_transit')
                    <button class="btn btn-success px-4" onclick="markDelivered({{ $order->id }})">
                        <i class="uil uil-package me-1"></i> Mark Delivered
                    </button>
                    @endif

                    @if($order->status === 'delivered')
                    <button class="btn btn-outline-success px-4" disabled>
                        <i class="uil uil-check-circle me-1"></i> Order Completed
                    </button>
                    @endif
                    
                    <button class="btn btn-outline-primary px-4" onclick="printOrderDetails()">
                        <i class="uil uil-print me-1"></i> Print Details
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>