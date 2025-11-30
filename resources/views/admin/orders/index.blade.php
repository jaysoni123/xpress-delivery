<x-app-layout>
    <x-slot name="header">
        <div class="geex-content__header__content">
            <h2 class="geex-content__header__title">Orders</h2>
            <p class="geex-content__header__subtitle">Manage and view all orders</p>
        </div>
    </x-slot>

    <!-- Filters Section -->
    <div class="geex-content__section geex-content__form">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Filters</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="filter_status" class="form-label">Status</label>
                        <select class="form-select" id="filter_status">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="pending_payment">Pending Payment</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="in_transit">In Transit</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_payment_status" class="form-label">Payment Status</label>
                        <select class="form-select" id="filter_payment_status">
                            <option value="">All Payment Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="failed">Failed</option>
                            <option value="refunded">Refunded</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_service_type" class="form-label">Service Type</label>
                        <select class="form-select" id="filter_service_type">
                            <option value="">All Service Types</option>
                            <option value="same_day">Same Day</option>
                            <option value="next_day">Next Day</option>
                            <option value="standard">Standard</option>
                            <option value="express">Express</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_date_range" class="form-label">Date Range</label>
                        <select class="form-select" id="filter_date_range">
                            <option value="">All Time</option>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="this_week">This Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>
                    <div class="col-md-6 custom-date-range" style="display: none;">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label for="filter_start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="filter_start_date">
                            </div>
                            <div class="col-md-6">
                                <label for="filter_end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="filter_end_date">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="filter_search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="filter_search" placeholder="Order #, Customer...">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="button" class="btn btn-primary me-2" id="apply_filters">
                            <i class="fas fa-filter"></i> Apply Filters
                        </button>
                        <button type="button" class="btn btn-secondary" id="reset_filters">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="geex-content__section geex-content__form table-responsive">
        <table class="table-reviews-geex-1" id="orders-table">
            <thead>
                <tr>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Payment Status</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>       

    <!-- Order Details Popup -->
    <div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="orderDetailsContent">
                    <!-- Order details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        /* Your existing styles... */
        
        /* Filter Styles */
        .card {
            border: 1px solid #e3e6f0;
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
        }
        
        .card-title {
            margin-bottom: 0;
            color: #6e707e;
            font-size: 1rem;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }
        
        .form-select, .form-control {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            padding: 0.375rem 0.75rem;
        }
        
        .form-select:focus, .form-control:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        
        .custom-date-range {
            transition: all 0.3s ease;
        }

        .show .dropdown-menu
         {
            display: block;
        }

    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        let dataTable;
        let filters = {
            status: '',
            payment_status: '',
            service_type: '',
            date_range: '',
            start_date: '',
            end_date: '',
            search: ''
        };

        $(document).ready(function() {
            initializeDataTable();
            initializeFilters();
            initializeDropdowns();

            $(document).on('click', '.view-order-details', function(e) {
                e.preventDefault();
                var orderId = $(this).data('id');
                loadOrderDetails(orderId);
            });
            
        });

        function initializeDataTable() {
            dataTable = $('#orders-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.orders.index") }}',
                    type: 'GET',
                    data: function(d) {
                        // Add custom filters to DataTables request
                        d.status = filters.status;
                        d.payment_status = filters.payment_status;
                        d.service_type = filters.service_type;
                        d.date_range = filters.date_range;
                        d.start_date = filters.start_date;
                        d.end_date = filters.end_date;
                        d.search = filters.search;
                    }
                },
                columns: [
                    { data: 'order_number', name: 'order_number' },
                    { data: 'customer_name', name: 'customer_name' },
                    { data: 'service_type', name: 'service_type' },
                    { 
                        data: 'status', 
                        name: 'status',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    { 
                        data: 'payment_status', 
                        name: 'payment_status',
                        render: function(data, type, row) {
                            return data;
                        }
                    },
                    { 
                        data: 'created_at', 
                        name: 'created_at',
                        render: function(data, type, row) {
                            return data ? new Date(data).toLocaleDateString() : '';
                        }
                    },
                    { 
                        data: 'action', 
                        name: 'action', 
                        orderable: false, 
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                order: [[0, 'desc']],
                responsive: true,
                searching: false,
                drawCallback: function(settings) {
                    setTimeout(() => {
                        initializeDropdowns();
                    }, 100);
                }
            });
        }

        function initializeFilters() {
            // Date range toggle
            $('#filter_date_range').on('change', function() {
                if ($(this).val() === 'custom') {
                    $('.custom-date-range').slideDown();
                } else {
                    $('.custom-date-range').slideUp();
                    $('#filter_start_date').val('');
                    $('#filter_end_date').val('');
                }
            });

            // Apply filters
            $('#apply_filters').on('click', function() {
                applyFilters();
            });

            // Reset filters
            $('#reset_filters').on('click', function() {
                resetFilters();
            });

            // Enter key in search field
            $('#filter_search').on('keypress', function(e) {
                if (e.which === 13) {
                    applyFilters();
                }
            });
        }

        function applyFilters() {
            filters = {
                status: $('#filter_status').val(),
                payment_status: $('#filter_payment_status').val(),
                service_type: $('#filter_service_type').val(),
                date_range: $('#filter_date_range').val(),
                start_date: $('#filter_start_date').val(),
                end_date: $('#filter_end_date').val(),
                search: $('#filter_search').val()
            };

            // Validate custom date range
            if (filters.date_range === 'custom') {
                if (!filters.start_date || !filters.end_date) {
                    alert('Please select both start and end dates for custom range.');
                    return;
                }
                if (new Date(filters.start_date) > new Date(filters.end_date)) {
                    alert('Start date cannot be after end date.');
                    return;
                }
            }

            dataTable.ajax.reload();
        }

        function resetFilters() {
            // Reset form values
            $('#filter_status').val('');
            $('#filter_payment_status').val('');
            $('#filter_service_type').val('');
            $('#filter_date_range').val('');
            $('#filter_start_date').val('');
            $('#filter_end_date').val('');
            $('#filter_search').val('');
            
            // Hide custom date range
            $('.custom-date-range').slideUp();
            
            // Reset filters object
            filters = {
                status: '',
                payment_status: '',
                service_type: '',
                date_range: '',
                start_date: '',
                end_date: '',
                search: ''
            };

            dataTable.ajax.reload();
        }

        // Your existing dropdown and order functions remain the same
        function initializeDropdowns() {

            $('.dropdown-toggle').off('click.dropdown');
            
            $('.dropdown-toggle').on('click.dropdown', function(e) {


                e.preventDefault();
                e.stopPropagation();
                
                const $toggle = $(this);
                const $dropdown = $toggle.closest('.btn-group');
                const $menu = $dropdown.find('.dropdown-menu');
                const isCurrentlyOpen = $dropdown.hasClass('show');
                
                closeAllDropdowns();
                
                if (!isCurrentlyOpen) {
                    $dropdown.addClass('show');
                    $menu.addClass('show');
                    positionDropdown($dropdown, $menu);
                }
                
                return false;
            });
            
            $(document).on('click', '.dropdown-item', function(e) {
                e.preventDefault();
                const $item = $(this);
                const $dropdown = $item.closest('.btn-group');
                
                closeDropdown($dropdown);
                handleDropdownAction($item);
            });
            
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.btn-group').length) {
                    closeAllDropdowns();
                }
            });
            
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                }
            });
        }

        function closeDropdown($dropdown) {
            $dropdown.removeClass('show');
            $dropdown.find('.dropdown-menu').removeClass('show');
        }

        function closeAllDropdowns() {
            $('.btn-group').removeClass('show');
            $('.dropdown-menu').removeClass('show');
        }

        function positionDropdown($dropdown, $menu) {
            const dropdownRect = $dropdown[0].getBoundingClientRect();
            const menuRect = $menu[0].getBoundingClientRect();
            const viewportHeight = window.innerHeight;
            
            if (dropdownRect.bottom + menuRect.height > viewportHeight - 10) {
                $menu.css({
                    'top': 'auto',
                    'bottom': '100%',
                    'transform-origin': 'center bottom'
                });
            } else {
                $menu.css({
                    'top': '100%',
                    'bottom': 'auto',
                    'transform-origin': 'center top'
                });
            }
        }

        function handleDropdownAction($item) {
            const actionType = $item.data('action') || $item.attr('class').match(/(view|approve|reject|mark)-/)?.[0];
            const orderId = $item.data('id');
            
            if (!orderId) return;
            
            switch (actionType) {
                case 'view-order-details':
                case 'view':
                    loadOrderDetails(orderId);
                    break;
                    
                case 'approve-order':
                case 'approve-':
                    if (confirm('Are you sure you want to approve this order?')) {
                        approveOrder(orderId);
                    }
                    break;
                    
                case 'reject-order':
                case 'reject':
                    if (confirm('Are you sure you want to reject this order?')) {
                        rejectOrder(orderId);
                    }
                    break;
                    
                case 'mark-in-transit':
                    if (confirm('Are you sure you want to mark this order as in transit?')) {
                        markInTransit(orderId);
                    }
                    break;
                    
                case 'mark-delivered':
                    if (confirm('Are you sure you want to mark this order as delivered?')) {
                        markDelivered(orderId);
                    }
                    break;
                    
                default:
                    break;
            }
        }

        // Your existing order functions
        function loadOrderDetails(orderId) {
            $('#orderDetailsContent').html(`
                <div class="text-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Loading order details...</p>
                </div>
            `);
            
            $('#orderDetailsModal').modal('show');

            $.ajax({
                url: '{{ route("admin.orders.show", ":id") }}'.replace(':id', orderId),
                type: 'GET',
                success: function(response) {
                    $('#orderDetailsContent').html(response.html);
                },
                error: function(xhr) {
                    $('#orderDetailsContent').html(`
                        <div class="alert alert-danger">
                            Error loading order details. Please try again.
                        </div>
                    `);
                }
            });
        }

        function approveOrder(orderId) {
            $.ajax({
                url: '{{ route("admin.orders.approve", ":id") }}'.replace(':id', orderId),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        dataTable.ajax.reload();
                        $('#orderDetailsModal').modal('hide');
                    }
                },
                error: function(xhr) {
                    alert('Error approving order!');
                }
            });
        }

        function rejectOrder(orderId) {
            $.ajax({
                url: '{{ route("admin.orders.reject", ":id") }}'.replace(':id', orderId),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        dataTable.ajax.reload();
                        $('#orderDetailsModal').modal('hide');
                    }
                },
                error: function(xhr) {
                    alert('Error rejecting order!');
                }
            });
        }

        function markInTransit(orderId) {
            $.ajax({
                url: '{{ route("admin.orders.mark-in-transit", ":id") }}'.replace(':id', orderId),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        dataTable.ajax.reload();
                        $('#orderDetailsModal').modal('hide');
                    }
                },
                error: function(xhr) {
                    alert('Error updating order status!');
                }
            });
        }

        function markDelivered(orderId) {
            $.ajax({
                url: '{{ route("admin.orders.mark-delivered", ":id") }}'.replace(':id', orderId),
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        dataTable.ajax.reload();
                        $('#orderDetailsModal').modal('hide');
                    }
                },
                error: function(xhr) {
                    alert('Error updating order status!');
                }
            });
        }
    </script>
    @endpush
</x-app-layout>