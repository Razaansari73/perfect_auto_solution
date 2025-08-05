<?php $this->load->view('templates/header', isset($data) ? $data : []); ?>

<!-- Flash Message -->
<div id="flash-message"></div>

<!-- Add New Vehicle (collapsible, styled as your design) -->
<div class="bg-white shadow rounded mb-6">
    <button type="button" class="w-full flex items-center px-4 py-3 text-lg font-semibold text-left focus:outline-none" onclick="$('#add-vehicle-form').slideToggle()">
        <i class="fa fa-plus mr-2"></i> Add New Vehicle
    </button>
    <form id="add-vehicle-form" class="px-4 pb-4 mt-8 space-y-6 hidden" autocomplete="off">
        <div class="space-y-4 md:grid md:grid-cols-3 md:gap-4 md:space-y-0">
            <div>
                <label for="vehicle_type" class="block text-sm font-medium text-gray-700">Vehicle Type</label>
                <select id="vehicle_type" name="vehicle_type" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    <option value="">Select type</option>
                    <option value="Car">Car</option>
                    <option value="Bike">Bike</option>
                    <option value="Auto" selected>Auto</option>
                </select>
            </div>
            <div>
                <label for="vehicle_number" class="block text-sm font-medium text-gray-700">Vehicle Number</label>
                <input id="vehicle_number" name="vehicle_number" type="text" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="e.g. GJ01AB1234">
            </div>
            <div>
                <label for="customer_name" class="block text-sm font-medium text-gray-700">Customer Name</label>
                <input id="customer_name" name="customer_name" type="text" 
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="Enter customer name">
            </div>
            <div>
                <label for="mobile_number" class="block text-sm font-medium text-gray-700">Mobile Number</label>
                <input id="mobile_number" name="mobile_number" type="text"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="Enter mobile number">
            </div>
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">Amount</label>
                <input id="amount" name="amount" type="number" step="0.01" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    placeholder="Enter amount">
            </div>
                         <div>
                 <label for="payment_status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                 <select id="payment_status" name="payment_status" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                     <option value="Paid" selected>Paid</option>
                     <option value="Unpaid">Unpaid</option>
                 </select>
             </div>
            <div>
                <label for="entry_date" class="block text-sm font-medium text-gray-700">Entry Date</label>
                <input id="entry_date" name="entry_date" type="date" required
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    value="<?= date('Y-m-d') ?>">
            </div>
                         <div class="md:col-span-2 flex items-end">
                 <button type="submit"
                     class="group relative w-auto px-6 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                     <i class="fas fa-plus mr-2"></i>
                     Add Vehicle
                 </button>
             </div>
        </div>
    </form>
</div>

<!-- Vehicle Table -->
<div class="bg-white shadow rounded-lg overflow-x-auto mt-8">
    <div class="p-6">
        <table class="min-w-full divide-y divide-gray-200" id="vehicles-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Number</th>
                <th>Customer</th>
                <th>Mobile</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
                 <tbody id="vehicles-tbody">
             <?php 
             foreach ($vehicles as $vehicle): ?>
                 <tr>
                     <td><?= $vehicle['id'] ?></td>
                    <td><?= htmlspecialchars($vehicle['vehicle_type']) ?></td>
                    <td><strong><?= htmlspecialchars($vehicle['vehicle_number']) ?></strong></td>
                    <td><?= htmlspecialchars($vehicle['customer_name']) ?></td>
                    <td><?= htmlspecialchars($vehicle['mobile_number']) ?></td>
                    <td><strong>₹<?= number_format($vehicle['amount'], 2) ?></strong></td>
                    <td>
                        <?php 
                        $status = $vehicle['payment_status'] ?? '';
                        if (!empty($status) && in_array($status, ['Paid', 'Unpaid'])): ?>
                            <span class="status-badge <?= $status == 'Paid' ? 'status-paid' : 'status-unpaid' ?>">
                                <?= htmlspecialchars($status) ?>
                            </span>
                        <?php else: ?>
                            <span class="status-badge status-pending">
                                Pending
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><?= date('d/m/Y', strtotime($vehicle['entry_date'])) ?></td>
                    <td>
                        <button class="action-btn edit btn-edit" data-id="<?= $vehicle['id'] ?>" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete btn-delete" data-id="<?= $vehicle['id'] ?>" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<!-- DataTables CSS/JS -->
<link rel="stylesheet" href="<?= $this->config->item('assets_url') ?>jquery.dataTables.min.css">
<style>
/* Custom DataTables Styling */
.dataTables_wrapper .dataTables_length {
    margin-bottom: 20px;
    padding-top: 20px;
}

