<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 space-y-4 lg:space-y-0">
        <h2 class="text-2xl font-bold text-gray-800">Add Payment</h2>
        <a href="<?= base_url('customers') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
            <i class="fas fa-arrow-left mr-2"></i>
            <span class="hidden sm:inline">Back to Customer</span>
            <span class="sm:hidden">Back</span>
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

    <!-- Date-wise Running Balance Table -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Date-wise Balance History</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-3 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-3 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-3 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-3 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">Running Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Get transactions only (materials are now stored as transactions too)
                    $CI =& get_instance();
                    $CI->db->where('customer_id', $customer['id']);
                    $transactions = $CI->db->order_by('created_at', 'asc')->get('transactions')->result_array();
                    
                    // Build history array from transactions only
                    $history = [];
                    foreach ($transactions as $tr) {
                        $history[] = [
                            'date' => date('Y-m-d', strtotime($tr['created_at'])),
                            'type' => $tr['type'] == 'credit' ? 'Payment' : ($tr['payment_method'] == 'material' ? 'Material' : 'Charge'),
                            'desc' => $tr['description'],
                            'amount' => $tr['type'] == 'credit' ? -$tr['amount'] : $tr['amount'],
                        ];
                    }
                    // Sort by date
                    usort($history, function($a, $b) {
                        return strtotime($a['date']) - strtotime($b['date']);
                    });
                    
                    $running_balance = 0;
                    if (empty($history)):
                    ?>
                        <tr>
                            <td colspan="5" class="px-3 py-4 text-center text-gray-500">No transaction history found.</td>
                        </tr>
                    <?php else:
                        foreach ($history as $item):
                            $running_balance += $item['amount'];
                    ?>
                        <tr class="border-b border-gray-200">
                            <td class="px-3 py-3 text-sm text-gray-900"><?= date('d/m/Y', strtotime($item['date'])) ?></td>
                            <td class="px-3 py-3 text-sm text-gray-900">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $item['type'] == 'Payment' ? 'bg-green-100 text-green-800' : ($item['type'] == 'Material' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800') ?>">
                                    <?= htmlspecialchars($item['type']) ?>
                                </span>
                            </td>
                            <td class="px-3 py-3 text-sm text-gray-900 max-w-xs truncate" title="<?= htmlspecialchars($item['desc']) ?>"><?= htmlspecialchars($item['desc']) ?></td>
                            <td class="px-3 py-3 text-sm font-medium <?= $item['amount'] > 0 ? 'text-red-600' : 'text-green-600' ?>">
                                ₹<?= number_format(abs($item['amount']), 2) ?>
                            </td>
                            <td class="px-3 py-3 text-sm font-medium <?= $running_balance > 0 ? 'text-red-600' : ($running_balance < 0 ? 'text-green-600' : 'text-gray-600') ?>">
                                ₹<?= number_format($running_balance, 2) ?>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Payment Form -->
    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-6">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount *</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter amount">
            </div>

            <div>
                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Payment Method *</label>
                <select id="payment_method" name="payment_method" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select payment method</option>
                    <option value="cash" <?= set_select('payment_method','cash', TRUE) ?>>Cash</option>
                    <option value="card" <?= set_select('payment_method','card') ?>>Card</option>
                    <option value="upi" <?= set_select('payment_method','upi') ?>>UPI</option>
                    <option value="bank_transfer" <?= set_select('payment_method','bank_transfer') ?>>Bank Transfer</option>
                    <option value="cheque" <?= set_select('payment_method','cheque') ?>>Cheque</option>
                    <option value="other" <?= set_select('payment_method','other') ?>>Other</option>
                </select>
            </div>

            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Date *</label>
                <input type="date" id="date" name="date" required value="<?= date('Y-m-d') ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div>
                <label for="vehicle_id" class="block text-sm font-medium text-gray-700 mb-2">Vehicle (Optional)</label>
                <select id="vehicle_id" name="vehicle_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Select vehicle (optional)</option>
                    <?php
                    $CI =& get_instance();
                    $vehicles = $CI->db->where('customer_name', $customer['customer_name'])->get('vehicles')->result_array();
                    foreach ($vehicles as $vehicle):
                    ?>
                        <option value="<?= $vehicle['id'] ?>"><?= htmlspecialchars($vehicle['vehicle_number']) ?> (<?= htmlspecialchars($vehicle['vehicle_type']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
            <textarea id="description" name="description" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                      placeholder="Enter description for this payment"></textarea>
        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3">
            <a href="<?= base_url('customers/transactions/' . $customer['id']) ?>" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-center transition-colors">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                <span class="hidden sm:inline">Add Payment</span>
                <span class="sm:hidden">Add</span>
            </button>
        </div>
    </form>
</div> 