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

    <!-- Materials Table -->
    <!-- <div class="mb-6">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Materials</h3>
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Material Name</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Rate</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $CI =& get_instance();
                $materials = $CI->Customer_model->get_materials($customer['id']);
                $total_balance = 0;
                if (empty($materials)):
                ?>
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">No materials found.</td>
                    </tr>
                <?php else:
                    foreach ($materials as $mat):
                        $total_balance += $mat['total_amount'];
                ?>
                    <tr>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($mat['material_name']) ?></td>
                        <td class="px-4 py-2 text-gray-900">₹<?= number_format($mat['rate'], 2) ?></td>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($mat['quantity']) ?></td>
                        <td class="px-4 py-2 text-gray-900">₹<?= number_format($mat['total_amount'], 2) ?></td>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($mat['date']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
        <div class="mt-2">
            <span class="text-lg font-semibold text-gray-700">Total Balance: </span>
            <span class="text-2xl font-bold <?= $total_balance > 0 ? 'text-red-600' : ($total_balance < 0 ? 'text-green-600' : 'text-gray-600') ?>">₹<?= number_format($total_balance, 2) ?></span>
        </div>
    </div> -->

    <!-- Date-wise Running Balance Table -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700 mb-2">Date-wise Balance History</h3>
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-4 py-2 text-xs font-medium text-gray-500 uppercase">Running Balance</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Get materials and transactions
                $CI =& get_instance();
                $materials = $CI->Customer_model->get_materials($customer['id']);
                $CI->db->where('customer_id', $customer['id']);
                $transactions = $CI->db->order_by('created_at', 'asc')->get('transactions')->result_array();
                // Build a combined array
                $history = [];
                foreach ($materials as $mat) {
                    $history[] = [
                        'date' => $mat['date'],
                        'type' => 'Material',
                        'desc' => $mat['material_name'],
                        'amount' => $mat['total_amount'],
                    ];
                }
                foreach ($transactions as $tr) {
                    $history[] = [
                        'date' => date('Y-m-d', strtotime($tr['created_at'])),
                        'type' => $tr['type'] == 'credit' ? 'Payment' : 'Charge',
                        'desc' => $tr['description'],
                        'amount' => $tr['type'] == 'credit' ? -$tr['amount'] : $tr['amount'],
                    ];
                }
                // Sort by date
                usort($history, function($a, $b) {
                    return strtotime($a['date']) - strtotime($b['date']);
                });
                $running_balance = 0;
                if (!empty($history)) {
                    foreach ($history as $row):
                        $running_balance += $row['amount'];
                ?>
                    <tr>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($row['date']) ?></td>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($row['type']) ?></td>
                        <td class="px-4 py-2 text-gray-900"><?= htmlspecialchars($row['desc']) ?></td>
                        <td class="px-4 py-2 text-gray-900 <?= $row['amount'] < 0 ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $row['amount'] < 0 ? '-' : '' ?>₹<?= number_format(abs($row['amount']), 2) ?>
                        </td>
                        <td class="px-4 py-2 text-gray-900 font-bold">₹<?= number_format($running_balance, 2) ?></td>
                    </tr>
                <?php endforeach; } else { ?>
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">No history found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- Materials Section -->
    <div class="mb-6">
        <label class="block text-lg font-semibold text-gray-700 mb-2">Add Materials (Optional)</label>
        <div class="mb-2">
            <label for="materials_date" class="block text-sm font-medium text-gray-700 mb-1">Materials Date</label>
            <input type="date" id="materials_date" name="materials_date" class="border rounded px-2 py-1 w-full" value="<?= date('Y-m-d') ?>">
        </div>
        <table class="min-w-full bg-white border border-gray-200 rounded-lg mb-2" id="materials-table">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Material Name</th>
                    <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Rate</th>
                    <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="materials-body">
                <tr>
                    <td><input type="text" name="materials[0][material_name]" class="border rounded px-2 py-1 w-full"></td>
                    <td><input type="number" name="materials[0][rate]" class="border rounded px-2 py-1 w-full rate" step="0.01" min="0"></td>
                    <td><input type="number" name="materials[0][quantity]" class="border rounded px-2 py-1 w-full quantity" step="0.01" min="0"></td>
                    <td><input type="number" name="materials[0][total_amount]" class="border rounded px-2 py-1 w-full total_amount" step="0.01" min="0" readonly></td>
                    <td><button type="button" class="remove-material bg-red-500 text-white px-2 py-1 rounded">Remove</button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" id="add-material" class="bg-blue-500 text-white px-4 py-2 rounded">Add Material</button>
    </div>

    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Charge Amount *</label>
                <div class="relative">
                    <span class="absolute left-3 top-2 text-gray-500">₹</span>
                    <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                           class="w-full pl-8 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent bg-gray-100" 
                           placeholder="0.00" readonly>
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
<script>
let materialIndex = 1;
function recalcTotal(row) {
    const rate = parseFloat(row.querySelector('.rate').value) || 0;
    const qty = parseFloat(row.querySelector('.quantity').value) || 0;
    row.querySelector('.total_amount').value = (rate * qty).toFixed(2);
}
function recalcGrandTotal() {
    let grandTotal = 0;
    document.querySelectorAll('.total_amount').forEach(function(input) {
        grandTotal += parseFloat(input.value) || 0;
    });
    document.getElementById('amount').value = grandTotal.toFixed(2);
}
document.getElementById('add-material').addEventListener('click', function() {
    const tbody = document.getElementById('materials-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="materials[${materialIndex}][material_name]" class="border rounded px-2 py-1 w-full"></td>
        <td><input type="number" name="materials[${materialIndex}][rate]" class="border rounded px-2 py-1 w-full rate" step="0.01" min="0"></td>
        <td><input type="number" name="materials[${materialIndex}][quantity]" class="border rounded px-2 py-1 w-full quantity" step="0.01" min="0"></td>
        <td><input type="number" name="materials[${materialIndex}][total_amount]" class="border rounded px-2 py-1 w-full total_amount" step="0.01" min="0" readonly></td>
        <td><button type="button" class="remove-material bg-red-500 text-white px-2 py-1 rounded">Remove</button></td>
    `;
    tbody.appendChild(tr);
    materialIndex++;
    setTimeout(recalcGrandTotal, 10);
});
document.getElementById('materials-body').addEventListener('input', function(e) {
    if (e.target.classList.contains('rate') || e.target.classList.contains('quantity')) {
        recalcTotal(e.target.closest('tr'));
        recalcGrandTotal();
    }
});
document.getElementById('materials-body').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-material')) {
        const row = e.target.closest('tr');
        if (document.querySelectorAll('#materials-body tr').length > 1) {
            row.remove();
            recalcGrandTotal();
        }
    }
});
// Initial calculation
recalcTotal(document.querySelector('#materials-body tr'));
recalcGrandTotal();
</script> 