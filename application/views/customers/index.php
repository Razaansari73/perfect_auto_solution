

<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Customers</h2>
        <a href="<?= base_url('customers/create') ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Add New Customer
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="mb-6">
        <div class="flex gap-4">
            <div class="flex-1">
                <input type="text" id="search-input" value="<?= isset($filters['search']) ? htmlspecialchars($filters['search']) : '' ?>" 
                       placeholder="Search by name, mobile, or email..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="button" id="search-btn" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-search mr-2"></i>
                Search
            </button>
            <?php if (!empty($filters['search'])): ?>
                <button type="button" id="clear-search-btn" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-times mr-2"></i>
                    Clear
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-600 rounded-lg">
                    <i class="fas fa-users text-white"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Customers</p>
                    <p class="text-2xl font-bold text-gray-800"><?= $total_customers ?></p>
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
                    <p class="text-2xl font-bold text-gray-800">
                        <?= array_reduce($customers, function($carry, $customer) { 
                            return $carry + ($customer['status'] == 'active' ? 1 : 0); 
                        }, 0) ?>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-600 rounded-lg">
                    <i class="fas fa-balance-scale text-white"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Outstanding</p>
                    <p class="text-2xl font-bold text-gray-800">
                        ₹<?= number_format(array_reduce($customers, function($carry, $customer) { 
                            return $carry + max(0, $customer['balance']); 
                        }, 0), 2) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                    <!-- <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th> -->
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody id="customers-tbody" class="divide-y divide-gray-200">
                <?php if (empty($customers)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            No customers found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900"><?= htmlspecialchars($customer['customer_name']) ?></div>
                                    <?php if (!empty($customer['address'])): ?>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($customer['address']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm text-gray-900"><?= htmlspecialchars($customer['mobile_number']) ?></div>
                                    <?php if (!empty($customer['email'])): ?>
                                        <div class="text-sm text-gray-500"><?= htmlspecialchars($customer['email']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php 
                                $balance = $customer['balance'];
                                $balanceClass = $balance > 0 ? 'text-red-600' : ($balance < 0 ? 'text-green-600' : 'text-gray-600');
                                $balanceText = $balance > 0 ? 'Owes ₹' . number_format($balance, 2) : 
                                             ($balance < 0 ? 'Credit ₹' . number_format(abs($balance), 2) : '₹0.00');
                                ?>
                                <span class="text-sm font-medium <?= $balanceClass ?>"><?= $balanceText ?></span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" 
                                       class="text-green-600 hover:text-green-900" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" 
                                       class="text-green-600 hover:text-green-900" title="Add Payment">
                                        <i class="fas fa-plus-circle"></i>
                                    </a>
                                    <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" 
                                       class="text-orange-600 hover:text-orange-900" title="Add Charge">
                                        <i class="fas fa-minus-circle"></i>
                                    </a>
                                    <a href="#" 
                                       class="text-red-600 hover:text-red-900" 
                                       onclick="showDeleteConfirm(<?= $customer['id'] ?>, '<?= htmlspecialchars($customer['customer_name']) ?>')" 
                                       title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Container -->
    <div class="pagination-container mt-6">
        <?php if ($total_pages > 1): ?>
            <div class="flex justify-between items-center">
                <div class="text-sm text-gray-700">
                    Showing <?= (($current_page - 1) * $per_page) + 1 ?> to <?= min($current_page * $per_page, $total_customers) ?> of <?= $total_customers ?> results
                </div>
                <div class="flex space-x-2">
                    <?php if ($current_page > 1): ?>
                        <button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="<?= $current_page - 1 ?>">
                            Previous
                        </button>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                        <button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium <?= $i == $current_page ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-50' ?>" data-page="<?= $i ?>">
                            <?= $i ?>
                        </button>
                    <?php endfor; ?>
                    
                    <?php if ($current_page < $total_pages): ?>
                        <button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="<?= $current_page + 1 ?>">
                            Next
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Customer Delete Confirmation Modal -->
<div id="delete-customer-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
    <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="flex-shrink-0">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-trash text-red-600 text-xl"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Confirm Delete</h3>
                    <p class="text-sm text-gray-500">Are you sure you want to delete this customer?</p>
                </div>
            </div>
            
            <div class="mb-6">
                <p class="text-gray-700">
                    You are about to delete customer: <strong id="customer-name-to-delete"></strong>
                </p>
                <p class="text-gray-600 text-sm mt-2">
                    This action cannot be undone. All customer data, transactions, and history will be permanently removed.
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()" 
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" onclick="confirmDelete()"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    <i class="fas fa-trash mr-1"></i> Delete Customer
                </button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Search functionality
    $('#search-btn').on('click', function() {
        loadCustomers(1);
    });
    
    // Clear search functionality
    $('#clear-search-btn').on('click', function() {
        $('#search-input').val('');
        loadCustomers(1);
    });
    
    // Search on Enter key
    $('#search-input').on('keypress', function(e) {
        if (e.which == 13) {
            loadCustomers(1);
        }
    });
});

// Function to load customers via AJAX
function loadCustomers(page) {
    var search = $('#search-input').val();
    var url = '<?= base_url('customers/ajax_list') ?>?page=' + page + '&limit=10';
    if (search) {
        url += '&search=' + encodeURIComponent(search);
    }
    
    $.get(url, function(res) {
        if (res.table) {
            $('#customers-tbody').html(res.table);
            if (res.pagination) {
                $('.pagination-container').html(res.pagination);
            }
        }
    }, 'json');
}

// Pagination click handler
$(document).on('click', '.pagination-btn', function(e) {
    e.preventDefault();
    var page = $(this).data('page');
    loadCustomers(page);
});

// Customer delete confirmation functions
let customerToDelete = null;

function showDeleteConfirm(customerId, customerName) {
    customerToDelete = customerId;
    document.getElementById('customer-name-to-delete').textContent = customerName;
    document.getElementById('delete-customer-modal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('delete-customer-modal').style.display = 'none';
    customerToDelete = null;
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
</script>
