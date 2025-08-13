<?php
// All Customer Transaction History View
?>
<div class="bg-white rounded-lg shadow-md p-6">
    <!-- Header with Navigation -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
        <div class="mb-4 lg:mb-0">
            <div class="flex items-center space-x-4">
                <a href="<?= base_url('customers') ?>" class="text-gray-600 hover:text-gray-800 transition-colors duration-200">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">All Transaction History</h2>
                    <p class="text-gray-600">Complete transaction history across all customers</p>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-3">
            <a href="<?= base_url('customers') ?>" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-users mr-2"></i> All Customers
            </a>
            <a href="<?= base_url('customers/export_all_transactions?' . http_build_query($filters)) ?>" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                <i class="fas fa-download mr-2"></i> Export All
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Transactions -->
        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-6 shadow-md">
            <div class="flex items-center mb-4">
                <div class="bg-purple-500 rounded-full p-3 mr-4">
                    <i class="fas fa-list text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Total Transactions</h4>
                    <p class="text-sm text-gray-600">All time</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-2xl font-bold text-gray-800"><?= number_format($summary->total_transactions ?? 0) ?></p>
            </div>
        </div>

        <!-- Total Credit -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 shadow-md">
            <div class="flex items-center mb-4">
                <div class="bg-green-500 rounded-full p-3 mr-4">
                    <i class="fas fa-plus-circle text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Total Credit</h4>
                    <p class="text-sm text-gray-600">Payments received</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-2xl font-bold text-green-600">₹<?= number_format($summary->total_credit ?? 0, 2) ?></p>
            </div>
        </div>

        <!-- Total Debit -->
        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 shadow-md">
            <div class="flex items-center mb-4">
                <div class="bg-red-500 rounded-full p-3 mr-4">
                    <i class="fas fa-minus-circle text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Total Debit</h4>
                    <p class="text-sm text-gray-600">Charges/Expenses</p>
                </div>
            </div>
            <div class="space-y-2">
                <p class="text-2xl font-bold text-red-600">₹<?= number_format($summary->total_debit ?? 0, 2) ?></p>
            </div>
        </div>

        <!-- Net Amount -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 shadow-md">
            <div class="flex items-center mb-4">
                <div class="bg-blue-500 rounded-full p-3 mr-4">
                    <i class="fas fa-balance-scale text-white text-xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-800">Net Amount</h4>
                    <p class="text-sm text-gray-600">Credit - Debit</p>
                </div>
            </div>
            <div class="space-y-2">
                <?php 
                $netAmount = ($summary->net_amount ?? 0);
                $netClass = $netAmount > 0 ? 'text-green-600' : ($netAmount < 0 ? 'text-red-600' : 'text-gray-600');
                ?>
                <p class="text-2xl font-bold <?= $netClass ?>">₹<?= number_format(abs($netAmount), 2) ?></p>
                <p class="text-sm <?= $netClass ?>">
                    <?= $netAmount > 0 ? 'Net Credit' : ($netAmount < 0 ? 'Net Debit' : 'Balanced') ?>
                </p>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-gray-50 rounded-xl p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-filter mr-2 text-blue-600"></i>
            Filter Transactions
        </h3>
        

        
        <form id="transaction-filters" method="get" action="<?= base_url('customers/transaction_history') ?>" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <input type="hidden" name="page" value="<?= isset($current_page) ? (int)$current_page : 1 ?>">
            <input type="hidden" name="limit" value="<?= isset($per_page) ? (int)$per_page : 20 ?>">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="<?= isset($filters['search']) ? htmlspecialchars($filters['search']) : '' ?>" 
                       placeholder="Search customer, mobile, or description..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">All Types</option>
                    <option value="credit" <?= (isset($filters['type']) && $filters['type'] == 'credit') ? 'selected' : '' ?>>Credit (Payment)</option>
                    <option value="debit" <?= (isset($filters['type']) && $filters['type'] == 'debit') ? 'selected' : '' ?>>Debit (Charge)</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                <input type="date" name="date_from" value="<?= isset($filters['date_from']) ? htmlspecialchars($filters['date_from']) : '' ?>" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                <input type="date" name="date_to" value="<?= isset($filters['date_to']) ? htmlspecialchars($filters['date_to']) : '' ?>" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="flex items-end space-x-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-search mr-2"></i> Filter
                </button>
                <a href="<?= base_url('customers/transaction_history') ?>" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Enhanced Transactions Table with DataTables -->
    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table id="transactions-table" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date & Time</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Payment Method</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vehicle</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-receipt text-4xl text-gray-300 mb-2"></i>
                                    <p class="text-lg">No transactions found</p>
                                    <p class="text-sm text-gray-400">No transactions match your current filters.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $transaction): ?>
                            <?php 
                            $typeClass = $transaction['type'] == 'credit' ? 'text-green-600' : 'text-red-600';
                            $typeIcon = $transaction['type'] == 'credit' ? 'fa-plus-circle' : 'fa-minus-circle';
                            $amountPrefix = $transaction['type'] == 'credit' ? '+' : '-';
                            ?>
                            <tr class="hover:bg-gray-50 transition-colors duration-200">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        <a href="<?= base_url('customers/transactions/' . $transaction['customer_id']) ?>" 
                                           class="text-blue-600 hover:text-blue-900 transition-colors duration-200">
                                            <?= htmlspecialchars($transaction['customer_name']) ?>
                                        </a>
                                    </div>
                                    <div class="text-sm text-gray-500"><?= htmlspecialchars($transaction['mobile_number'] ?? 'N/A') ?></div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $typeClass ?>">
                                        <i class="fas <?= $typeIcon ?> mr-1"></i>
                                        <?php 
                                        if ($transaction['payment_method'] == 'material') {
                                            echo 'Material';
                                        } else {
                                            echo ucfirst($transaction['type']);
                                        }
                                        ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold <?= $typeClass ?>">
                                    <?= $amountPrefix ?>₹<?= number_format($transaction['amount'], 2) ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="max-w-xs truncate" title="<?= htmlspecialchars($transaction['description']) ?>">
                                        <?= htmlspecialchars($transaction['description']) ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?php 
                                    $paymentMethod = $transaction['payment_method'] ?? 'N/A';
                                    if ($paymentMethod == 'material') {
                                        echo 'Material';
                                    } else {
                                        echo ucfirst($paymentMethod);
                                    }
                                    ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <?= htmlspecialchars($transaction['vehicle_type'] ?? 'N/A') ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="<?= base_url('customers/transaction_detail/' . $transaction['id']) ?>" 
                                           class="action-icon view"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('customers/edit_transaction/' . $transaction['id']) ?>" 
                                           class="action-icon edit"
                                           title="Edit Transaction">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="deleteTransaction(<?= $transaction['id'] ?>)" 
                                                class="action-icon delete"
                                                title="Delete Transaction">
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

