<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Add Charge</h2>
        <a href="<?= base_url('customers/view/' . $customer['id']) ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Customer
        </a>
    </div>

    <!-- Customer Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Customer Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <span class="text-sm font-medium text-gray-600">Name:</span>
                <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['customer_name']) ?></span>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Mobile:</span>
                <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['mobile_number']) ?></span>
            </div>
        </div>
    </div>

    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Charge Amount *</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500">₹</span>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                           class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                           placeholder="0.00">
                </div>
            </div>

            <div>
                <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">Related Vehicle (Optional)</label>
                <select id="vehicle_id" name="vehicle_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="">Select a vehicle</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= $vehicle['id'] ?>">
                            <?= htmlspecialchars($vehicle['vehicle_type']) ?> - 
                            <?= htmlspecialchars($vehicle['customer_name']) ?> 
                            (₹<?= number_format($vehicle['amount'], 2) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Charge Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent"
                          placeholder="Enter charge description (e.g., Car wash service, Oil change, etc.)">Service charge</textarea>
            </div>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="<?= base_url('customers/view/' . $customer['id']) ?>" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg">
                <i class="fas fa-minus-circle mr-2"></i>
                Add Charge
            </button>
        </div>
    </form>
</div> 