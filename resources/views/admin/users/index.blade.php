<x-app-layout>
    <x-slot name="header">
        <div class="geex-content__header">
            <div class="geex-content__header__content">
                <h2 class="geex-content__header__title">Users</h2>
                <p class="geex-content__header__subtitle">Manage and view all users</p>
            </div>
        </div>
    </x-slot>

    <div class="geex-content__section geex-content__form table-responsive">
        <table class="table-reviews-geex-1" id="users-table">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
    </div>       

    <!-- User Details Popup -->
    <div class="modal fade" id="userDetailsModal" tabindex="-1" aria-labelledby="userDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userDetailsModalLabel">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="userDetailsContent">
                    <!-- User details will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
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

        /* Role Badges */
        .role-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
            color: white;
            display: inline-block;
        }

        .bg-admin { background-color: #8b5cf6; }
        .bg-user { background-color: #3b82f6; }
        .bg-manager { background-color: #10b981; }
        .bg-customer { background-color: #f59e0b; }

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
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
   <script>
    // Enhanced dropdown initialization with better event handling
    let dropdownsInitialized = false;

    function initializeDropdowns() {
        // Only initialize once
        if (dropdownsInitialized) return;
        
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
        
        dropdownsInitialized = true;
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
        const actionType = $item.data('action');
        const userId = $item.data('id');
        
        if (!userId) return;
        
        switch (actionType) {
            case 'view-user-details':
                loadUserDetails(userId);
                break;
                
            case 'edit-user':
                // Placeholder for edit user functionality
                //alert('Edit user functionality would open here for user ID: ' + userId);
                break;
                
            case 'deactivate-user':
                if (confirm('Are you sure you want to deactivate this user?')) {
                    deactivateUser(userId);
                }
                break;
                
            case 'activate-user':
                if (confirm('Are you sure you want to activate this user?')) {
                    activateUser(userId);
                }
                break;
                
            default:
                // Handle other actions or do nothing
                break;
        }
    }

    // Enhanced DataTable initialization with dropdown support
    $(document).ready(function() {
        const table = $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("admin.users.index") }}',
                type: 'GET'
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { 
                    data: 'role', 
                    name: 'role',
                    render: function(data, type, row) {
                        return data; // HTML is already rendered from server
                    }
                },
                { 
                    data: 'status', 
                    name: 'status',
                    render: function(data, type, row) {
                        return data; // HTML is already rendered from server
                    }
                },
                { data: 'created_at', name: 'created_at' },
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
            drawCallback: function(settings) {
                // Reset initialization flag on redraw
                dropdownsInitialized = false;
                // Re-initialize dropdowns after table redraw
                setTimeout(() => {
                    initializeDropdowns();
                }, 100);
            }
        });
        
        // Initialize dropdowns on initial load
        initializeDropdowns();

        // Handle dropdown item clicks - use event delegation on document
        $(document).on('click', '.dropdown-item', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const $item = $(this);
            const $dropdown = $item.closest('.btn-group');
            
            // Close the dropdown after item click
            closeDropdown($dropdown);
            
            // Handle specific actions based on data attributes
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

        // REMOVED: Duplicate view-user-details handler
        // The functionality is now handled exclusively through handleDropdownAction
    });

    // Load user details in modal
    function loadUserDetails(userId) {
        console.log('Loading user details for ID:', userId); // Debug log
        
        $('#userDetailsContent').html(`
            <div class="text-center">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading user details...</p>
            </div>
        `);
        
        $('#userDetailsModal').modal('show');

        $.ajax({
            url: '{{ route("admin.users.show", ":id") }}'.replace(':id', userId),
            type: 'GET',
            success: function(response) {
                $('#userDetailsContent').html(response.html);
            },
            error: function(xhr) {
                $('#userDetailsContent').html(`
                    <div class="alert alert-danger">
                        Error loading user details. Please try again.
                    </div>
                `);
            }
        });
    }

    // Deactivate user function
    function deactivateUser(userId) {
        console.log('Deactivating user ID:', userId); // Debug log
        
        $.ajax({
            url: '{{ route("admin.users.deactivate", ":id") }}'.replace(':id', userId),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#users-table').DataTable().ajax.reload();
                    $('#userDetailsModal').modal('hide');
                }
            },
            error: function(xhr) {
                alert('Error deactivating user!');
            }
        });
    }

    // Activate user function
    function activateUser(userId) {
        console.log('Activating user ID:', userId); // Debug log
        
        $.ajax({
            url: '{{ route("admin.users.activate", ":id") }}'.replace(':id', userId),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    $('#users-table').DataTable().ajax.reload();
                    $('#userDetailsModal').modal('hide');
                }
            },
            error: function(xhr) {
                alert('Error activating user!');
            }
        });
    }
</script>
    @endpush
</x-app-layout>