.dataTables_wrapper .dataTables_filter {
    margin-bottom: 20px;
    padding-top: 20px;
}

.dataTables_wrapper .dataTables_info {
    margin-top: 20px;
    padding-bottom: 10px;
}

.dataTables_wrapper .dataTables_paginate {
    margin-top: 20px;
    padding-bottom: 10px;
}

/* Table header alignment */
#vehicles-table thead th {
    text-align: left;
    vertical-align: middle;
    font-weight: 600;
    color: #374151;
    background-color: #f9fafb;
    border-bottom: 2px solid #e5e7eb;
    padding: 12px 16px;
}

/* Specific header alignments to match data cells */
#vehicles-table thead th:nth-child(1) { /* ID column header */
    text-align: right;
}

#vehicles-table thead th:nth-child(6) { /* Amount column header */
    text-align: right;
}

#vehicles-table thead th:nth-child(7) { /* Status column header */
    text-align: center;
}

#vehicles-table thead th:nth-child(8) { /* Date column header */
    text-align: center;
}

#vehicles-table thead th:nth-child(9) { /* Actions column header */
    text-align: center;
}

/* Table body alignment */
#vehicles-table tbody td {
    text-align: left;
    vertical-align: middle;
    padding: 12px 16px;
    border-bottom: 1px solid #f3f4f6;
}

/* Specific column alignments */
#vehicles-table tbody td:nth-child(1) { /* ID column */
    text-align: right;
}

#vehicles-table tbody td:nth-child(6) { /* Amount column */
    text-align: right;
}

#vehicles-table tbody td:nth-child(7) { /* Status column */
    text-align: center;
}

#vehicles-table tbody td:nth-child(8) { /* Date column */
    text-align: center;
}

#vehicles-table tbody td:nth-child(9) { /* Actions column */
    text-align: center;
}

/* Status badges */
.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 9999px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.status-paid {
    background-color: #d1fae5;
    color: #065f46;
}

.status-unpaid {
    background-color: #fee2e2;
    color: #991b1b;
}

.status-pending {
    background-color: #f3f4f6;
    color: #374151;
}

/* Action buttons */
.action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    transition: all 0.2s;
    margin: 0 2px;
}

.action-btn:hover {
    transform: translateY(-1px);
}

.action-btn.edit {
    color: #2563eb;
    background-color: #eff6ff;
}

.action-btn.edit:hover {
    color: #1d4ed8;
    background-color: #dbeafe;
}

.action-btn.delete {
    color: #dc2626;
    background-color: #fef2f2;
}

.action-btn.delete:hover {
    color: #b91c1c;
    background-color: #fee2e2;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        text-align: left;
        margin-bottom: 15px;
    }
    
    #vehicles-table {
        font-size: 14px;
    }
    
    #vehicles-table thead th,
    #vehicles-table tbody td {
        padding: 8px 12px;
    }
}
</style>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= $this->config->item('assets_url') ?>jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#vehicles-table').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 10,
        order: [[0, 'desc']], // Sort by ID column (first column) in descending order
        language: {
            lengthMenu: "Show _MENU_ entries",
            search: "Search:",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        dom: '<"top"lf>rt<"bottom"ip><"clear">',
        initComplete: function() {
            // Add custom styling after DataTables is initialized
            $('.dataTables_wrapper').addClass('mt-4');
        }
    });

    // Add vehicle form submit (AJAX)
    $('#add-vehicle-form').on('submit', function(e) {
        e.preventDefault();
        $.post('<?= base_url('vehicles/ajax_add') ?>', $(this).serialize(), function(res) {
            if (res.success) {
                $('#flash-message').html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                $('#add-vehicle-form')[0].reset();
                location.reload(); // Reload to update table
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
            }
        }, 'json');
    });

    // AJAX Edit: Submit form
    $('#edit-vehicle-form').on('submit', function(e) {
        e.preventDefault();
        $.post('<?= base_url('vehicles/ajax_update') ?>', $(this).serialize(), function(res) {
            if (res.success) {
                $('#flash-message').html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                $('#edit-modal').hide();
                location.reload();
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
            }
        }, 'json');
    });

    // Initial collapse state
    $('#add-vehicle-form').hide();
    
    // Delete confirmation functionality
    $('#confirm-delete-btn').on('click', function() {
        var id = $('#delete-vehicle-id').val();
        var $modal = $('#delete-modal');
        var $btn = $(this);
        
        // Disable button and show loading state
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Deleting...');
        
        $.post('<?= base_url('vehicles/ajax_delete') ?>', {id: id}, function(res) {
            if (res.success) {
                $('#flash-message').html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                $modal.hide();
                location.reload();
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                $modal.hide();
            }
        }, 'json').fail(function() {
            $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">An error occurred while deleting the vehicle.</div>');
            $modal.hide();
        }).always(function() {
            // Re-enable button
            $btn.prop('disabled', false).html('<i class="fas fa-trash-alt mr-1"></i> Delete');
        });
    });
    
    // Close modals when clicking outside
    $(window).on('click', function(e) {
        if ($(e.target).hasClass('fixed')) {
            $('.fixed').hide();
        }
    });
});

