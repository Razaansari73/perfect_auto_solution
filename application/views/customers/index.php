

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6 space-y-4 lg:space-y-0">
        <h2 class="text-2xl font-bold text-gray-800">Customers</h2>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="<?= base_url('customers/transaction_history') ?>" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                <i class="fas fa-history mr-2"></i>
                <span class="hidden sm:inline">Transaction History</span>
                <span class="sm:hidden">History</span>
            </a>
            <a href="<?= base_url('customers/create') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center justify-center">
                <i class="fas fa-plus mr-2"></i>
                <span class="hidden sm:inline">Add New Customer</span>
                <span class="sm:hidden">Add New</span>
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 mb-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-600 rounded-lg">
                    <i class="fas fa-users text-white"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Customers</p>
                    <p class="text-xl lg:text-2xl font-bold text-gray-800"><?= $total_customers ?></p>
                </div>
            </div>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-600 rounded-lg">
                    <i class="fas fa-credit-card text-white"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Active Customers</p>
                    <p class="text-xl lg:text-2xl font-bold text-gray-800">
                        <?= array_reduce($customers, function($carry, $customer) { 
                            return $carry + ($customer['status'] == 'active' ? 1 : 0); 
                        }, 0) ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-600 rounded-lg">
                    <i class="fas fa-balance-scale text-white"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Outstanding</p>
                    <p class="text-xl lg:text-2xl font-bold text-gray-800">
                        ₹<?= number_format(array_reduce($customers, function($carry, $customer) { 
                            return $carry + max(0, $customer['balance']); 
                        }, 0), 2) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Customers Table with DataTables -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table id="customers-table" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-3 lg:px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                        <th class="px-3 lg:px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden md:table-cell">Contact</th>
                        <th class="px-3 lg:px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Balance</th>
                        <th class="px-3 lg:px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider hidden sm:table-cell">Status</th>
                        <th class="px-3 lg:px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($customers)): ?>
                        <tr>
                            <td colspan="5" class="px-3 lg:px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-users text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-lg">No customers found</p>
                                    <p class="text-sm text-gray-400">No customers match your current search.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-3 lg:px-6 py-4">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            <a href="<?= base_url('customers/transactions/' . $customer['id']) ?>" 
                                               class="text-blue-600 hover:text-blue-900 transition-colors duration-200">
                                                <?= htmlspecialchars($customer['customer_name']) ?>
                                            </a>
                                        </div>
                                        <?php if (!empty($customer['address'])): ?>
                                            <div class="text-sm text-gray-500 max-w-xs truncate hidden md:block" title="<?= htmlspecialchars($customer['address']) ?>">
                                                <?= htmlspecialchars($customer['address']) ?>
                                            </div>
                                        <?php endif; ?>
                                        <!-- Mobile contact info -->
                                        <div class="text-sm text-gray-500 md:hidden">
                                            <?= htmlspecialchars($customer['mobile_number']) ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 lg:px-6 py-4 hidden md:table-cell">
                                    <div>
                                        <div class="text-sm text-gray-900"><?= htmlspecialchars($customer['mobile_number']) ?></div>
                                        <?php if (!empty($customer['email'])): ?>
                                            <div class="text-sm text-gray-500 max-w-xs truncate" title="<?= htmlspecialchars($customer['email']) ?>">
                                                <?= htmlspecialchars($customer['email']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-3 lg:px-6 py-4">
                                    <?php 
                                    $balance = $customer['balance'];
                                    $balanceClass = $balance > 0 ? 'text-red-600' : ($balance < 0 ? 'text-green-600' : 'text-gray-600');
                                    $balanceText = $balance > 0 ? 'Owes ₹' . number_format($balance, 2) : 
                                                 ($balance < 0 ? 'Credit ₹' . number_format(abs($balance), 2) : '₹0.00');
                                    ?>
                                    <span class="text-sm font-medium <?= $balanceClass ?>"><?= $balanceText ?></span>
                                </td>
                                <td class="px-3 lg:px-6 py-4 hidden sm:table-cell">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $customer['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                        <i class="fas <?= $customer['status'] == 'active' ? 'fa-check-circle' : 'fa-times-circle' ?> mr-1"></i>
                                        <?= ucfirst($customer['status']) ?>
                                    </span>
                                </td>
                                <td class="px-3 lg:px-6 py-4 text-sm font-medium">
                                    <div class="flex flex-wrap gap-1 lg:gap-3 action-icons-container">
                                        <!-- View Customer -->
                                        <a href="<?= base_url('customers/transactions/' . $customer['id']) ?>" 
                                           class="action-icon view"
                                           title="View Customer">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <!-- Edit Customer -->
                                        <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" 
                                           class="action-icon edit"
                                           title="Edit Customer">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Add Payment -->
                                        <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" 
                                           class="action-icon payment"
                                           title="Add Payment">
                                            <i class="fas fa-plus-circle"></i>
                                        </a>
                                        
                                        <!-- Add Charge -->
                                        <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" 
                                           class="action-icon charge"
                                           title="Add Charge">
                                            <i class="fas fa-minus-circle"></i>
                                        </a>
                                        
                                        <!-- Delete Customer -->
                                        <button onclick="showDeleteConfirm(<?= $customer['id'] ?>, '<?= htmlspecialchars($customer['customer_name']) ?>')" 
                                                class="action-icon delete"
                                                title="Delete Customer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Delete Customer Confirmation Modal -->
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
                <div class="mt-3 bg-red-50 p-3 rounded-lg">
                    <p class="text-gray-600 text-sm">
                        <i class="fas fa-info-circle text-red-500 mr-2"></i>
                        This will permanently remove all customer data, transactions, and history.
                    </p>
                    <p class="text-gray-600 text-sm mt-2">
                        <i class="fas fa-warning text-red-500 mr-2"></i>
                        This action cannot be undone.
                    </p>
                </div>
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

<!-- DataTables CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">

<style>
/* Custom styling for action icons - matching the vehicles index design */
.action-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    transition: all 0.2s;
    margin: 0 2px;
    border: none;
    cursor: pointer;
    text-decoration: none;
}

.action-icon:hover {
    transform: translateY(-1px);
}

.action-icon.view {
    color: #2563eb;
    background-color: #eff6ff;
}

.action-icon.view:hover {
    color: #1d4ed8;
    background-color: #dbeafe;
}

.action-icon.edit {
    color: #2563eb;
    background-color: #eff6ff;
}

.action-icon.edit:hover {
    color: #1d4ed8;
    background-color: #dbeafe;
}

.action-icon.payment {
    color: #2563eb;
    background-color: #eff6ff;
}

.action-icon.payment:hover {
    color: #1d4ed8;
    background-color: #dbeafe;
}

.action-icon.charge {
    color: #2563eb;
    background-color: #eff6ff;
}

.action-icon.charge:hover {
    color: #1d4ed8;
    background-color: #dbeafe;
}

.action-icon.delete {
    color: #dc2626;
    background-color: #fef2f2;
}

.action-icon.delete:hover {
    color: #b91c1c;
    background-color: #fee2e2;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .action-icon {
        width: 36px;
        height: 36px;
    }
    
    .action-icons-container {
        gap: 0.25rem;
    }
}

