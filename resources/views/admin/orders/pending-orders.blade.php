<x-app-layout>
    <x-slot name="header">
        <div class="geex-content__header__content">
            <h2 class="geex-content__header__title">Orders</h2>
            <p class="geex-content__header__subtitle">Manage and view all orders</p>
        </div>
    </x-slot>

    <div class="geex-content__section geex-content__form table-responsive">
        <!-- Bulk Actions Section -->
        <div class="bulk-actions-container mb-3" style="display: none;">
            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                <span class="selected-count fw-bold text-primary" id="selectedCount">0 orders selected</span>
                <div class="btn-group">
                    <button type="button" class="btn btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        Update Status
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item bulk-status-update" href="#" data-status="pending">Pending</a></li>
                        <li><a class="dropdown-item bulk-status-update" href="#" data-status="processing">Processing</a></li>
                        <li><a class="dropdown-item bulk-status-update" href="#" data-status="in_transit">In Transit</a></li>
                        <li><a class="dropdown-item bulk-status-update" href="#" data-status="delivered">Delivered</a></li>
                        <li><a class="dropdown-item bulk-status-update" href="#" data-status="cancelled">Cancelled</a></li>
                    </ul>
                </div>
                <button class="btn btn-outline-secondary" id="clearSelection">Clear Selection</button>
            </div>
        </div>
        
        <table class="table-reviews-geex-1" id="orders-table">
            <thead>
                <tr>
                    <th>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                        </div>
                    </th>
                    <th>Order Number</th>
                    <th>Customer</th>
                    <th>Service Type</th>
                    <th>Status</th>
                    <th>Payment Status</th>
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
        /* Bulk Actions Styles */
        .bulk-actions-container {
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }
        
        .bulk-actions-container.show {
            display: block !important;
        }
        
        .selected-count {
            font-size: 1rem;
        }
        
        /* Checkbox Styles */
        .form-check-input {
            cursor: pointer;
        }
        
        .order-checkbox {
            width: 18px;
            height: 18px;
        }
        
        /* Dropdown Styles */
        .btn-group {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            z-index: 1000;
            display: none;
            float: left;
            min-width: 160px;
            padding: 8px 0;
            margin: 2px 0 0;
            font-size: 14px;
            text-align: left;
            list-style: none;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.2s ease-in-out;
        }

        .show .dropdown-menu {
            display: block;
            animation: dropdownFadeIn 0.2s ease-in-out;
        }

        .dropdown-item {
            display: block;
            width: 100%;
            padding: 8px 16px;
            clear: both;
            font-weight: 400;
            color: #333;
            text-align: inherit;
            text-decoration: none;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #16181b;
            text-decoration: none;
        }

        .dropdown-item:focus {
            background-color: #007bff;
            color: white;
            outline: none;
        }

        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        .dropdown-divider {
            height: 1px;
            margin: 8px 0;
            overflow: hidden;
            background-color: #e9ecef;
        }

        /* Button Styles */
        .btn {
            display: inline-block;
            font-weight: 500;
            text-align: center;
            white-space: nowrap;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 8px 16px;
            font-size: 14px;
            line-height: 1.5;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-primary {
            color: #fff;
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        .btn-success {
            color: #fff;
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        .btn-danger {
            color: #fff;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }

        .btn-info {
            color: #fff;
            background-color: #17a2b8;
            border-color: #17a2b8;
        }

        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
        }

        /* Dropdown Toggle with Caret */
        .dropdown-toggle::after {
            display: inline-block;
            margin-left: 8px;
            vertical-align: middle;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
        }

        /* Animation */
        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: white;
            display: inline-block;
        }

        .bg-warning { background-color: #f59e0b; }
        .bg-success { background-color: #10b981; }
        .bg-info { background-color: #06b6d4; }
        .bg-primary { background-color: #3b82f6; }
        .bg-danger { background-color: #ef4444; }
        .bg-secondary { background-color: #6b7280; }

        /* DataTables Customization */
        table.dataTable {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        .dataTables_wrapper {
            position: relative;
        }

        /* Action Column Styles */
        .text-center {
            text-align: center !important;
        }

        /* Ensure dropdowns appear above DataTables */
        .dataTables_wrapper .btn-group {
            z-index: 1;
        }

        .dataTables_wrapper .dropdown-menu {
            z-index: 1000;
        }

        /* Hover effects for table rows */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.075);
        }
        
        /* Selected row styling */
        .selected-row {
            background-color: rgba(0, 123, 255, 0.1) !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dropdown-menu {
                position: fixed;
                top: auto !important;
                left: 50% !important;
                transform: translateX(-50%);
                width: 200px;
            }
            
            .btn-group {
                display: flex;
                justify-content: center;
            }
            
            .bulk-actions-container .d-flex {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px !important;
            }
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Store selected order IDs
        let selectedOrders = new Set();
        
        // Enhanced dropdown initialization with better event handling
        function initializeDropdowns() {
            // Remove any existing event handlers to prevent duplicates
            $('.dropdown-toggle').off('click.dropdown');
            
            // Initialize dropdown toggle functionality
            $('.dropdown-toggle').on('click.dropdown', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const $toggle = $(this);
                const $dropdown = $toggle.closest('.btn-group');
                const $menu = $dropdown.find('.dropdown-menu');
                const isCurrentlyOpen = $dropdown.hasClass('show');
                
                // Close all other dropdowns first
                closeAllDropdowns();
                
                // Toggle current dropdown if it wasn't already open
                if (!isCurrentlyOpen) {
                    $dropdown.addClass('show');
                    $menu.addClass('show');
                    
                    // Position the dropdown menu properly
                    positionDropdown($dropdown, $menu);
                }
                
                // Prevent the click from propagating to document
                return false;
            });
            
            // Handle dropdown item clicks
            $(document).on('click', '.dropdown-item', function(e) {
                e.preventDefault();

                const $item = $(this);
                const $dropdown = $item.closest('.btn-group');
                
                // Close the dropdown after item click
                closeDropdown($dropdown);
                
                // Handle specific actions based on data attributes or classes
                handleDropdownAction($item);
            });
            
            // Close dropdowns when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.btn-group').length) {
                    closeAllDropdowns();
                }
            });
            
            // Close dropdowns on escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeAllDropdowns();
                }
            });
            
            // Handle window resize
            $(window).on('resize', function() {
                // Reposition any open dropdowns
                $('.btn-group.show').each(function() {
                    const $dropdown = $(this);
                    const $menu = $dropdown.find('.dropdown-menu');
                    positionDropdown($dropdown, $menu);
                });
            });
        }

        // Close specific dropdown
        function closeDropdown($dropdown) {
            $dropdown.removeClass('show');
            $dropdown.find('.dropdown-menu').removeClass('show');
        }

        // Close all dropdowns
        function closeAllDropdowns() {
            $('.btn-group').removeClass('show');
            $('.dropdown-menu').removeClass('show');
        }

        // Position dropdown menu properly
        function positionDropdown($dropdown, $menu) {
            const dropdownRect = $dropdown[0].getBoundingClientRect();
            const menuRect = $menu[0].getBoundingClientRect();
            const viewportHeight = window.innerHeight;
            
            // Check if dropdown would overflow the bottom of the viewport
            if (dropdownRect.bottom + menuRect.height > viewportHeight - 10) {
                // Position above the button
                $menu.css({
                    'top': 'auto',
                    'bottom': '100%',
                    'transform-origin': 'center bottom'
                });
            } else {
                // Position below the button (default)
                $menu.css({
                    'top': '100%',
                    'bottom': 'auto',
                    'transform-origin': 'center top'
                });
            }
        }

        // Handle specific dropdown actions
        function handleDropdownAction($item) {
            const actionType = $item.data('action') || $item.attr('class').match(/(view|approve|reject|mark)-/)?.[0];

            console.log(actionType)
            const orderId = $item.data('id');
            
            if (!orderId) return;
            
            switch (actionType) {
                case 'view-order-details':
                case 'view':
                    loadOrderDetails(orderId);
                    break;
                    
                case 'approve-order':
                    if (confirm('Are you sure you want to approve this order?')) {
                        approveOrder(orderId);
                    }
                    break;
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
                    // Handle other actions or do nothing
                    break;
            }
        }

        // Bulk Actions Functions
        function toggleBulkActions() {
            const bulkActionsContainer = $('.bulk-actions-container');
            if (selectedOrders.size > 0) {
                bulkActionsContainer.show();
                $('#selectedCount').text(`${selectedOrders.size} order${selectedOrders.size > 1 ? 's' : ''} selected`);
            } else {
                bulkActionsContainer.hide();
            }
        }

        function toggleOrderSelection(orderId, isChecked) {
            if (isChecked) {
                selectedOrders.add(orderId);
                $(`tr[data-order-id="${orderId}"]`).addClass('selected-row');
            } else {
                selectedOrders.delete(orderId);
                $(`tr[data-order-id="${orderId}"]`).removeClass('selected-row');
            }
            
            updateSelectAllCheckbox();
            toggleBulkActions();
        }

       function selectAllOrders(isChecked) {
            selectedOrders.clear();
            
            if (isChecked) {
                $('#orders-table tbody tr').each(function() {
                    const orderId = $(this).data('order-id');
                    selectedOrders.add(orderId);
                    $(this).addClass('selected-row');
                    $(this).find('.order-checkbox').prop('checked', true);
                });
            } else {
                $('#orders-table tbody tr').each(function() {
                    $(this).removeClass('selected-row');
                    $(this).find('.order-checkbox').prop('checked', false);
                });
            }
            
            toggleBulkActions();
        }
        
        // Handle individual checkbox click
        jQuery(document).on('click', '.form-check-input.order-checkbox', function() {
            const row = $(this).closest('tr');
            const orderId = row.data('order-id');
        
            if ($(this).is(':checked')) {
                // Add to selectedOrders
                selectedOrders.add(orderId);
                row.addClass('selected-row');
            } else {
                // Remove from selectedOrders
                selectedOrders.delete(orderId);
                row.removeClass('selected-row');
            }
        
            toggleBulkActions();
        });

        
        function bulkUpdateStatus(status) {
            if (selectedOrders.size === 0) {
                alert('Please select at least one order to update.');
                return;
            }
            
            const orderIds = Array.from(selectedOrders);
            const statusText = status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
            
            if (confirm(`Are you sure you want to update ${orderIds.length} order${orderIds.length > 1 ? 's' : ''} to "${statusText}"?`)) {
                // Show loading state
                const bulkActionsContainer = $('.bulk-actions-container');
                bulkActionsContainer.addClass('updating');
                
                $.ajax({
                    url: '{{ route("admin.orders.bulk-update-status") }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        order_ids: orderIds,
                        status: status
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            // Clear selection and reload table
                            selectedOrders.clear();
                            toggleBulkActions();
                            $('#orders-table').DataTable().ajax.reload();
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Error updating orders! Please try again.');
                    },
                    complete: function() {
                        bulkActionsContainer.removeClass('updating');
                    }
                });
            }
        }

        // Enhanced DataTable initialization with dropdown support
        $(document).ready(function() {
            const table = $('#orders-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route("admin.orders.pendding") }}',
                    type: 'GET'
                },
                columns: [
                    { 
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        render: function(data, type, row) {
                            return `<div class="form-check">
                                <input class="form-check-input order-checkbox" type="checkbox" value="${row.id}">
                            </div>`;
                        }
                    },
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
                        data: 'action', 
                        name: 'action', 
                        orderable: false, 
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                order: [[1, 'desc']], // Order by order_number (second column)
                responsive: true,
                createdRow: function(row, data, dataIndex) {
                    // Add data attribute for order ID
                    $(row).attr('data-order-id', data.id);
                },
                drawCallback: function(settings) {
                    // Reset selection on table redraw
                    selectedOrders.clear();
                    toggleBulkActions();
                    updateSelectAllCheckbox();
                    
                    setTimeout(() => {
                        initializeDropdowns();
                    }, 100);
                },
                initComplete: function() {
                    initializeDropdowns();

                    // ✅ Add "Generate PDF" button before the search bar
                    let buttonHtml = `
                        <a href="{{ route('admin.generate-pdf') }}" class="btn btn-danger btn-sm me-2" target="_blank" id="generate-pdf-btn"><i class="fa fa-file-pdf"></i> Generate PDF</a>`;
                    $('#orders-table_filter').prepend(buttonHtml);
                }
            });

            // Initialize dropdowns on page load
            initializeDropdowns();

            // Event handlers for bulk actions
            $(document).on('change', '.order-checkbox', function() {
                const orderId = $(this).val();
                const isChecked = $(this).is(':checked');
                toggleOrderSelection(orderId, isChecked);
            });

            $(document).on('change', '#selectAll', function() {
                const isChecked = $(this).is(':checked');
                selectAllOrders(isChecked);
            });

            $(document).on('click', '#clearSelection', function() {
                selectedOrders.clear();
                $('.order-checkbox').prop('checked', false);
                $('tr').removeClass('selected-row');
                toggleBulkActions();
                updateSelectAllCheckbox();
            });

            $(document).on('click', '.bulk-status-update', function(e) {
                e.preventDefault();
                const status = $(this).data('status');
                bulkUpdateStatus(status);
            });

            $(document).on('click', '.view-order-details', function(e) {
                e.preventDefault();
                var orderId = $(this).data('id');
                loadOrderDetails(orderId);
            });
        });

        // Your existing order functions (keep these)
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
                        $('#orders-table').DataTable().ajax.reload();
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
                        $('#orders-table').DataTable().ajax.reload();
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
                        $('#orders-table').DataTable().ajax.reload();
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
                        $('#orders-table').DataTable().ajax.reload();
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