<!-- Delete Transaction Confirmation Modal -->
<div id="delete-transaction-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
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
                    Are you sure you want to delete this transaction?
                </p>
                <div class="mt-3 bg-red-50 p-3 rounded-lg">
                    <p class="text-gray-600 text-sm">
                        <i class="fas fa-info-circle text-red-500 mr-2"></i>
                        Transaction details: <strong id="transaction-details"></strong>
                    </p>
                    <p class="text-gray-600 text-sm mt-2">
                        This will permanently remove the transaction from the system.
                    </p>
                </div>
            </div>
            
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteTransactionModal()" 
                    class="px-6 py-3 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                    Cancel
                </button>
                <button type="button" onclick="confirmDeleteTransaction()"
                    class="px-6 py-3 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i> Delete Transaction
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
}

@media (max-width: 640px) {
    .action-icon {
        width: 40px;
        height: 40px;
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
    var table = $('#transactions-table').DataTable({
        responsive: true,
        pageLength: 10,
        order: [[0, 'desc']], // Sort by date descending
        dom: '<"flex flex-col lg:flex-row lg:items-center lg:justify-between"lf>rtip',
        language: {
            search: "Search transactions:",
            lengthMenu: "Show _MENU_ transactions per page",
            info: "Showing _START_ to _END_ of _TOTAL_ transactions",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        },
        columnDefs: [
            {
                targets: [0], // Date column
                type: 'date-euro'
            },
            {
                targets: [3], // Amount column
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

    // Auto-submit filters
    $('#transaction-filters select, #transaction-filters input[type="date"]').on('change', function() {
        $('#transaction-filters').submit();
    });
});

// Delete transaction function
function deleteTransaction(transactionId) {
    // Store transaction ID in modal data
    $('#delete-transaction-modal').data('transaction-id', transactionId);
    
    // Fetch transaction details to display in the modal
    $.ajax({
        url: '<?= base_url('customers/ajax_get_transaction_details') ?>',
        type: 'POST',
        data: { transaction_id: transactionId },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.data) {
                var data = response.data;
                var detailsText = '';
                
                // Build a more readable details string
                if (data.created_at && data.created_at !== 'N/A') {
                    detailsText += 'Date: ' + data.created_at;
                }
                if (data.type && data.type !== 'N/A') {
                    detailsText += (detailsText ? ', ' : '') + 'Type: ' + data.type;
                }
                if (data.amount && data.amount !== '0.00') {
                    detailsText += (detailsText ? ', ' : '') + 'Amount: ₹' + data.amount;
                }
                if (data.description && data.description !== 'No description') {
                    var desc = data.description.length > 50 ? data.description.substring(0, 50) + '...' : data.description;
                    detailsText += (detailsText ? ', ' : '') + 'Description: ' + desc;
                }
                
                $('#transaction-details').text(detailsText || 'Transaction ID: ' + transactionId);
                $('#delete-transaction-modal').show();
            } else {
                $('#transaction-details').text('Transaction ID: ' + transactionId);
                $('#delete-transaction-modal').show();
            }
        },
        error: function() {
            $('#transaction-details').text('Transaction ID: ' + transactionId);
            $('#delete-transaction-modal').show();
        }
    });
}

function closeDeleteTransactionModal() {
    $('#delete-transaction-modal').hide();
    $('#delete-transaction-modal').removeData('transaction-id');
}

function confirmDeleteTransaction() {
    var transactionId = $('#delete-transaction-modal').data('transaction-id');
    if (!transactionId) {
        alert('Transaction ID not found.');
        return;
    }

    $.ajax({
        url: '<?= base_url('customers/ajax_delete_transaction') ?>',
        type: 'POST',
        data: { transaction_id: transactionId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                closeDeleteTransactionModal();
                location.reload();
            } else {
                alert('Error: ' + response.message);
            }
        },
        error: function() {
            alert('An error occurred while deleting the transaction.');
        }
    });
}

// Close modal when clicking outside
$(document).on('click', '#delete-transaction-modal', function(e) {
    if (e.target.id === 'delete-transaction-modal') {
        closeDeleteTransactionModal();
    }
});

// Close modal on Escape key
$(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $('#delete-transaction-modal').is(':visible')) {
        closeDeleteTransactionModal();
    }
});
</script>