// Event handlers for edit and delete buttons - MUST be outside document.ready
$(document).on('click', '.btn-edit', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var id = $(this).data('id');
    console.log('Edit clicked for ID:', id);
    
    $.get('<?= base_url('vehicles/ajax_get_vehicle') ?>', {id: id}, function(res) {
        if (res.success) {
            $('#edit-id').val(res.vehicle.id);
            $('#edit-vehicle_type').val(res.vehicle.vehicle_type);
            $('#edit-vehicle_number').val(res.vehicle.vehicle_number);
            $('#edit-customer_name').val(res.vehicle.customer_name);
            $('#edit-mobile_number').val(res.vehicle.mobile_number);
            $('#edit-amount').val(res.vehicle.amount);
            $('#edit-payment_status').val(res.vehicle.payment_status);
            $('#edit-entry_date').val(res.vehicle.entry_date);
            $('#edit-modal').show();
            console.log('Edit modal should be visible now');
        } else {
            alert(res.message);
        }
    }, 'json').fail(function() {
        alert('Error loading vehicle data');
    });
});

$(document).on('click', '.btn-delete', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var id = $(this).data('id');
    var vehicleNumber = $(this).closest('tr').find('td:nth-child(3)').text().trim();
    console.log('Delete clicked for ID:', id, 'Vehicle:', vehicleNumber);
    
    $('#delete-vehicle-id').val(id);
    $('#delete-vehicle-number').text(vehicleNumber);
    $('#delete-modal').show();
    console.log('Delete modal should be visible now');
});
</script>

<!-- Edit Vehicle Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative mx-4">
        <button class="absolute top-2 right-2 text-gray-500 hover:text-gray-700" onclick="$('#edit-modal').hide()">
            <i class="fa fa-times"></i>
        </button>
        <h2 class="text-xl font-bold mb-4">Edit Vehicle</h2>
        <form id="edit-vehicle-form" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="hidden" name="id" id="edit-id">
            <div>
                <label class="block text-sm font-medium mb-1">Vehicle Type</label>
                <select name="vehicle_type" id="edit-vehicle_type" class="w-full border rounded px-2 py-2" required>
                    <option value="Car">Car</option>
                    <option value="Bike">Bike</option>
                    <option value="Auto">Auto</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Vehicle Number</label>
                <input type="text" name="vehicle_number" id="edit-vehicle_number" class="w-full border rounded px-2 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Customer Name</label>
                <input type="text" name="customer_name" id="edit-customer_name" class="w-full border rounded px-2 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Mobile Number</label>
                <input type="text" name="mobile_number" id="edit-mobile_number" class="w-full border rounded px-2 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Amount</label>
                <input type="number" name="amount" id="edit-amount" class="w-full border rounded px-2 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Payment Status</label>
                <select name="payment_status" id="edit-payment_status" class="w-full border rounded px-2 py-2" required>
                    <option value="Paid">Paid</option>
                    <option value="Unpaid">Unpaid</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Date</label>
                <input type="date" name="entry_date" id="edit-entry_date" class="w-full border rounded px-2 py-2" required>
            </div>
                         <div class="md:col-span-2 flex items-end">
                 <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 w-auto">
                     <i class="fa fa-save mr-1"></i> Save Changes
                 </button>
             </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative">
        <input type="hidden" id="delete-vehicle-id">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Delete Vehicle</h3>
                    <p class="text-sm text-gray-500">This action cannot be undone.</p>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-gray-700">
                    Are you sure you want to delete the vehicle with number 
                    <span class="font-semibold text-gray-900" id="delete-vehicle-number"></span>?
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="$('#delete-modal').hide()" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" id="confirm-delete-btn"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    <i class="fas fa-trash-alt mr-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?> 