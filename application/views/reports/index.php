

<style>
    /* Table styling */
    #reports-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    #reports-table th {
        background-color: #f9fafb;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 16px;
        text-align: left;
        font-weight: 600;
        color: #374151;
    }
    
    #reports-table td {
        padding: 12px 16px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    #reports-table tbody tr:hover {
        background-color: #f9fafb;
    }
    
    /* Pagination styling */
    .pagination-link {
        transition: all 0.2s;
    }
    
    .pagination-link:hover {
        transform: translateY(-1px);
    }
</style>

<div class="px-4 py-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-4 space-y-4 lg:space-y-0">
            <div class="flex items-center space-x-2">
                <i class="fas fa-chart-bar text-blue-600 text-2xl"></i>
                <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
            </div>
            
            <!-- Search and Export Section - Responsive -->
            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <!-- Search Section -->
                <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                    <input type="text" id="search-input" placeholder="Search by vehicle number, customer..." value="<?= isset($filters['search']) ? htmlspecialchars($filters['search']) : '' ?>" class="border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 w-full sm:w-64">
                    <div class="flex gap-2">
                        <button type="button" id="search-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm flex-1 sm:flex-none">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                        <?php if (!empty($filters['search'])): ?>
                            <button type="button" id="clear-search-btn" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm flex-1 sm:flex-none">
                                <i class="fas fa-times mr-1"></i> Clear
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Export Section -->
                <div class="flex gap-2 w-full sm:w-auto">
                    <a href="<?= site_url('reports/export_excel?' . http_build_query($filters ?? [])) ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center justify-center text-sm font-medium flex-1 sm:flex-none">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </a>
                    <a href="<?= site_url('reports/export_pdf?' . http_build_query($filters ?? [])) ?>" class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded flex items-center justify-center text-sm font-medium flex-1 sm:flex-none">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </a>
                </div>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <div class="flex items-center mb-4">
                <i class="fas fa-filter text-gray-500 mr-2"></i>
                <span class="font-semibold text-gray-700">Filter Records</span>
            </div>
            <form class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end" method="get" action="">
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Start Date</label>
                    <input type="date" name="start_date" value="<?= isset($filters['start_date']) ? htmlspecialchars($filters['start_date']) : '' ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">End Date</label>
                    <input type="date" name="end_date" value="<?= isset($filters['end_date']) ? htmlspecialchars($filters['end_date']) : '' ?>" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" />
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Vehicle Type</label>
                    <select name="vehicle_type" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option <?= (!isset($filters['vehicle_type']) || $filters['vehicle_type'] == 'All Types') ? 'selected' : '' ?>>All Types</option>
                        <option value="Car" <?= (isset($filters['vehicle_type']) && $filters['vehicle_type'] == 'Car') ? 'selected' : '' ?>>Car</option>
                        <option value="Bike" <?= (isset($filters['vehicle_type']) && $filters['vehicle_type'] == 'Bike') ? 'selected' : '' ?>>Bike</option>
                        <option value="Auto" <?= (isset($filters['vehicle_type']) && $filters['vehicle_type'] == 'Auto') ? 'selected' : '' ?>>Auto</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Payment Status</label>
                    <select name="payment_status" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option <?= (!isset($filters['payment_status']) || $filters['payment_status'] == 'All Status') ? 'selected' : '' ?>>All Status</option>
                        <option value="Paid" <?= (isset($filters['payment_status']) && $filters['payment_status'] == 'Paid') ? 'selected' : '' ?>>Paid</option>
                        <option value="Unpaid" <?= (isset($filters['payment_status']) && $filters['payment_status'] == 'Unpaid') ? 'selected' : '' ?>>Unpaid</option>
                    </select>
                </div>
                <div class="flex space-x-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center justify-center font-medium flex-1 sm:flex-none">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="<?= site_url('reports') ?>" class="border border-gray-300 text-gray-700 px-4 py-2 rounded flex items-center justify-center font-medium flex-1 sm:flex-none">
                        <i class="fas fa-times mr-2"></i>Clear
                    </a>
                </div>
            </form>
        </div>
        <?php if (!empty($summary)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 mb-2">Total Records</div>
                <div class="text-2xl font-bold text-blue-600"><?= (int)$summary['total_records'] ?></div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 mb-2">Total Amount</div>
                <div class="text-2xl font-bold text-blue-600">₹ <?= number_format($summary['total_amount'], 2) ?></div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 mb-2">Paid Amount</div>
                <div class="text-2xl font-bold text-green-600">₹ <?= number_format($summary['paid_amount'], 2) ?></div>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 mb-2">Unpaid Amount</div>
                <div class="text-2xl font-bold text-red-500">₹ <?= number_format($summary['unpaid_amount'], 2) ?></div>
            </div>
        </div>
        <?php endif; ?>
        <div class="bg-white shadow rounded-lg p-4">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="reports-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody id="reports-tbody" class="bg-white divide-y divide-gray-200">
                    <?php if (empty($results)): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                No reports found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['vehicle_type']) ?></td>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['customer_name']) ?></td>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['mobile_number']) ?></td>
                                <td class="px-4 py-2 text-sm text-gray-900"><strong>₹<?= number_format($row['amount'], 2) ?></strong></td>
                                <td class="px-4 py-2 text-sm text-gray-900">
                                    <span class="status-badge <?= $row['payment_status'] == 'Paid' ? 'status-paid' : 'status-unpaid' ?>">
                                        <?= htmlspecialchars($row['payment_status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-900"><?= date('d/m/Y', strtotime($row['entry_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
            <!-- Pagination Container -->
            <div class="pagination-container mt-6">
                <?php if (isset($total_pages) && $total_pages > 1): ?>
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="text-sm text-gray-600 text-center sm:text-left">
                        Showing <?= (($current_page - 1) * $per_page) + 1 ?> to <?= min($current_page * $per_page, $total_records) ?> of <?= $total_records ?> records
                    </div>
                    <div class="flex items-center space-x-2 flex-wrap justify-center">
                        <!-- Previous Page -->
                        <?php if ($current_page > 1): ?>
                            <button class="pagination-btn px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" data-page="<?= $current_page - 1 ?>">
                                <i class="fas fa-chevron-left mr-1"></i> Previous
                            </button>
                        <?php endif; ?>
                        
                        <!-- Page Numbers -->
                        <div class="flex space-x-1">
                            <?php
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);
                            
                            if ($start_page > 1): ?>
                                <button class="pagination-btn px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" data-page="1">
                                    1
                                </button>
                                <?php if ($start_page > 2): ?>
                                    <span class="px-3 py-2 text-sm text-gray-500">...</span>
                                <?php endif; ?>
                            <?php endif; ?>
                            
                            <?php for ($p = $start_page; $p <= $end_page; $p++): ?>
                                <button class="pagination-btn px-3 py-2 text-sm font-medium rounded-md <?= $p == $current_page ? 'bg-blue-600 text-white' : 'text-gray-500 bg-white border border-gray-300 hover:bg-gray-50' ?>" data-page="<?= $p ?>">
                                    <?= $p ?>
                                </button>
                            <?php endfor; ?>
                            
                            <?php if ($end_page < $total_pages): ?>
                                <?php if ($end_page < $total_pages - 1): ?>
                                    <span class="px-3 py-2 text-sm text-gray-500">...</span>
                                <?php endif; ?>
                                <button class="pagination-btn px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" data-page="<?= $total_pages ?>">
                                    <?= $total_pages ?>
                                </button>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Next Page -->
                        <?php if ($current_page < $total_pages): ?>
                            <button class="pagination-btn px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50" data-page="<?= $current_page + 1 ?>">
                                Next <i class="fas fa-chevron-right ml-1"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
    /* Status badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-paid {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-unpaid {
        background-color: #fee2e2;
        color: #991b1b;
    }
    </style>

    <script>
    $(document).ready(function() {
        // Search functionality
        $('#search-btn').on('click', function() {
            loadReports(1);
        });
        
        // Clear search functionality
        $('#clear-search-btn').on('click', function() {
            $('#search-input').val('');
            loadReports(1);
        });
        
        // Search on Enter key
        $('#search-input').on('keypress', function(e) {
            if (e.which == 13) {
                loadReports(1);
            }
        });
    });

    // Function to load reports via AJAX
    function loadReports(page) {
        var search = $('#search-input').val();
        var url = '<?= base_url('reports/ajax_list') ?>?page=' + page + '&limit=10';
        if (search) {
            url += '&search=' + encodeURIComponent(search);
        }
        
        $.get(url, function(res) {
            if (res.table) {
                $('#reports-tbody').html(res.table);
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
        loadReports(page);
    });
    </script>

    <!-- jQuery for basic functionality -->
    <script>
    $(document).ready(function() {
        // Auto-submit form when limit changes
        $('select[name="limit"]').on('change', function() {
            $(this).closest('form').submit();
        });
        
        // Add some basic table styling
        $('#reports-table').addClass('w-full');
    });
    </script>

 