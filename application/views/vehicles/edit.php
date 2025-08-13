
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 space-y-4 lg:space-y-0">
        <h2 class="text-2xl font-bold text-gray-800">Edit Vehicle</h2>
        <a href="<?= base_url('vehicles') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
            <i class="fas fa-arrow-left mr-2"></i>
            <span class="hidden sm:inline">Back to Vehicles</span>
            <span class="sm:hidden">Back</span>
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= $this->session->flashdata('error') ?></span>
            <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>
    
    <?php if (validation_errors()): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <?= validation_errors() ?>
            <button class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
            <div>
                <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Type *</label>
                <select id="vehicle_type" name="vehicle_type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select type</option>
                    <option value="Car" <?= set_select('vehicle_type', 'Car', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Car') ?>>Car</option>
                    <option value="Bike" <?= set_select('vehicle_type', 'Bike', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Bike') ?>>Bike</option>
                    <option value="Auto" <?= set_select('vehicle_type', 'Auto', isset($vehicle['vehicle_type']) && $vehicle['vehicle_type'] == 'Auto') ?>>Auto</option>
                </select>
            </div>

            <div>
                <label for="vehicle_number" class="block text-sm font-medium text-gray-700 mb-2">Vehicle Number *</label>
                <input type="text" id="vehicle_number" name="vehicle_number" required 
                       value="<?= set_value('vehicle_number', isset($vehicle['vehicle_number']) ? $vehicle['vehicle_number'] : '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter vehicle number" style="text-transform: uppercase;">
            </div>

            <div>
                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name *</label>
                <input type="text" id="customer_name" name="customer_name" required 
                       value="<?= set_value('customer_name', isset($vehicle['customer_name']) ? $vehicle['customer_name'] : '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter customer name" style="text-transform: uppercase;">
            </div>

            <div>
                <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-2">Mobile Number *</label>
                <input type="text" id="mobile_number" name="mobile_number" required 
                       value="<?= set_value('mobile_number', isset($vehicle['mobile_number']) ? $vehicle['mobile_number'] : '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter mobile number">
            </div>

            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                <input type="number" id="amount" name="amount" step="0.01" required 
                       value="<?= set_value('amount', isset($vehicle['amount']) ? $vehicle['amount'] : '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter amount">
            </div>

            <div>
                <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">Payment Status *</label>
                <select id="payment_status" name="payment_status" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select status</option>
                    <option value="Paid" <?= set_select('payment_status', 'Paid', isset($vehicle['payment_status']) && $vehicle['payment_status'] == 'Paid') ?>>Paid</option>
                    <option value="Unpaid" <?= set_select('payment_status', 'Unpaid', isset($vehicle['payment_status']) && $vehicle['payment_status'] == 'Unpaid') ?>>Unpaid</option>
                </select>
            </div>

            <div>
                <label for="entry_date" class="block text-sm font-medium text-gray-700 mb-2">Entry Date *</label>
                <input type="date" id="entry_date" name="entry_date" required 
                       value="<?= set_value('entry_date', isset($vehicle['entry_date']) ? $vehicle['entry_date'] : '') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="<?= base_url('vehicles') ?>" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-center transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors">
                <i class="fas fa-save mr-2"></i>
                <span class="hidden sm:inline">Update Vehicle</span>
                <span class="sm:hidden">Update</span>
            </button>
        </div>
    </form>
</div>

<script>
document.getElementById('vehicle_number').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

document.getElementById('customer_name').addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});
</script> 