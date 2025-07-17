<?php
// Customer Details and Materials View
?>
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Customer Details</h2>
        <a href="<?= base_url('customers') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Customers
        </a>
    </div>

    <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="text-lg font-semibold text-gray-700 mb-1">Name:</p>
            <p class="text-gray-900 mb-2"><?= htmlspecialchars($customer['customer_name']) ?></p>
            <p class="text-lg font-semibold text-gray-700 mb-1">Mobile:</p>
            <p class="text-gray-900 mb-2"><?= htmlspecialchars($customer['mobile_number']) ?></p>
            <p class="text-lg font-semibold text-gray-700 mb-1">Email:</p>
            <p class="text-gray-900 mb-2"><?= htmlspecialchars($customer['email']) ?></p>
        </div>
        <div>
            <p class="text-lg font-semibold text-gray-700 mb-1">Address:</p>
            <p class="text-gray-900 mb-2"><?= nl2br(htmlspecialchars($customer['address'])) ?></p>
            <p class="text-lg font-semibold text-gray-700 mb-1">Status:</p>
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?= $customer['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                <?= ucfirst($customer['status']) ?>
            </span>
        </div>
    </div>

    <div class="mb-6">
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
    </div>

    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-700">Total Balance:</h3>
        <p class="text-2xl font-bold <?= $total_balance > 0 ? 'text-red-600' : ($total_balance < 0 ? 'text-green-600' : 'text-gray-600') ?>">
            ₹<?= number_format($total_balance, 2) ?>
        </p>
    </div>

    <div class="flex space-x-4">
        <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
        <a href="<?= base_url('customers/delete/' . $customer['id']) ?>" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg" onclick="return confirm('Are you sure you want to delete this customer?')">
            <i class="fas fa-trash mr-2"></i> Delete
        </a>
        <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus-circle mr-2"></i> Add Payment
        </a>
        <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-minus-circle mr-2"></i> Add Charge
        </a>
    </div>
</div> 