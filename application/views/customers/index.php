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
        <form method="GET" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="<?= isset($filters['search']) ? htmlspecialchars($filters['search']) : '' ?>" 
                       placeholder="Search by name, mobile, or email..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-search mr-2"></i>
                Search
            </button>
            <?php if (!empty($filters['search'])): ?>
                <a href="<?= base_url('customers') ?>" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg">
                    <i class="fas fa-times mr-2"></i>
                    Clear
                </a>
            <?php endif; ?>
        </form>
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
            <tbody class="divide-y divide-gray-200">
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
                            <!-- <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    <?= $customer['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                    <?= ucfirst($customer['status']) ?>
                                </span>
                            </td> -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <!-- <a href="<?= base_url('customers/view/' . $customer['id']) ?>" 
                                       class="text-blue-600 hover:text-blue-900" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a> -->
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
                                    <a href="<?= base_url('customers/delete/' . $customer['id']) ?>" 
                                       class="text-red-600 hover:text-red-900" 
                                       onclick="return confirm('Are you sure you want to delete this customer?')" 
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

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-700">
                Showing <?= (($current_page - 1) * $per_page) + 1 ?> to <?= min($current_page * $per_page, $total_customers) ?> of <?= $total_customers ?> results
            </div>
            <div class="flex space-x-2">
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?= $current_page - 1 ?>&search=<?= isset($filters['search']) ? urlencode($filters['search']) : '' ?>" 
                       class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Previous
                    </a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= isset($filters['search']) ? urlencode($filters['search']) : '' ?>" 
                       class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium <?= $i == $current_page ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-50' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>&search=<?= isset($filters['search']) ? urlencode($filters['search']) : '' ?>" 
                       class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Next
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div> 
