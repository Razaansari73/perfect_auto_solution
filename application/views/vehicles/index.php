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
                    <option value="">Select status</option>
                    <option value="Paid">Paid</option>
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
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <i class="fas fa-plus"></i>
                    </span>
                    Add Vehicle
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Search and Rows Per Page -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between mb-2 gap-2">
    <div class="flex items-center gap-2">
        <input id="search" type="text" class="border rounded px-3 py-2 w-64" placeholder="Search by vehicle number, customer, or mobile">
    </div>
    <div>
        <select id="rows-per-page" class="border rounded px-2 py-2">
            <option value="10">10 / page</option>
            <option value="25">25 / page</option>
            <option value="50">50 / page</option>
            <option value="100">100 / page</option>
        </select>
    </div>
</div>

<!-- Vehicle Table -->
<div class="bg-white shadow rounded-lg overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200" id="vehicles-table">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Number</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mobile</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody id="vehicles-tbody">
            <!-- AJAX loaded rows -->
        </tbody>
    </table>
</div>
<!-- Pagination -->
<div id="pagination" class="mt-4 flex justify-end"></div>

<!-- Edit Vehicle Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-2xl p-6 relative">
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
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 w-full">
                    <i class="fa fa-save mr-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let currentPage = 1;

function loadVehicles(page = 1) {
    const search = $('#search').val();
    const limit = $('#rows-per-page').val();
    currentPage = page;
    $.get('<?= base_url('vehicles/ajax_list') ?>', { page, limit, search }, function(res) {
        $('#vehicles-tbody').html(res.table);
        $('#pagination').html(res.pagination);
    }, 'json');
}

$(document).ready(function() {
    // Initial load
    loadVehicles();

    // Add vehicle form submit
    $('#add-vehicle-form').on('submit', function(e) {
        e.preventDefault();
        $.post('<?= base_url('vehicles/ajax_add') ?>', $(this).serialize(), function(res) {
            if (res.success) {
                $('#flash-message').html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                $('#add-vehicle-form')[0].reset();
                loadVehicles(1);
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
            }
        }, 'json');
    });

    // Search
    $('#search').on('input', function() {
        loadVehicles(1);
    });

    // Rows per page
    $('#rows-per-page').on('change', function() {
        loadVehicles(1);
    });

    // Pagination click (delegated)
    $('#pagination').on('click', 'button', function() {
        const page = $(this).data('page');
        if (page) {
            loadVehicles(page);
        }
    });

    // Clear flash message on input
    $('#add-vehicle-form input, #add-vehicle-form select').on('input change', function() {
        $('#flash-message').html('');
    });

    // Initial collapse state
    $('#add-vehicle-form').hide();

    // AJAX Delete
    $('#vehicles-tbody').on('click', '.btn-delete', function() {
        if (!confirm('Are you sure you want to delete this vehicle?')) return;
        var id = $(this).data('id');
        $.post('<?= base_url('vehicles/ajax_delete') ?>', {id: id}, function(res) {
            if (res.success) {
                $('#flash-message').html('<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
                loadVehicles(currentPage);
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
            }
        }, 'json');
    });

    // AJAX Edit: Open modal and fill form
    $('#vehicles-tbody').on('click', '.btn-edit', function() {
        var id = $(this).data('id');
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
            } else {
                alert(res.message);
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
                loadVehicles(currentPage);
            } else {
                $('#flash-message').html('<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-2">'+res.message+'</div>');
            }
        }, 'json');
    });
});
</script>

<?php $this->load->view('templates/footer'); ?> 