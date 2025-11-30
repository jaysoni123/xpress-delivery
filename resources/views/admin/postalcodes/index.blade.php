<x-app-layout>
    <x-slot name="header">
        <div class="geex-content__header__content">
            <h2 class="geex-content__header__title">Postal Codes</h2>
            <p class="geex-content__header__subtitle">Manage Canadian 3-character postal codes</p>
        </div>
    </x-slot>

    <div class="geex-content__section geex-content__form">
        <!-- Add Postal Codes Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Add Postal Codes</h5>
                    </div>
                    <div class="card-body">
                        <form id="postalCodeForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label for="postal_codes" class="form-label">
                                            Enter Postal Codes (3 characters each)
                                        </label>
                                        <textarea 
                                            class="form-control" 
                                            id="postal_codes" 
                                            name="postal_codes" 
                                            rows="4" 
                                            placeholder="Enter postal codes separated by commas, spaces, or new lines. Example: ABC, XYZ, M5V"
                                            required
                                        ></textarea>
                                        <div class="form-text">
                                            Enter 3-character Canadian postal codes (letters only). Separate multiple codes with commas, spaces, or new lines.
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="d-flex align-items-end h-100">
                                        <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                            <i class="fas fa-plus me-2"></i>Add Postal Codes
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Existing Postal Codes Section - Full Width -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Existing Postal Codes</h5>
                        <span class="badge bg-secondary" id="postalCodeCount">0 codes</span>
                    </div>
                    <div class="card-body">
                        <div id="postalCodesList" class="d-flex flex-wrap gap-2 min-height-100">
                            <!-- Postal codes will be loaded here -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .postal-code-badge {
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
            transition: all 0.3s ease;
        }
        .postal-code-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        .select2-container--default .select2-selection--multiple {
            border: 1px solid #ced4da;
            min-height: 100px;
        }
        .min-height-100 {
            min-height: 100px;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }
        .btn-close-custom {
            padding: 0.25rem;
            margin-left: 0.5rem;
            opacity: 0.7;
            transition: opacity 0.3s ease;
        }
        .btn-close-custom:hover {
            opacity: 1;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Define routes
            const routes = {
                store: '{{ route("admin.postal_codes.store") }}',
                index: '{{ route("admin.postal_codes.index") }}',
                destroy: (code) => '{{ route("admin.postal_codes.destroy", ":code") }}'.replace(':code', code),
                list: '{{ route("admin.postal_codes.list") }}'
            };

            // Initialize Select2
            $('#postalCodeSelect').select2({
                placeholder: 'Search or select postal codes',
                allowClear: true,
                ajax: {
                    url: routes.list,
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term,
                            page: params.page
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results
                        };
                    },
                    cache: true
                },
                tags: false,
                maximumSelectionLength: 10
            });

            // Load existing postal codes
            loadPostalCodes();

            // Handle form submission
            $('#postalCodeForm').on('submit', function(e) {
                e.preventDefault();
                const submitBtn = $('#submitBtn');
                const originalText = submitBtn.html();

                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status"></span> Adding...'
                );

                $.ajax({
                    type: 'POST',
                    url: routes.store,
                    data: $(this).serialize(),
                    success: function(response) {
                        // Clear the form
                        $('#postal_codes').val('');
                        
                        // Show messages
                        if (response.success) {
                            showAlert(response.success, 'success');
                        }
                        if (response.warning) {
                            showAlert(response.warning, 'warning');
                        }
                        if (response.error) {
                            showAlert(response.error, 'error');
                        }
                        
                        // Reload the postal codes list
                        loadPostalCodes();
                        
                        // Refresh Select2
                        $('#postalCodeSelect').val(null).trigger('change');
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'An error occurred while adding postal codes.';
                        showAlert(message, 'error');
                    },
                    complete: function() {
                        submitBtn.prop('disabled', false).html('<i class="fas fa-plus me-2"></i>Add Postal Codes');
                    }
                });
            });

            // Function to load existing postal codes
            function loadPostalCodes() {
                $.get('{{ route("admin.postal_codes.index") }}', function(codes) {
                    const container = $('#postalCodesList');
                    const countBadge = $('#postalCodeCount');
                    container.empty();

                    if (codes.length === 0) {
                        container.html(`
                            <div class="text-center text-muted w-100 py-4">
                                <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                <p class="mb-0">No postal codes added yet.</p>
                                <small>Add your first postal code using the form above.</small>
                            </div>
                        `);
                        countBadge.text('0 codes');
                        return;
                    }

                    countBadge.text(codes.length + ' codes');

                    codes.forEach(function(code) {
                        const badge = $(`
                            <span class="badge postal-code-badge bg-primary position-relative">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                ${code}
                                <button type="button" class="btn-close btn-close-white btn-close-custom" onclick="deletePostalCode('${code}')">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </span>
                        `);
                        container.append(badge);
                    });
                });
            }

            // Function to show alerts
            window.showAlert = function(message, type) {
                const alertClass = {
                    'success': 'alert-success',
                    'error': 'alert-danger',
                    'warning': 'alert-warning'
                }[type] || 'alert-info';

                const icon = {
                    'success': 'fa-check-circle',
                    'error': 'fa-exclamation-circle',
                    'warning': 'fa-exclamation-triangle'
                }[type] || 'fa-info-circle';

                const alert = $(`
                    <div class="alert ${alertClass} alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="fas ${icon} me-2"></i>
                        <div>${message}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                `);

                $('.geex-content__section').prepend(alert);

                setTimeout(() => {
                    alert.alert('close');
                }, 5000);
            };

            // Function to delete postal code
            window.deletePostalCode = function(code) {
                if (confirm(`Are you sure you want to delete postal code "${code}"?`)) {
                    $.ajax({
                        type: 'DELETE',
                        url: routes.destroy(code),
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            showAlert(response.success, 'success');
                            loadPostalCodes();
                            $('#postalCodeSelect').val(null).trigger('change');
                        },
                        error: function(xhr) {
                            const message = xhr.responseJSON?.error || 'Error deleting postal code.';
                            showAlert(message, 'error');
                        }
                    });
                }
            };
        });
    </script>
    @endpush
</x-app-layout>