<?php
// Customer Details and Materials View
?>
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Customer Details</h2>
        <a href="<?= base_url('customers') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Customers
        </a>
    </div>

    <!-- Customer Sub-Menu Navigation -->
    <div class="bg-gray-50 rounded-xl p-4 mb-6">
        <div class="flex flex-wrap items-center space-x-6">
            <a href="<?= base_url('customers/view/' . $customer['id']) ?>" 
               class="flex items-center px-4 py-2 rounded-lg <?= !isset($active_submenu) ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-200' ?> transition-colors duration-200">
                <i class="fas fa-user mr-2"></i>
                <span class="font-medium">Customer Details</span>
            </a>
            <a href="<?= base_url('customers/transactions/' . $customer['id']) ?>" 
               class="flex items-center px-4 py-2 rounded-lg <?= (isset($active_submenu) && $active_submenu == 'transactions') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-200' ?> transition-colors duration-200">
                <i class="fas fa-history mr-2"></i>
                <span class="font-medium">Transaction History</span>
            </a>
            <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" 
               class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-plus-circle mr-2"></i>
                <span class="font-medium">Add Payment</span>
            </a>
            <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" 
               class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                <i class="fas fa-minus-circle mr-2"></i>
                <span class="font-medium">Add Charge</span>
            </a>
        </div>
    </div>

    <!-- Enhanced Customer Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Customer Info Card -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-blue-500 rounded-full p-3 mr-4">
                    <i class="fas fa-user text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Customer Info</h4>
                    <p class="text-sm text-gray-600">Basic Details</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-sm text-gray-600"><span class="font-semibold">Name:</span></p>
                <p class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($customer['customer_name']) ?></p>
                <p class="text-sm text-gray-600"><span class="font-semibold">Status:</span></p>
                <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full <?= $customer['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <?= ucfirst($customer['status']) ?>
                </span>
            </div>
        </div>

        <!-- Contact Info Card -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-green-500 rounded-full p-3 mr-4">
                    <i class="fas fa-phone text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Contact Info</h4>
                    <p class="text-sm text-gray-600">Phone & Email</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-sm text-gray-600"><span class="font-semibold">Mobile:</span></p>
                <p class="text-lg font-semibold text-gray-800"><?= htmlspecialchars($customer['mobile_number']) ?></p>
                <?php if (!empty($customer['email'])): ?>
                    <p class="text-sm text-gray-600"><span class="font-semibold">Email:</span></p>
                    <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($customer['email']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Address Card -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-purple-500 rounded-full p-3 mr-4">
                    <i class="fas fa-map-marker-alt text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Address</h4>
                    <p class="text-sm text-gray-600">Location Details</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-sm text-gray-600"><span class="font-semibold">Address:</span></p>
                <p class="text-sm font-semibold text-gray-800"><?= nl2br(htmlspecialchars($customer['address'])) ?></p>
            </div>
        </div>

        <!-- Balance Card -->
        <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-xl p-6 shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center mb-4">
                <div class="bg-orange-500 rounded-full p-3 mr-4">
                    <i class="fas fa-balance-scale text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Balance</h4>
                    <p class="text-sm text-gray-600">Current Amount</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-sm text-gray-600"><span class="font-semibold">Total Balance:</span></p>
                <p class="text-2xl font-bold <?= $total_balance > 0 ? 'text-red-600' : ($total_balance < 0 ? 'text-green-600' : 'text-gray-600') ?>">
                    ₹<?= number_format($total_balance, 2) ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Materials Section -->
    <div class="mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-boxes mr-3 text-blue-600"></i>
            Materials & Transactions
        </h3>
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <table class="min-w-full">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Material Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Rate</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php
                    $CI =& get_instance();
                    $materials = $CI->Customer_model->get_materials($customer['id']);
                    $total_balance = 0;
                    if (empty($materials)):
                    ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-box-open text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-lg">No materials found</p>
                                    <p class="text-sm text-gray-400">This customer hasn't had any transactions yet.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else:
                        foreach ($materials as $mat):
                            $total_balance += $mat['total_amount'];
                    ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900"><?= htmlspecialchars($mat['material_name']) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900">₹<?= number_format($mat['rate'], 2) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($mat['quantity']) ?></td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">₹<?= number_format($mat['total_amount'], 2) ?></td>
                            <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($mat['date']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Action Buttons - Responsive Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Edit Customer -->
        <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" 
           class="action-btn bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="icon-container bg-white bg-opacity-20 rounded-full p-4 mb-3">
                    <i class="fas fa-edit text-3xl"></i>
                </div>
                <span class="font-semibold text-sm">Edit Customer</span>
            </div>
        </a>

        <!-- Add Payment -->
        <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" 
           class="action-btn bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="icon-container bg-white bg-opacity-20 rounded-full p-4 mb-3">
                    <i class="fas fa-plus-circle text-3xl"></i>
                </div>
                <span class="font-semibold text-sm">Add Payment</span>
            </div>
        </a>

        <!-- Add Charge -->
        <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" 
           class="action-btn bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="icon-container bg-white bg-opacity-20 rounded-full p-4 mb-3">
                    <i class="fas fa-minus-circle text-3xl"></i>
                </div>
                <span class="font-semibold text-sm">Add Charge</span>
            </div>
        </a>

        <!-- Delete Customer -->
        <a href="#" 
           onclick="showDeleteConfirm(<?= $customer['id'] ?>, '<?= htmlspecialchars($customer['customer_name']) ?>')" 
           class="action-btn bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="icon-container bg-white bg-opacity-20 rounded-full p-4 mb-3">
                    <i class="fas fa-trash text-3xl"></i>
                </div>
                <span class="font-semibold text-sm">Delete Customer</span>
            </div>
        </a>
    </div>
</div>

<!-- Enhanced Delete Confirmation Modal -->
<div id="delete-customer-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4 relative transform transition-all duration-300">
        <div class="p-8">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                </div>
                <div class="ml-6">
                    <h3 class="text-xl font-bold text-gray-900">Confirm Delete</h3>
                    <p class="text-sm text-gray-500 mt-1">This action cannot be undone</p>
                </div>
            </div>
            
            <div class="mb-8">
                <p class="text-gray-700 text-lg">
                    Are you sure you want to delete customer: <strong class="text-red-600" id="customer-name-to-delete"></strong>?
                </p>
                <p class="text-gray-600 text-sm mt-3 bg-red-50 p-3 rounded-lg">
                    <i class="fas fa-info-circle text-red-500 mr-2"></i>
                    This will permanently remove all customer data, transactions, and history.
                </p>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteModal()" 
                    class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" onclick="confirmDelete()"
                    class="px-6 py-3 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i> Delete Customer
                </button>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles for enhanced UI */
.action-btn {
    position: relative;
    overflow: hidden;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.action-btn:hover::before {
    left: 100%;
}

.icon-container {
    backdrop-filter: blur(10px);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .action-btn {
        padding: 1rem !important;
    }
    
    .icon-container {
        padding: 0.75rem !important;
    }
    
    .icon-container i {
        font-size: 1.5rem !important;
    }
}
</style>

<script>
let customerToDelete = null;

function showDeleteConfirm(customerId, customerName) {
    customerToDelete = customerId;
    document.getElementById('customer-name-to-delete').textContent = customerName;
    document.getElementById('delete-customer-modal').style.display = 'flex';
    
    setTimeout(() => {
        document.querySelector('#delete-customer-modal .bg-white').style.transform = 'scale(1)';
    }, 10);
}

function closeDeleteModal() {
    document.querySelector('#delete-customer-modal .bg-white').style.transform = 'scale(0.9)';
    setTimeout(() => {
        document.getElementById('delete-customer-modal').style.display = 'none';
        customerToDelete = null;
    }, 200);
}

function confirmDelete() {
    if (customerToDelete) {
        window.location.href = '<?= base_url('customers/delete/') ?>' + customerToDelete;
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.id === 'delete-customer-modal') {
        closeDeleteModal();
    }
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && document.getElementById('delete-customer-modal').style.display === 'flex') {
        closeDeleteModal();
    }
});
</script> 