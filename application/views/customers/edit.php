<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Edit Customer</h2>
        <a href="<?= base_url('customers') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Customers
        </a>
    </div>

    <form method="POST" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">Customer Name *</label>
                <input type="text" id="customer_name" name="customer_name" required
                       value="<?= htmlspecialchars($customer['customer_name']) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter customer name">
            </div>

            <div>
                <label for="mobile_number" class="block text-sm font-medium text-gray-700 mb-2">Mobile Number *</label>
                <input type="tel" id="mobile_number" name="mobile_number" required
                       value="<?= htmlspecialchars($customer['mobile_number']) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter mobile number">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($customer['email']) ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       placeholder="Enter email address">
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="status" name="status" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="active" <?= $customer['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $customer['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                          placeholder="Enter customer address"><?= htmlspecialchars($customer['address']) ?></textarea>
            </div>
        </div>

        <!-- Materials Section -->
        <div>
            <label class="block text-lg font-semibold text-gray-700 mb-2">Materials</label>
            <table class="min-w-full bg-white border border-gray-200 rounded-lg mb-2" id="materials-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Material Name</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Rate</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Quantity</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Total Amount</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="materials-body">
                    <?php
                    $materials = isset($materials) ? $materials : (isset($customer['id']) ? $this->Customer_model->get_materials($customer['id']) : []);
                    if (empty($materials)) {
                        $materials = [[
                            'material_name' => '',
                            'rate' => '',
                            'quantity' => '',
                            'total_amount' => '',
                            'date' => ''
                        ]];
                    }
                    $matIndex = 0;
                    foreach ($materials as $mat): ?>
                    <tr>
                        <td><input type="text" name="materials[<?= $matIndex ?>][material_name]" class="border rounded px-2 py-1 w-full" value="<?= htmlspecialchars($mat['material_name']) ?>" required></td>
                        <td><input type="number" name="materials[<?= $matIndex ?>][rate]" class="border rounded px-2 py-1 w-full rate" step="0.01" min="0" value="<?= htmlspecialchars($mat['rate']) ?>" required></td>
                        <td><input type="number" name="materials[<?= $matIndex ?>][quantity]" class="border rounded px-2 py-1 w-full quantity" step="0.01" min="0" value="<?= htmlspecialchars($mat['quantity']) ?>" required></td>
                        <td><input type="number" name="materials[<?= $matIndex ?>][total_amount]" class="border rounded px-2 py-1 w-full total_amount" step="0.01" min="0" value="<?= htmlspecialchars($mat['total_amount']) ?>" readonly required></td>
                        <td><input type="date" name="materials[<?= $matIndex ?>][date]" class="border rounded px-2 py-1 w-full" value="<?= htmlspecialchars($mat['date']) ?>" required></td>
                        <td><button type="button" class="remove-material bg-red-500 text-white px-2 py-1 rounded">Remove</button></td>
                    </tr>
                    <?php $matIndex++; endforeach; ?>
                </tbody>
            </table>
            <button type="button" id="add-material" class="bg-blue-500 text-white px-4 py-2 rounded">Add Material</button>
        </div>

        <div class="flex justify-end space-x-4">
            <a href="<?= base_url('customers') ?>" 
               class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                <i class="fas fa-save mr-2"></i>
                Update Customer
            </button>
        </div>
    </form>
</div>
<script>
let materialIndex = <?= isset($matIndex) ? $matIndex : 1 ?>;
function recalcTotal(row) {
    const rate = parseFloat(row.querySelector('.rate').value) || 0;
    const qty = parseFloat(row.querySelector('.quantity').value) || 0;
    row.querySelector('.total_amount').value = (rate * qty).toFixed(2);
}
document.getElementById('add-material').addEventListener('click', function() {
    const tbody = document.getElementById('materials-body');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td><input type="text" name="materials[${materialIndex}][material_name]" class="border rounded px-2 py-1 w-full" required></td>
        <td><input type="number" name="materials[${materialIndex}][rate]" class="border rounded px-2 py-1 w-full rate" step="0.01" min="0" required></td>
        <td><input type="number" name="materials[${materialIndex}][quantity]" class="border rounded px-2 py-1 w-full quantity" step="0.01" min="0" required></td>
        <td><input type="number" name="materials[${materialIndex}][total_amount]" class="border rounded px-2 py-1 w-full total_amount" step="0.01" min="0" readonly required></td>
        <td><input type="date" name="materials[${materialIndex}][date]" class="border rounded px-2 py-1 w-full" required></td>
        <td><button type="button" class="remove-material bg-red-500 text-white px-2 py-1 rounded">Remove</button></td>
    `;
    tbody.appendChild(tr);
    materialIndex++;
});
document.getElementById('materials-body').addEventListener('input', function(e) {
    if (e.target.classList.contains('rate') || e.target.classList.contains('quantity')) {
        recalcTotal(e.target.closest('tr'));
    }
});
document.getElementById('materials-body').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-material')) {
        const row = e.target.closest('tr');
        if (document.querySelectorAll('#materials-body tr').length > 1) {
            row.remove();
        }
    }
});
// Initial calculation for all rows
Array.from(document.querySelectorAll('#materials-body tr')).forEach(recalcTotal);
</script> 