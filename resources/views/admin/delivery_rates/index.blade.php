<x-app-layout>
    <x-slot name="header">
        <div class="geex-content__header__content">
            <h2 class="geex-content__header__title">Delivery Rates</h2>
            <p class="geex-content__header__subtitle">Manage and view all Delivery Rates</p>
        </div>
    </x-slot>

    <div class="geex-content__section geex-content__form table-responsive">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#deliveryRateModal" data-mode="create">
                + Add Rate
            </button>
        </div>

            <table id="delivery-rates-table" class="table-reviews-geex-1" >
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Weight (lb)</th>
                        <th>Service Type</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    <!-- Single Modal for Create/Edit/View -->
    <div class="modal fade" id="deliveryRateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New Delivery Rate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deliveryRateForm">
                    @csrf
                    <div id="formMethod"></div>
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="weight_category" class="form-label">Weight (lb) *</label>
                                <input type="text" class="form-control" id="weight_category" name="weight_category" 
                                       placeholder="e.g., less than 5lb, 5-10lb, etc." required>
                                <div class="form-text">Enter weight category in pounds (lb)</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="service_type" class="form-label">Service Type *</label>
                                <select class="form-control" id="service_type" name="service_type" required>
                                    <option value="">Select Service Type</option>
                                    @foreach($serviceTypes as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price ($) *</label>
                                <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="modalSubmitBtn">Save Delivery Rate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script type="text/javascript">
        // Define base rates in JavaScript directly
        const baseRates = {
            'less than 5lb': {
                'Same Day Delivery': { price: '16.95' },
                'Next Day Delivery': { price: '10.17' }
            },
            'less than 10lb': {
                'Same Day Delivery': { price: '21.47' },
                'Next Day Delivery': { price: '16.95' }
            },
            '5-10lb': {
                'Same Day Delivery': { price: '18.95' },
                'Next Day Delivery': { price: '12.50' }
            },
            '10-15lb': {
                'Same Day Delivery': { price: '25.00' },
                'Next Day Delivery': { price: '18.00' }
            },
            '15-20lb': {
                'Same Day Delivery': { price: '32.00' },
                'Next Day Delivery': { price: '24.00' }
            },
            '20-25lb': {
                'Same Day Delivery': { price: '38.50' },
                'Next Day Delivery': { price: '29.00' }
            }
        };

        // Define routes in JavaScript
        const routes = {
            store: '{{ route("admin.delivery_rates.store") }}',
            update: (id) => '{{ route("admin.delivery_rates.update", ":id") }}'.replace(':id', id),
            show: (id) => '{{ route("admin.delivery_rates.show", ":id") }}'.replace(':id', id),
            destroy: (id) => '{{ route("admin.delivery_rates.destroy", ":id") }}'.replace(':id', id),
            list: '{{ route("admin.delivery_rates.list") }}'
        };

        let currentMode = 'create';
        let dataTable;
        let currentRateId = null;

        $(document).ready(function() {
            initializeDataTable();
            initializeEventHandlers();
        });

        function initializeDataTable() {
            dataTable = $('#delivery-rates-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: routes.list,
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'weight_category' },
                    { data: 'service_type' },
                    { data: 'price' },
                    { data: 'action', orderable: false, searchable: false, className: 'text-center' },
                ],
                order: [[0, 'desc']],
                responsive: true,
                pageLength: 10,
            });
        }

        function initializeEventHandlers() {
            // Modal mode handler
            $('#deliveryRateModal').on('show.bs.modal', function(e) {
                const button = $(e.relatedTarget);
                currentMode = button.data('mode') || 'create';
                currentRateId = button.data('id');
                
                setupModal(currentMode, currentRateId);
            });

            // Reset form when modal is hidden
            $('#deliveryRateModal').on('hidden.bs.modal', function() {
                currentRateId = null;
            });

            // Form submission
            $('#deliveryRateForm').on('submit', handleFormSubmit);

            // Auto-fill rates
            $('#weight_category, #service_type').change(autoFillRates);
        }

        function setupModal(mode, id = null) {
            const modal = $('#deliveryRateModal');
            const form = $('#deliveryRateForm');
            
            form[0].reset();
            $('#formMethod').empty();
            form.find('input, select').prop('disabled', false);
            $('#modalSubmitBtn').show();

            switch(mode) {
                case 'create':
                    modal.find('.modal-title').text('Add New Delivery Rate');
                    modal.find('#modalSubmitBtn').text('Save Delivery Rate');
                    form.attr('action', routes.store);
                    break;
                    
                case 'edit':
                    modal.find('.modal-title').text('Edit Delivery Rate');
                    modal.find('#modalSubmitBtn').text('Update Delivery Rate');
                    form.attr('action', routes.update(id));
                    $('#formMethod').html('<input type="hidden" name="_method" value="PUT">');
                    loadRateData(id);
                    break;
                    
                case 'view':
                    modal.find('.modal-title').text('View Delivery Rate');
                    modal.find('#modalSubmitBtn').hide();
                    form.find('input, select').prop('disabled', true);
                    loadRateData(id);
                    break;
            }
        }

        function loadRateData(id) {
            $.get(routes.show(id))
                .done(function(data) {
                    $('#weight_category').val(data.weight_category);
                    $('#service_type').val(data.service_type);
                    $('#price').val(data.price);
                })
                .fail(function(xhr) {
                    const message = xhr.responseJSON?.message || 'Error loading rate data';
                    showAlert(message, 'error');
                    $('#deliveryRateModal').modal('hide');
                });
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            const form = $(this);
            const url = form.attr('action');
            const method = form.find('input[name="_method"]').val() || 'POST';
            const submitBtn = $('#modalSubmitBtn');

            // Disable submit button to prevent double submission
            submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status"></span> Loading...');

            $.ajax({
                type: method,
                url: url,
                data: form.serialize(),
                success: function(response) {
                    $('#deliveryRateModal').modal('hide');
                    dataTable.ajax.reload();
                    showAlert(response.success, 'success');
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'An error occurred while processing your request';
                    showAlert(message, 'error');
                    
                    // Show validation errors if any
                    if (xhr.responseJSON?.errors) {
                        const errors = xhr.responseJSON.errors;
                        for (const field in errors) {
                            showAlert(errors[field][0], 'error');
                        }
                    }
                },
                complete: function() {
                    // Re-enable submit button
                    submitBtn.prop('disabled', false).text(
                        currentMode === 'create' ? 'Save Delivery Rate' : 'Update Delivery Rate'
                    );
                }
            });
        }

        function autoFillRates() {
            const weightCategory = $('#weight_category').val();
            const serviceType = $('#service_type').val();
            
            if (weightCategory && serviceType && baseRates[weightCategory] && baseRates[weightCategory][serviceType]) {
                const rate = baseRates[weightCategory][serviceType];
                $('#price').val(rate.price);
            }
        }

        function deleteRate(id) {
            if (confirm('Are you sure you want to delete this delivery rate?')) {
                $.ajax({
                    type: 'DELETE',
                    url: routes.destroy(id),
                    data: { 
                        _token: '{{ csrf_token() }}' 
                    },
                    success: function(response) {
                        dataTable.ajax.reload();
                        showAlert(response.success, 'success');
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Error deleting delivery rate';
                        showAlert(message, 'error');
                    }
                });
            }
        }

        function showAlert(message, type) {
            const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            const alert = $(`<div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`);
            
            $('.geex-content__section').prepend(alert);
            
            // Auto remove alert after 5 seconds
            setTimeout(() => {
                alert.alert('close');
            }, 5000);
        }
    </script>
    @endpush
</x-app-layout>