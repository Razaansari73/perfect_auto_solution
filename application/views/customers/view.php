<div class="space-y-6">
    <!-- Customer Information -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Customer Details</h2>
            <div class="flex space-x-2">
                <a href="<?= base_url('customers/edit/' . $customer['id']) ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-edit mr-2"></i>
                    Edit
                </a>
                <a href="<?= base_url('customers') ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>
                <div class="space-y-3">
                    <div>
                        <span class="text-sm font-medium text-gray-600">Name:</span>
                        <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['customer_name']) ?></span>
                    </div>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Mobile:</span>
                        <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['mobile_number']) ?></span>
                    </div>
                    <?php if (!empty($customer['email'])): ?>
                        <div>
                            <span class="text-sm font-medium text-gray-600">Email:</span>
                            <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['email']) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($customer['address'])): ?>
                        <div>
                            <span class="text-sm font-medium text-gray-600">Address:</span>
                            <span class="ml-2 text-gray-900"><?= htmlspecialchars($customer['address']) ?></span>
                        </div>
                    <?php endif; ?>
                    <div>
                        <span class="text-sm font-medium text-gray-600">Status:</span>
                        <span class="ml-2 inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            <?= $customer['status'] == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                            <?= ucfirst($customer['status']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Financial Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-600">Total Credit:</span>
                        <span class="text-green-600 font-semibold">₹<?= number_format($summary['total_credit'], 2) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-600">Total Debit:</span>
                        <span class="text-red-600 font-semibold">₹<?= number_format($summary['total_debit'], 2) ?></span>
                    </div>
                    <div class="flex justify-between border-t pt-2">
                        <span class="text-sm font-medium text-gray-800">Current Balance:</span>
                        <?php 
                        $balance = $summary['balance'];
                        $balanceClass = $balance > 0 ? 'text-red-600' : ($balance < 0 ? 'text-green-600' : 'text-gray-600');
                        $balanceText = $balance > 0 ? 'Owes ₹' . number_format($balance, 2) : 
                                     ($balance < 0 ? 'Credit ₹' . number_format(abs($balance), 2) : '₹0.00');
                        ?>
                        <span class="font-bold <?= $balanceClass ?>"><?= $balanceText ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-600">Total Transactions:</span>
                        <span class="font-semibold"><?= $summary['total_transactions'] ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm font-medium text-gray-600">Total Vehicles:</span>
                        <span class="font-semibold"><?= $summary['total_vehicles'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex space-x-4">
            <a href="<?= base_url('customers/add_payment/' . $customer['id']) ?>" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-plus-circle mr-2"></i>
                Add Payment
            </a>
            <a href="<?= base_url('customers/add_charge/' . $customer['id']) ?>" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-minus-circle mr-2"></i>
                Add Charge
            </a>
        </div>
    </div>

    <!-- Transaction History -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold text-gray-800">Transaction History</h3>
            <div class="text-sm text-gray-600">
                Total: <?= $total_transactions ?> transactions
            </div>
        </div>

        <?php if (empty($transactions)): ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-receipt text-4xl mb-4"></i>
                <p>No transactions found for this customer.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php 
                        $running_balance = 0;
                        foreach ($transactions as $transaction): 
                            $running_balance += ($transaction['type'] == 'credit' ? $transaction['amount'] : -$transaction['amount']);
                        ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('M d, Y H:i', strtotime($transaction['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        <?= $transaction['type'] == 'credit' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                                        <?= ucfirst($transaction['type']) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?= htmlspecialchars($transaction['description']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= $transaction['vehicle_type'] ? htmlspecialchars($transaction['vehicle_type']) : '-' ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium 
                                    <?= $transaction['type'] == 'credit' ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $transaction['type'] == 'credit' ? '+' : '-' ?>₹<?= number_format($transaction['amount'], 2) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ₹<?= number_format($running_balance, 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="mt-6 flex justify-between items-center">
                    <div class="text-sm text-gray-700">
                        Showing <?= (($current_page - 1) * $per_page) + 1 ?> to <?= min($current_page * $per_page, $total_transactions) ?> of <?= $total_transactions ?> results
                    </div>
                    <div class="flex space-x-2">
                        <?php if ($current_page > 1): ?>
                            <a href="?page=<?= $current_page - 1 ?>" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Previous
                            </a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $current_page - 2); $i <= min($total_pages, $current_page + 2); $i++): ?>
                            <a href="?page=<?= $i ?>" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium <?= $i == $current_page ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-50' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                        
                        <?php if ($current_page < $total_pages): ?>
                            <a href="?page=<?= $current_page + 1 ?>" class="px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div> 