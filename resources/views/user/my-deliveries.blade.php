<x-main-layout title="Find A Rate">
    <!-- Tab Navigation -->
    <div class="container">
        <div class="bg-white rounded-3 shadow-sm p-2 mb-5 w-75 mx-auto">
            <div class="d-flex rounded bg-light p-1">
                <button 
                    id="upcoming-tab" 
                    class="btn btn-primary flex-fill py-3 px-4 rounded text-center fw-bold active"
                    onclick="switchTab('upcoming')"
                >
                    <i class="fas fa-truck me-2"></i>
                    Upcoming ({{ count($upcomingDeliveries) }})
                </button>
                <button 
                    id="past-tab" 
                    class="btn btn-outline-primary flex-fill py-3 px-4 rounded text-center fw-bold ms-1"
                    onclick="switchTab('past')"
                >
                    <i class="fas fa-history me-2"></i>
                    Past ({{ count($pastDeliveries) }})
                </button>
                <button 
                    id="failed-payments-tab" 
                    class="btn btn-outline-primary flex-fill py-3 px-4 rounded text-center fw-bold ms-1"
                    onclick="switchTab('failed-payments')"
                >
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Failed Payments ({{ count($failedPaymentDeliveries) }})
                </button>
            </div>
        </div>
    </div>

    <!-- Upcoming Deliveries Section -->
    <div id="upcoming-section" class="fade-in">
        @if(count($upcomingDeliveries) > 0)
            <div class="container">
                <div class="row g-4">
                    @foreach($upcomingDeliveries as $delivery)
                        <div class="col-12 col-md-6 col-xl-6">
                            <div class="card border-0 shadow-sm h-100 hover-shadow">
                                <div class="card-body p-4">
                                    <!-- Header -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title text-primary mb-1">{{ $delivery->order_number }}</h5>
                                            <p class="text-muted small mb-0">{{ $delivery->service_type }} Service</p>
                                        </div>
                                        <span class="status-badge status-{{ $delivery->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                        </span>
                                    </div>

                                    <!-- Route -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-success rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->sending_from }}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->destination }}</span>
                                            </div>
                                        </div>
                                        <div class="text-muted">
                                            <i class="fas fa-arrow-right fa-lg"></i>
                                        </div>
                                    </div>

                                    <!-- Delivery Info -->
                                    <div class="row g-3 mb-3 small text-muted">
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-calendar-day text-primary me-2"></i>
                                            <span>
                                                @php
                                                    $deliveryDate = $delivery->delivery_day;
                                                    $isValidDeliveryDate = $deliveryDate && \Carbon\Carbon::hasFormat($deliveryDate, 'Y-m-d');
                                                @endphp
                                                @if($isValidDeliveryDate)
                                                    {{ \Carbon\Carbon::parse($deliveryDate)->format('M d, Y') }}
                                                @else
                                                    Not scheduled
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-box text-success me-2"></i>
                                            <span>{{ $delivery->item_type }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-weight-hanging text-warning me-2"></i>
                                            <span>{{ $delivery->weight }} {{ $delivery->weight_unit ?? 'kg' }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-ruler-combined text-purple me-2"></i>
                                            <span>
                                                @if($delivery->dimensions)
                                                    @php
                                                        $dimensions = json_decode($delivery->dimensions, true);
                                                    @endphp
                                                    {{ $dimensions['length'] ?? 'N/A' }}x
                                                    {{ $dimensions['width'] ?? 'N/A' }}x
                                                    {{ $dimensions['height'] ?? 'N/A' }}
                                                    {{ $delivery->dimension_unit ?? 'cm' }}
                                                @else
                                                    N/A
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div class="h4 fw-bold text-success mb-0">
                                            ${{ number_format($delivery->calculated_price, 2) }}
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button 
                                                onclick="showDeliveryDetails({{ json_encode($delivery) }})"
                                                class="btn btn-primary btn-sm"
                                            >
                                                <i class="fas fa-map-marker-alt me-1"></i>Track
                                            </button>
                                            <button 
                                                onclick="showDeliveryDetails({{ json_encode($delivery) }})"
                                                class="btn btn-outline-primary btn-sm"
                                            >
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="container text-center py-5">
                <div class="bg-white rounded-3 shadow-sm p-5 mx-auto" style="max-width: 500px;">
                    <i class="fas fa-truck text-muted display-1 mb-3"></i>
                    <h3 class="h4 text-muted mb-2">No Upcoming Deliveries</h3>
                    <p class="text-muted mb-4">You don't have any upcoming deliveries at the moment.</p>
                    <a href="/" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i>Create New Order
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Past Deliveries Section -->
    <div id="past-section" class="fade-in d-none">
        @if(count($pastDeliveries) > 0)
            <div class="container">
                <div class="row g-4">
                    @foreach($pastDeliveries as $delivery)
                        <div class="col-12 col-md-6 col-xl-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body p-4">
                                    <!-- Header -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title text-primary mb-1">{{ $delivery->order_number }}</h5>
                                            <p class="text-muted small mb-0">{{ $delivery->service_type }} Service</p>
                                        </div>
                                        <span class="status-badge status-{{ $delivery->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                        </span>
                                    </div>

                                    <!-- Route -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-success rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->sending_from }}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->destination }}</span>
                                            </div>
                                        </div>
                                        <div class="text-success">
                                            <i class="fas fa-check-circle fa-lg"></i>
                                        </div>
                                    </div>

                                    <!-- Delivery Info -->
                                    <div class="row g-3 mb-3 small text-muted">
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-calendar-check text-primary me-2"></i>
                                            <span>
                                                @php
                                                    $deliveryDate = $delivery->delivery_day;
                                                    $isValidDeliveryDate = $deliveryDate && \Carbon\Carbon::hasFormat($deliveryDate, 'Y-m-d');
                                                @endphp
                                                @if($isValidDeliveryDate)
                                                    {{ \Carbon\Carbon::parse($deliveryDate)->format('M d, Y') }}
                                                @else
                                                    Not scheduled
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-box text-success me-2"></i>
                                            <span>{{ $delivery->item_type }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-weight-hanging text-warning me-2"></i>
                                            <span>{{ $delivery->weight }} {{ $delivery->weight_unit ?? 'kg' }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-credit-card text-purple me-2"></i>
                                            <span class="text-capitalize">{{ $delivery->payment_status }}</span>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div class="h4 fw-bold text-success mb-0">
                                            ${{ number_format($delivery->calculated_price, 2) }}
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button 
                                                onclick="showDeliveryDetails({{ json_encode($delivery) }})"
                                                class="btn btn-secondary btn-sm"
                                            >
                                                <i class="fas fa-file-invoice me-1"></i>Invoice
                                            </button>
                                            <button 
                                                onclick="showDeliveryDetails({{ json_encode($delivery) }})"
                                                class="btn btn-outline-primary btn-sm"
                                            >
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="container text-center py-5">
                <div class="bg-white rounded-3 shadow-sm p-5 mx-auto" style="max-width: 500px;">
                    <i class="fas fa-history text-muted display-1 mb-3"></i>
                    <h3 class="h4 text-muted mb-2">No Past Deliveries</h3>
                    <p class="text-muted">Your delivery history will appear here once you complete orders.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Failed Payments Section -->
    <div id="failed-payments-section" class="fade-in d-none">
        @if(count($failedPaymentDeliveries) > 0)
            <div class="container">
                <div class="row g-4">
                    @foreach($failedPaymentDeliveries as $delivery)
                        <div class="col-12 col-md-6 col-xl-6">
                            <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
                                <div class="card-body p-4">
                                    <!-- Header -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title text-primary mb-1">{{ $delivery->order_number }}</h5>
                                            <p class="text-muted small mb-0">{{ $delivery->service_type }} Service</p>
                                        </div>
                                        <span class="status-badge status-payment_failed">
                                            Payment Failed
                                        </span>
                                    </div>

                                    <!-- Route -->
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-success rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->sending_from }}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-danger rounded-circle me-2" style="width: 12px; height: 12px;"></div>
                                                <span class="fw-semibold">{{ $delivery->destination }}</span>
                                            </div>
                                        </div>
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-circle fa-lg"></i>
                                        </div>
                                    </div>

                                    <!-- Delivery Info -->
                                    <div class="row g-3 mb-3 small text-muted">
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-calendar-day text-primary me-2"></i>
                                            <span>
                                                @php
                                                    $deliveryDate = $delivery->delivery_day;
                                                    $isValidDeliveryDate = $deliveryDate && \Carbon\Carbon::hasFormat($deliveryDate, 'Y-m-d');
                                                @endphp
                                                @if($isValidDeliveryDate)
                                                    {{ \Carbon\Carbon::parse($deliveryDate)->format('M d, Y') }}
                                                @else
                                                    Not scheduled
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-box text-success me-2"></i>
                                            <span>{{ $delivery->item_type }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-weight-hanging text-warning me-2"></i>
                                            <span>{{ $delivery->weight }} {{ $delivery->weight_unit ?? 'kg' }}</span>
                                        </div>
                                        <div class="col-6 d-flex align-items-center">
                                            <i class="fas fa-ruler-combined text-purple me-2"></i>
                                            <span>
                                                @if($delivery->dimensions)
                                                    @php
                                                        $dimensions = json_decode($delivery->dimensions, true);
                                                    @endphp
                                                    {{ $dimensions['length'] ?? 'N/A' }}x
                                                    {{ $dimensions['width'] ?? 'N/A' }}x
                                                    {{ $dimensions['height'] ?? 'N/A' }}
                                                    {{ $delivery->dimension_unit ?? 'cm' }}
                                                @else
                                                    N/A
                                                @endif
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Payment Error -->
                                    <div class="alert alert-danger mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            <span class="fw-medium">{{ $delivery->payment_error ?? 'Payment processing failed' }}</span>
                                        </div>
                                        <p class="mb-0 mt-1 small">{{ $delivery->payment_error_details ?? 'There was an issue processing your payment. Please try again.' }}</p>
                                    </div>

                                    <!-- Footer -->
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <div class="h4 fw-bold text-danger mb-0">
                                            ${{ number_format($delivery->calculated_price, 2) }}
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button 
                                                onclick="retryPayment('{{ $delivery->order_number }}')"
                                                class="btn btn-danger btn-sm"
                                            >
                                                <i class="fas fa-credit-card me-1"></i>Retry Payment
                                            </button>
                                            <button 
                                                onclick="showDeliveryDetails({{ json_encode($delivery) }})"
                                                class="btn btn-outline-primary btn-sm"
                                            >
                                                <i class="fas fa-info-circle me-1"></i>Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="container text-center py-5">
                <div class="bg-white rounded-3 shadow-sm p-5 mx-auto" style="max-width: 500px;">
                    <i class="fas fa-credit-card text-muted display-1 mb-3"></i>
                    <h3 class="h4 text-muted mb-2">No Failed Payments</h3>
                    <p class="text-muted">All your payments have been processed successfully.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Delivery Details Modal -->
    <div id="delivery-modal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delivery Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="modal-content">
                        <!-- Content will be populated by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .status-badge {
                padding: 0.25rem 0.75rem;
                border-radius: 50rem;
                font-size: 0.75rem;
                font-weight: 500;
                color: white;
            }
            .status-delivered { background-color: #198754; }
            .status-in_transit { background-color: #fd7e14; }
            .status-confirmed { background-color: #0d6efd; }
            .status-pending { background-color: #6c757d; }
            .status-cancelled { background-color: #dc3545; }
            .status-approved { background-color: #6f42c1; }
            .status-payment_failed { background-color: #dc3545; }
            
            .fade-in {
                animation: fadeIn 0.5s ease-in;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            
            .hover-shadow:hover {
                box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
                transition: box-shadow 0.3s ease;
            }
            
            .text-purple {
                color: #6f42c1 !important;
            }
        </style>
    @endpush
    
    @push('scripts')
        <script>
            // Date validation function
            function isValidDate(dateString) {
                if (!dateString) return false;
                
                // Check if it's a valid date string
                const date = new Date(dateString);
                return date instanceof Date && !isNaN(date);
            }

            // Date formatting function
            function formatDate(dateString) {
                if (!isValidDate(dateString)) {
                    return 'Not scheduled';
                }
                
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric'
                });
            }

            function switchTab(tab) {
                const upcomingTab = document.getElementById('upcoming-tab');
                const pastTab = document.getElementById('past-tab');
                const failedPaymentsTab = document.getElementById('failed-payments-tab');
                const upcomingSection = document.getElementById('upcoming-section');
                const pastSection = document.getElementById('past-section');
                const failedPaymentsSection = document.getElementById('failed-payments-section');

                // Reset all tabs
                upcomingTab.classList.remove('btn-primary', 'active');
                upcomingTab.classList.add('btn-outline-primary');
                pastTab.classList.remove('btn-primary', 'active');
                pastTab.classList.add('btn-outline-primary');
                failedPaymentsTab.classList.remove('btn-primary', 'active');
                failedPaymentsTab.classList.add('btn-outline-primary');
                
                upcomingSection.classList.add('d-none');
                pastSection.classList.add('d-none');
                failedPaymentsSection.classList.add('d-none');

                // Activate selected tab
                if (tab === 'upcoming') {
                    upcomingTab.classList.remove('btn-outline-primary');
                    upcomingTab.classList.add('btn-primary', 'active');
                    upcomingSection.classList.remove('d-none');
                } else if (tab === 'past') {
                    pastTab.classList.remove('btn-outline-primary');
                    pastTab.classList.add('btn-primary', 'active');
                    pastSection.classList.remove('d-none');
                } else if (tab === 'failed-payments') {
                    failedPaymentsTab.classList.remove('btn-outline-primary');
                    failedPaymentsTab.classList.add('btn-primary', 'active');
                    failedPaymentsSection.classList.remove('d-none');
                }
            }

            function showDeliveryDetails(delivery) {
                const modal = new bootstrap.Modal(document.getElementById('delivery-modal'));
                const content = document.getElementById('modal-content');
                
                const dimensions = delivery.dimensions ? JSON.parse(delivery.dimensions) : null;
                
                let paymentErrorSection = '';
                if (delivery.payment_status === 'failed') {
                    paymentErrorSection = `
                        <div class="alert alert-danger mt-3">
                            <h6 class="alert-heading mb-2">Payment Error Details</h6>
                            <p class="mb-1"><strong>Error:</strong> ${delivery.payment_error || 'Payment processing failed'}</p>
                            <p class="mb-0">${delivery.payment_error_details || 'There was an issue processing your payment. Please try again.'}</p>
                        </div>
                    `;
                }
                
                // Build the dates section conditionally
                let datesSection = '';
                if (delivery.pickup_day || delivery.delivery_day) {
                    datesSection = `
                        <div class="row mb-3">
                            ${delivery.pickup_day ? `
                                <div class="col-6">
                                    <label class="form-label fw-semibold text-muted">Pickup Date</label>
                                    <p class="mb-0">${formatDate(delivery.pickup_day)}</p>
                                </div>
                            ` : '<div class="col-6"></div>'}
                            
                            ${delivery.delivery_day ? `
                                <div class="col-6">
                                    <label class="form-label fw-semibold text-muted">Delivery Date</label>
                                    <p class="mb-0">${formatDate(delivery.delivery_day)}</p>
                                </div>
                            ` : '<div class="col-6"></div>'}
                        </div>
                    `;
                }
                
                content.innerHTML = `
                    <div>
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Order Number</label>
                                <p class="h6 mb-0">${delivery.order_number}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Status</label>
                                <p class="mb-0"><span class="status-badge status-${delivery.status}">${delivery.status.replace('_', ' ').toUpperCase()}</span></p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Service Type</label>
                                <p class="mb-0">${delivery.service_type}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Item Type</label>
                                <p class="mb-0">${delivery.item_type}</p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">From</label>
                                <p class="mb-0">${delivery.sending_from}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">To</label>
                                <p class="mb-0">${delivery.destination}</p>
                            </div>
                        </div>
                        
                        ${datesSection}
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Weight</label>
                                <p class="mb-0">${delivery.weight} ${delivery.weight_unit || 'kg'}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Dimensions</label>
                                <p class="mb-0">${dimensions ? `${dimensions.length || 'N/A'}x${dimensions.width || 'N/A'}x${dimensions.height || 'N/A'} ${delivery.dimension_unit || 'cm'}` : 'N/A'}</p>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Calculated Price</label>
                                <p class="h4 fw-bold ${delivery.payment_status === 'failed' ? 'text-danger' : 'text-success'} mb-0">$${parseFloat(delivery.calculated_price).toFixed(2)}</p>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold text-muted">Payment Status</label>
                                <p class="mb-0 text-capitalize">${delivery.payment_status}</p>
                            </div>
                        </div>
                        
                        ${delivery.special_conditions ? `
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Special Conditions</label>
                                <p class="mb-0">${delivery.special_conditions}</p>
                            </div>
                        ` : ''}
                        
                        ${paymentErrorSection}
                        
                        ${delivery.payment_status === 'failed' ? `
                            <div class="pt-3 border-top">
                                <button 
                                    onclick="retryPayment('${delivery.order_number}')"
                                    class="btn btn-danger w-100"
                                >
                                    <i class="fas fa-credit-card me-2"></i>Retry Payment for ${delivery.order_number}
                                </button>
                            </div>
                        ` : ''}
                    </div>
                `;
                
                modal.show();
            }

            function retryPayment(orderNumber) {
                // In a real application, this would redirect to a payment page
                window.location.href = `/payment/retry/${orderNumber}`;
            }
        </script>
    @endpush
</x-main-layout>