@media (max-width: 640px) {
    .action-icon {
        width: 40px;
        height: 40px;
    }
    
    .action-icons-container {
        gap: 0.5rem;
    }
}

@media (max-width: 480px) {
    .action-icon {
        width: 44px;
        height: 44px;
    }
    
    .action-icons-container {
        gap: 0.75rem;
    }
}
</style>

<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#customers-table').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'asc']], // Sort by customer name ascending
        dom: '<"flex flex-col lg:flex-row lg:items-center lg:justify-between"lf>rtip',
        language: {
            search: "Search customers:",
            lengthMenu: "Show _MENU_ customers per page",
            info: "Showing _START_ to _END_ of _TOTAL_ customers",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        columnDefs: [
            {
                targets: [2], // Balance column
                type: 'num-fmt'
            }
        ],
        initComplete: function() {
            // Add custom styling
            $('.dataTables_wrapper').addClass('p-4');
            $('.dataTables_filter input').addClass('border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent');
            $('.dataTables_length select').addClass('border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent');
        }
    });
});

// Delete confirmation function
function showDeleteConfirm(customerId, customerName) {
    // Store customer ID in modal data
    $('#delete-customer-modal').data('customer-id', customerId);
    document.getElementById('customer-name-to-delete').textContent = customerName;
    $('#delete-customer-modal').show();
}

function closeDeleteModal() {
    $('#delete-customer-modal').hide();
    $('#delete-customer-modal').removeData('customer-id');
}

function confirmDelete() {
    const customerId = $('#delete-customer-modal').data('customer-id');
    if (customerId) {
        window.location.href = '<?= base_url('customers/delete/') ?>' + customerId;
    }
    closeDeleteModal();
}

// Close modal when clicking outside
$(document).on('click', '#delete-customer-modal', function(e) {
    if (e.target.id === 'delete-customer-modal') {
        closeDeleteModal();
    }
});

// Close modal on Escape key
$(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $('#delete-customer-modal').is(':visible')) {
        closeDeleteModal();
    }
});
</script>
