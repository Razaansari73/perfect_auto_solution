<?php /** @var array $transaction */ /** @var array $customer */ /** @var array $vehicles */ ?>
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header with Navigation -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
        <div class="mb-4 lg:mb-0">
            <div class="flex items-center space-x-4">
                <a href="<?= base_url('customers/transactions/' . (int)$transaction['customer_id']) ?>" class="text-gray-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Edit Transaction</h2>
                    <p class="text-gray-600">Update transaction details</p>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            <a href="<?= base_url('customers/transactions/' . (int)$transaction['customer_id']) ?>" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Back to Transactions
            </a>
        </div>
    </div>

    <!-- Customer Information -->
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

    <!-- Transaction Information -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-2">Transaction Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <span class="text-sm font-medium text-gray-600">Transaction ID:</span>
                <span class="ml-2 text-gray-900">#<?= $transaction['id'] ?></span>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Type:</span>
                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $transaction['type'] == 'credit' ? 'text-green-600 bg-green-100' : 'text-red-600 bg-red-100' ?>">
                    <i class="fas <?= $transaction['type'] == 'credit' ? 'fa-plus-circle' : 'fa-minus-circle' ?> mr-1"></i>
                    <?php 
                    if ($transaction['payment_method'] == 'material') {
                        echo 'Material';
                    } else {
                        echo ucfirst($transaction['type']);
                    }
                    ?>
                </span>
            </div>
            <div>
                <span class="text-sm font-medium text-gray-600">Date:</span>
                <span class="ml-2 text-gray-900"><?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?></span>
            </div>
        </div>
    </div>

    <!-- Edit Form -->
    <form method="post" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500">₹</span>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" 
                           value="<?= htmlspecialchars($transaction['amount']) ?>" 
                           class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                           required>
                </div>
            </div>

            <div>
                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Payment Method</label>
                <select id="payment_method" name="payment_method" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="cash" <?= ($transaction['payment_method'] ?? '') === 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="card" <?= ($transaction['payment_method'] ?? '') === 'card' ? 'selected' : '' ?>>Card</option>
                    <option value="upi" <?= ($transaction['payment_method'] ?? '') === 'upi' ? 'selected' : '' ?>>UPI</option>
                    <option value="service" <?= ($transaction['payment_method'] ?? '') === 'service' ? 'selected' : '' ?>>Service</option>
                    <option value="material" <?= ($transaction['payment_method'] ?? '') === 'material' ? 'selected' : '' ?>>Material</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Enter transaction description"><?= htmlspecialchars($transaction['description'] ?? '') ?></textarea>
            </div>

            <div class="md:col-span-2">
                <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">Related Vehicle (Optional)</label>
                <select id="vehicle_id" name="vehicle_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">-- Select a vehicle (optional) --</option>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <option value="<?= (int)$vehicle['id'] ?>" <?= ((int)($transaction['vehicle_id'] ?? 0) === (int)$vehicle['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($vehicle['vehicle_number'] ?? 'N/A') ?> - 
                            <?= htmlspecialchars($vehicle['vehicle_type'] ?? 'N/A') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="<?= base_url('customers/transactions/' . (int)$transaction['customer_id']) ?>" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                <i class="fas fa-times mr-2"></i> Cancel
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200">
                <i class="fas fa-save mr-2"></i> Save Changes
            </button>
        </div>
    </form>
</div>
