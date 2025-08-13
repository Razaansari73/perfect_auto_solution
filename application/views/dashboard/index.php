<style>
/* Custom Dashboard Styles */
.dashboard-container {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
    padding: 2rem;
}

.stat-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.gradient-text {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.chart-container {
    position: relative;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    padding: 1rem;
}

.table-hover tr:hover {
    background-color: rgba(59, 130, 246, 0.05);
    transition: background-color 0.2s ease;
}

.progress-bar {
    background: linear-gradient(90deg, #3B82F6 0%, #1D4ED8 100%);
    border-radius: 9999px;
    transition: width 0.3s ease;
}

.badge {
    display: inline-flex;
    align-items: center;
    padding: 0.25rem 0.75rem;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.badge-blue {
    background-color: #DBEAFE;
    color: #1E40AF;
}

.badge-green {
    background-color: #D1FAE5;
    color: #065F46;
}

.badge-purple {
    background-color: #E9D5FF;
    color: #7C3AED;
}

.badge-orange {
    background-color: #FED7AA;
    color: #C2410C;
}

/* Animation for cards */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .dashboard-container {
        padding: 1rem;
    }
    
    .stat-card {
        margin-bottom: 1rem;
    }
    
    .chart-container {
        height: 300px !important;
    }
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>

<!-- Dashboard Header -->
<!-- <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg shadow-lg mb-8 animate-fade-in-up">
    <div class="px-8 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">Business Dashboard</h1>
                <p class="text-blue-100 text-lg">Perfect Auto Solution - Complete Business Overview</p>
            </div>
            <div class="text-right">
                <div class="text-blue-100 text-sm">Welcome back,</div>
                <div class="text-white font-semibold text-lg"><?= $user['name'] ?? 'Admin' ?></div>
                <div class="text-blue-100 text-sm"><?= date('l, F j, Y') ?></div>
            </div>
        </div>
    </div>
</div> -->

<!-- Quick Stats Overview -->
<div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500 stat-card animate-fade-in-up" style="animation-delay: 0.1s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-900">₹<?= number_format(($summary['paidAmount'] ?? 0) + ($customer_summary['total_credit'] ?? 0), 2) ?></p>
                <p class="text-xs text-green-600 mt-1">Total revenue collected</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Customers -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 stat-card animate-fade-in-up" style="animation-delay: 0.2s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Customers</p>
                <p class="text-2xl font-bold text-gray-900"><?= $customer_summary['total_customers'] ?? 0 ?></p>
                <p class="text-xs text-blue-600 mt-1">Total registered customers</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-users text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Vehicles -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500 stat-card animate-fade-in-up" style="animation-delay: 0.3s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Total Vehicles</p>
                <p class="text-2xl font-bold text-gray-900"><?= $summary['totalVehicles'] ?? 0 ?></p>
                <p class="text-xs text-purple-600 mt-1">Total vehicles registered</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-car text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Pending Amount -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500 stat-card animate-fade-in-up" style="animation-delay: 0.4s;">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600 mb-1">Pending Amount</p>
                <p class="text-2xl font-bold text-gray-900">₹<?= number_format(($summary['unpaidAmount'] ?? 0) + ($customer_summary['total_debit'] ?? 0), 2) ?></p>
                <p class="text-xs text-orange-600 mt-1">Total pending amounts</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-exclamation-triangle text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="bg-white rounded-xl shadow-lg mb-8">
    <div class="border-b border-gray-200">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
            <button class="py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600 transition-colors" id="tab-daily-btn">
                <i class="fas fa-calendar-day mr-2"></i>Daily Overview
            </button>
            <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors" id="tab-weekly-btn">
                <i class="fas fa-calendar-week mr-2"></i>Weekly Analysis
            </button>
            <button class="py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors" id="tab-monthly-btn">
                <i class="fas fa-calendar-alt mr-2"></i>Monthly Report
            </button>
        </nav>
    </div>

    <!-- Daily Tab Content -->
    <div id="tab-daily" class="tab-pane p-6">
        <!-- Date Filter -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                    <label class="text-sm font-medium text-gray-700">Select Date:</label>
                    <input type="date" name="date" id="daily-date" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="<?= isset($date) ? htmlspecialchars($date) : date('Y-m-d') ?>">
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <button type="button" id="daily-excel" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i>
                        <span class="hidden sm:inline">Export Excel</span>
                        <span class="sm:hidden">Excel</span>
                    </button>
                    <button type="button" id="daily-pdf" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i>
                        <span class="hidden sm:inline">Export PDF</span>
                        <span class="sm:hidden">PDF</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Vehicle Statistics Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-car mr-2 text-blue-600"></i>Vehicle Performance
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6" id="daily-summary-cards">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium mb-1">Total Vehicles</p>
                            <p class="text-3xl font-bold" id="daily-total-vehicles"><?= isset($summary['totalVehicles']) ? (int)$summary['totalVehicles'] : 0 ?></p>
                        </div>
                        <div class="bg-blue-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-car text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium mb-1">Paid Amount</p>
                            <p class="text-3xl font-bold" id="daily-paid-amount">₹<?= number_format($summary['paidAmount'] ?? 0, 2) ?></p>
                        </div>
                        <div class="bg-green-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-check-circle text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-yellow-100 text-sm font-medium mb-1">Unpaid Amount</p>
                            <p class="text-3xl font-bold" id="daily-unpaid-amount">₹<?= number_format($summary['unpaidAmount'] ?? 0, 2) ?></p>
                        </div>
                        <div class="bg-yellow-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-exclamation-circle text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-cyan-100 text-sm font-medium mb-1">Profit</p>
                            <p class="text-3xl font-bold" id="daily-profit">₹<?= number_format($summary['profit'] ?? 0, 2) ?></p>
                        </div>
                        <div class="bg-cyan-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-coins text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Statistics Cards -->
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-users mr-2 text-purple-600"></i>Customer Analytics
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6" id="daily-customer-summary-cards">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-purple-100 text-sm font-medium mb-1">Total Customers</p>
                            <p class="text-3xl font-bold" id="daily-total-customers"><?= isset($customer_summary['total_customers']) ? (int)$customer_summary['total_customers'] : 0 ?></p>
                        </div>
                        <div class="bg-purple-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-indigo-100 text-sm font-medium mb-1">Transactions</p>
                            <p class="text-3xl font-bold" id="daily-total-transactions"><?= isset($customer_summary['total_transactions']) ? (int)$customer_summary['total_transactions'] : 0 ?></p>
                        </div>
                        <div class="bg-indigo-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-exchange-alt text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-pink-100 text-sm font-medium mb-1">Net Amount</p>
                            <p class="text-3xl font-bold" id="daily-net-amount">₹<?= isset($customer_summary['net_amount']) ? number_format($customer_summary['net_amount'], 2) : '0.00' ?></p>
                        </div>
                        <div class="bg-pink-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-chart-line text-2xl"></i>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-orange-100 text-sm font-medium mb-1">Active Balances</p>
                            <p class="text-3xl font-bold" id="daily-active-balances"><?= isset($customer_summary['balance_stats']['positive_balance']) ? (int)$customer_summary['balance_stats']['positive_balance'] : 0 ?></p>
                        </div>
                        <div class="bg-orange-400 bg-opacity-30 p-3 rounded-full">
                            <i class="fas fa-wallet text-2xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Vehicle Chart -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Vehicle Distribution</h3>
                    <div class="flex space-x-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-car mr-1"></i>By Type
                        </span>
                    </div>
                </div>
                <div class="chart-container" style="height: 350px;">
                    <canvas id="vehicleChart"></canvas>
                </div>
            </div>

            <!-- Customer Chart -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900">Customer Balance Status</h3>
                    <div class="flex space-x-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            <i class="fas fa-users mr-1"></i>By Balance
                        </span>
                    </div>
                </div>
                <div class="chart-container" style="height: 350px;">
                    <canvas id="customerChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Tab Content -->
    <div id="tab-weekly" class="tab-pane hidden p-6">
        <!-- Week Filter -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
                    <label class="text-sm font-medium text-gray-700">Week Ending:</label>
                    <input type="date" name="week_ending" id="weekly-ending-date" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="<?= isset($week_ending) ? htmlspecialchars($week_ending) : date('Y-m-d') ?>">
                </div>
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <button type="button" id="weekly-excel" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center justify-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i>
                        <span class="hidden sm:inline">Export Excel</span>
                        <span class="sm:hidden">Excel</span>
                    </button>
                    <button type="button" id="weekly-pdf" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center justify-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i>
                        <span class="hidden sm:inline">Export PDF</span>
                        <span class="sm:hidden">PDF</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Weekly Statistics Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Vehicle Statistics -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-car mr-2 text-blue-600"></i>Vehicle Performance
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicles</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unpaid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profit</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="weekly-table-body">
                            <?php if (!empty($weekly_stats)): foreach ($weekly_stats as $row): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?= htmlspecialchars($row['date']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= (int)$row['total_vehicles'] ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900">₹<?= number_format($row['total_amount'], 2) ?></td>
                                    <td class="px-6 py-4 text-sm text-green-600 font-medium">₹<?= number_format($row['paid_amount'], 2) ?></td>
                                    <td class="px-6 py-4 text-sm text-red-600 font-medium">₹<?= number_format($row['unpaid_amount'], 2) ?></td>
                                    <td class="px-6 py-4 text-sm text-blue-600 font-medium">₹<?= number_format($row['profit'], 2) ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Customer Statistics -->
            <div class="bg-white rounded-xl shadow-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-users mr-2 text-purple-600"></i>Customer Analytics
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customers</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transactions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Credit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Debit</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Net</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="weekly-customer-table-body">
                            <?php if (!empty($weekly_customer_stats)): foreach ($weekly_customer_stats as $row): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?= htmlspecialchars($row['date']) ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= (int)$row['total_customers'] ?></td>
                                    <td class="px-6 py-4 text-sm text-gray-900"><?= (int)$row['total_transactions'] ?></td>
                                    <td class="px-6 py-4 text-sm text-green-600 font-medium">₹<?= number_format($row['total_credit'], 2) ?></td>
                                    <td class="px-6 py-4 text-sm text-red-600 font-medium">₹<?= number_format($row['total_debit'], 2) ?></td>
                                    <td class="px-6 py-4 text-sm text-blue-600 font-medium">₹<?= number_format($row['total_credit'] - $row['total_debit'], 2) ?></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Weekly Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Weekly Trends</h3>
                <div class="flex space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-line mr-1"></i>Performance
                    </span>
                </div>
            </div>
            <div class="chart-container" style="height: 400px;">
                <canvas id="weekly-chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Tab Content -->
    <div id="tab-monthly" class="tab-pane hidden p-6">
        <!-- Month Filter -->
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <label class="text-sm font-medium text-gray-700">Month:</label>
                    <select name="month" id="monthly-month" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <?php foreach (range(1, 12) as $m): ?>
                            <option value="<?= $m ?>" <?= (isset($month) && $month == $m) ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <label class="text-sm font-medium text-gray-700">Year:</label>
                    <select name="year" id="monthly-year" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <?php for ($y = date('Y')-5; $y <= date('Y')+1; $y++): ?>
                            <option value="<?= $y ?>" <?= (isset($year) && $year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="flex space-x-3">
                    <button type="button" id="monthly-excel" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-excel mr-2"></i>Export Excel
                    </button>
                    <button type="button" id="monthly-pdf" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center text-sm font-medium transition-colors">
                        <i class="fas fa-file-pdf mr-2"></i>Export PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Monthly Summary Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Vehicle Summary -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-car mr-2 text-blue-600"></i>Vehicle Summary
                    </h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        Monthly
                    </span>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Total Vehicles:</span>
                        <span class="font-semibold text-gray-900" id="monthly-total-vehicles"><?= (int)$monthly_summary['total_vehicles'] ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Total Amount:</span>
                        <span class="font-semibold text-gray-900" id="monthly-total-amount">₹<?= number_format($monthly_summary['total_amount'], 2) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Paid Amount:</span>
                        <span class="font-semibold text-green-600" id="monthly-paid-amount">₹<?= number_format($monthly_summary['paid_amount'], 2) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Unpaid Amount:</span>
                        <span class="font-semibold text-red-600" id="monthly-unpaid-amount">₹<?= number_format($monthly_summary['unpaid_amount'], 2) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-gray-600">Profit:</span>
                        <span class="font-semibold text-blue-600" id="monthly-profit">₹<?= number_format($monthly_summary['profit'], 2) ?></span>
                    </div>
                </div>
            </div>

            <!-- Customer Summary -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-users mr-2 text-purple-600"></i>Customer Summary
                    </h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        Monthly
                    </span>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Total Customers:</span>
                        <span class="font-semibold text-gray-900" id="monthly-total-customers"><?= (int)$monthly_customer_summary['total_customers'] ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">First Half:</span>
                        <span class="font-semibold text-gray-900" id="monthly-first-half"><?= (int)$monthly_customer_summary['first_half'] ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Second Half:</span>
                        <span class="font-semibold text-gray-900" id="monthly-second-half"><?= (int)$monthly_customer_summary['second_half'] ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Total Credit:</span>
                        <span class="font-semibold text-green-600" id="monthly-total-credit">₹<?= number_format($monthly_customer_summary['total_credit'], 2) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-gray-100">
                        <span class="text-gray-600">Total Debit:</span>
                        <span class="font-semibold text-red-600" id="monthly-total-debit">₹<?= number_format($monthly_customer_summary['total_debit'], 2) ?></span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-gray-600">Net Amount:</span>
                        <span class="font-semibold text-blue-600" id="monthly-net-amount">₹<?= number_format($monthly_customer_summary['total_credit'] - $monthly_customer_summary['total_debit'], 2) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicle Type Distribution -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Vehicle Type Distribution</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                    <i class="fas fa-chart-pie mr-1"></i>Breakdown
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Count</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Percentage</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="monthly-table-body">
                        <?php 
                        $total_vehicles = array_sum($monthly_vehicle_counts);
                        foreach ($monthly_vehicle_counts as $type => $count): 
                            $percentage = $total_vehicles > 0 ? round(($count / $total_vehicles) * 100, 1) : 0;
                        ?>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-gray-900 font-medium"><?= htmlspecialchars($type) ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900"><?= (int)$count ?></td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <div class="flex items-center">
                                        <div class="w-16 bg-gray-200 rounded-full h-2 mr-3">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: <?= $percentage ?>%"></div>
                                        </div>
                                        <span class="text-sm text-gray-600"><?= $percentage ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Monthly Chart -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Monthly Performance</h3>
                <div class="flex space-x-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        <i class="fas fa-chart-bar mr-1"></i>Overview
                    </span>
                </div>
            </div>
            <div class="chart-container" style="height: 400px;">
                <canvas id="monthly-chart"></canvas>
            </div>
        </div>
    </div>

<script>
// Global chart loading functions
function loadDailyChart() {
    
    // Check if Chart.js is available
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded');
        return;
    }
    
    const canvas = document.getElementById('vehicleChart');
    if (!canvas) {
        console.log('Daily chart canvas not found');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Destroy existing chart if it exists and has destroy method
    if (window.vehicleChart && typeof window.vehicleChart.destroy === 'function') {
        window.vehicleChart.destroy();
    }

    // Get vehicle data with fallback
    const vehicleData = <?= json_encode(isset($summary['vehicleCounts']) ? $summary['vehicleCounts'] : []) ?> || {};
    
    // Ensure we have valid data - if no data, show zeros but still display the chart
    const carCount = parseInt(vehicleData.Car) || 0;
    const bikeCount = parseInt(vehicleData.Bike) || 0;
    const autoCount = parseInt(vehicleData.Auto) || 0;
    
    console.log('Vehicle data:', vehicleData);
    console.log('Chart data:', [carCount, bikeCount, autoCount]);
    console.log('Summary data:', <?= json_encode($summary ?? []) ?>);
    
    // Remove any existing "no data" message first
    const chartContainer = canvas.parentElement;
    const existingNoDataMsg = chartContainer.querySelector('.no-data-message');
    if (existingNoDataMsg) {
        existingNoDataMsg.remove();
    }
    
    try {
        window.vehicleChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Cars', 'Bikes', 'Autos'],
                datasets: [{
                    label: 'Vehicle Count',
                    data: [carCount, bikeCount, autoCount],
                    backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: true },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        precision: 0,
                        ticks: {
                            stepSize: 1
                        }
                    } 
                }
            }
        });
        
        // Add a message if no data
        if (carCount === 0 && bikeCount === 0 && autoCount === 0) {
            const chartContainer = canvas.parentElement;
            const noDataMsg = document.createElement('div');
            noDataMsg.className = 'absolute inset-0 flex items-center justify-center text-gray-500 text-lg no-data-message';
            noDataMsg.textContent = 'No vehicle data available for this date';
            noDataMsg.style.pointerEvents = 'none';
            chartContainer.style.position = 'relative';
            chartContainer.appendChild(noDataMsg);
        }
    } catch (error) {
        console.error('Error creating chart:', error);
    }
}

function loadDailyCustomerChart() {
    // Check if Chart.js is available
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded');
        return;
    }
    
    const canvas = document.getElementById('customerChart');
    if (!canvas) {
        console.log('Daily customer chart canvas not found');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Destroy existing chart if it exists and has destroy method
    if (window.customerChart && typeof window.customerChart.destroy === 'function') {
        window.customerChart.destroy();
    }

    // Get customer data with fallback
    const customerData = <?= json_encode(isset($customer_summary) ? $customer_summary : []) ?> || {};
    const balanceStats = customerData.balance_stats || {};
    
    // Ensure we have valid data
    const positiveBalance = parseInt(balanceStats.positive_balance) || 0;
    const negativeBalance = parseInt(balanceStats.negative_balance) || 0;
    const zeroBalance = parseInt(balanceStats.zero_balance) || 0;
    
    // Remove any existing "no data" message first
    const chartContainer = canvas.parentElement;
    const existingNoDataMsg = chartContainer.querySelector('.no-data-message');
    if (existingNoDataMsg) {
        existingNoDataMsg.remove();
    }
    
    try {
        window.customerChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Positive Balance', 'Negative Balance', 'Zero Balance'],
                datasets: [{
                    data: [positiveBalance, negativeBalance, zeroBalance],
                    backgroundColor: ['#10B981', '#EF4444', '#6B7280'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { 
                        display: true,
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
        
        // Add a message if no data
        if (positiveBalance === 0 && negativeBalance === 0 && zeroBalance === 0) {
            const chartContainer = canvas.parentElement;
            const noDataMsg = document.createElement('div');
            noDataMsg.className = 'absolute inset-0 flex items-center justify-center text-gray-500 text-lg no-data-message';
            noDataMsg.textContent = 'No customer balance data available for this date';
            noDataMsg.style.pointerEvents = 'none';
            chartContainer.style.position = 'relative';
            chartContainer.appendChild(noDataMsg);
        }
    } catch (error) {
        console.error('Error creating customer chart:', error);
    }
}

function loadWeeklyChart() {
    // Check if Chart.js is available
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded');
        return;
    }
    
    const canvas = document.getElementById('weekly-chart');
    if (!canvas) {
        console.log('Weekly chart canvas not found');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Destroy existing chart if it exists and has destroy method
    if (window.weeklyChart && typeof window.weeklyChart.destroy === 'function') {
        window.weeklyChart.destroy();
    }

    // Load weekly data via AJAX
    $.get('<?= site_url('dashboard/weekly_stats') ?>', function(response) {
        if (response && response.weekly_stats && response.weekly_stats.length > 0) {
            const data = response.weekly_stats;
            const labels = data.map(item => item.date);
            const amounts = data.map(item => parseFloat(item.total_amount || 0));
            const vehicles = data.map(item => parseInt(item.total_vehicles || 0));

            window.weeklyChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total Amount',
                        data: amounts,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }, {
                        label: 'Total Vehicles',
                        data: vehicles,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true } },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Amount (₹)'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Vehicles'
                            },
                            grid: {
                                drawOnChartArea: false,
                            },
                        }
                    }
                }
            });
        } else {
            // Show empty chart with message
            window.weeklyChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['No Data'],
                    datasets: [{
                        label: 'No Data Available',
                        data: [0],
                        borderColor: '#9CA3AF',
                        backgroundColor: 'rgba(156, 163, 175, 0.1)',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true } },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }
    }, 'json').fail(function(xhr, status, error) {
        console.log('Weekly chart AJAX error:', error);
    });
}

function loadMonthlyChart() {
    // Check if Chart.js is available
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded');
        return;
    }
    
    const canvas = document.getElementById('monthly-chart');
    if (!canvas) {
        console.log('Monthly chart canvas not found');
        return;
    }
    
    const ctx = canvas.getContext('2d');
    
    // Destroy existing chart if it exists and has destroy method
    if (window.monthlyChart && typeof window.monthlyChart.destroy === 'function') {
        window.monthlyChart.destroy();
    }

    // Load monthly data via AJAX
    $.get('<?= site_url('dashboard/monthly_stats') ?>', function(response) {
        if (response && response.monthly_vehicle_counts && response.monthly_summary) {
            const vehicleTypes = Object.keys(response.monthly_vehicle_counts);
            const vehicleCounts = Object.values(response.monthly_vehicle_counts);

            window.monthlyChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: vehicleTypes,
                    datasets: [{
                        label: 'Vehicle Count',
                        data: vehicleCounts,
                        backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'],
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true } },
                    scales: { 
                        y: { 
                            beginAtZero: true, 
                            precision: 0,
                            title: {
                                display: true,
                                text: 'Number of Vehicles'
                            }
                        } 
                    }
                }
            });
        } else {
            // Show empty chart with message
            window.monthlyChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['No Data'],
                    datasets: [{
                        label: 'No Data Available',
                        data: [0],
                        backgroundColor: '#9CA3AF',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: true } },
                    scales: { 
                        y: { 
                            beginAtZero: true, 
                            precision: 0,
                            title: {
                                display: true,
                                text: 'Number of Vehicles'
                            }
                        } 
                    }
                }
            });
        }
    }, 'json').fail(function(xhr, status, error) {
        console.log('Monthly chart AJAX error:', error);
    });
}

// Function to update daily chart with new data
function updateDailyChart(vehicleCounts) {
    if (window.vehicleChart) {
        const carCount = parseInt(vehicleCounts.Car) || 0;
        const bikeCount = parseInt(vehicleCounts.Bike) || 0;
        const autoCount = parseInt(vehicleCounts.Auto) || 0;
        
        window.vehicleChart.data.datasets[0].data = [carCount, bikeCount, autoCount];
        window.vehicleChart.update();
        
        // Remove "no data" message if data exists
        const canvas = document.getElementById('vehicleChart');
        if (canvas) {
            const chartContainer = canvas.parentElement;
            const existingNoDataMsg = chartContainer.querySelector('.no-data-message');
            if (existingNoDataMsg && (carCount > 0 || bikeCount > 0 || autoCount > 0)) {
                existingNoDataMsg.remove();
            }
        }
    }
}

// Function to update daily customer chart with new data
function updateDailyCustomerChart(balanceStats) {
    if (window.customerChart) {
        const positiveBalance = parseInt(balanceStats.positive_balance) || 0;
        const negativeBalance = parseInt(balanceStats.negative_balance) || 0;
        const zeroBalance = parseInt(balanceStats.zero_balance) || 0;
        
        window.customerChart.data.datasets[0].data = [positiveBalance, negativeBalance, zeroBalance];
        window.customerChart.update();
        
        // Remove "no data" message if data exists
        const canvas = document.getElementById('customerChart');
        if (canvas) {
            const chartContainer = canvas.parentElement;
            const existingNoDataMsg = chartContainer.querySelector('.no-data-message');
            if (existingNoDataMsg && (positiveBalance > 0 || negativeBalance > 0 || zeroBalance > 0)) {
                existingNoDataMsg.remove();
            }
        }
    }
}

$(document).ready(function() {
    
    // Wait a bit to ensure Chart.js is fully loaded
    setTimeout(function() {
        // Load initial charts with error handling
        try {
            if (typeof Chart !== 'undefined') {
                loadDailyChart();
                loadDailyCustomerChart();
            } else {
                console.error('Chart.js not available after timeout');
            }
        } catch (error) {
            console.log('Error loading initial charts:', error);
        }
    }, 100);
});

// Tab switching logic
const tabBtns = [
    {btn: document.getElementById('tab-daily-btn'), pane: document.getElementById('tab-daily')},
    {btn: document.getElementById('tab-weekly-btn'), pane: document.getElementById('tab-weekly')},
    {btn: document.getElementById('tab-monthly-btn'), pane: document.getElementById('tab-monthly')},
];

function switchTab(activeIndex) {
    tabBtns.forEach(({btn, pane}, j) => {
        if (j === activeIndex) {
            // Active state - blue text with blue bottom border
            btn.classList.add('border-b-2', 'border-blue-500', 'text-blue-600');
            btn.classList.remove('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
            pane.classList.remove('hidden');
            
            // Load appropriate chart based on tab
            setTimeout(() => {
                if (j === 0) {
                    loadDailyChart();
                    loadDailyCustomerChart();
                }
                else if (j === 1) loadWeeklyChart();
                else if (j === 2) loadMonthlyChart();
            }, 100); // Small delay to ensure DOM is ready
        } else {
            // Inactive state - gray text with hover effect
            btn.classList.remove('border-b-2', 'border-blue-500', 'text-blue-600');
            btn.classList.add('border-transparent', 'text-gray-500', 'hover:text-gray-700', 'hover:border-gray-300');
            pane.classList.add('hidden');
        }
    });
}

tabBtns.forEach(({btn}, idx) => {
    btn.addEventListener('click', function() {
        switchTab(idx);
    });
});

$(function() {
    $('#daily-date').on('change', function() {
        var date = $(this).val();
        $.get('<?= site_url('dashboard/daily_summary') ?>', {date: date}, function(res) {
            if (res && res.summary) {
                $('#daily-total-vehicles').text(res.summary.totalVehicles || 0);
                $('#daily-paid-amount').text(res.summary.paidAmount || 0);
                $('#daily-unpaid-amount').text(res.summary.unpaidAmount || 0);
                $('#daily-profit').text(res.summary.profit || 0);
                
                // Update the chart with new data
                if (res.summary.vehicleCounts) {
                    updateDailyChart(res.summary.vehicleCounts);
                }
            } else {
                // Reset to zero if no data
                $('#daily-total-vehicles').text('0');
                $('#daily-paid-amount').text('0');
                $('#daily-unpaid-amount').text('0');
                $('#daily-profit').text('0');
            }
        }, 'json').fail(function(xhr, status, error) {
            console.log('Daily summary AJAX error:', error);
        });

        // Update customer data
        $.get('<?= site_url('dashboard/daily_customer_summary') ?>', {date: date}, function(res) {
            if (res && res.customer_summary) {
                $('#daily-total-customers').text(res.customer_summary.total_customers || 0);
                $('#daily-total-transactions').text(res.customer_summary.total_transactions || 0);
                $('#daily-net-amount').text('₹' + (res.customer_summary.net_amount ? parseFloat(res.customer_summary.net_amount).toFixed(2) : '0.00'));
                $('#daily-active-balances').text(res.customer_summary.balance_stats ? res.customer_summary.balance_stats.positive_balance || 0 : 0);
                
                // Update the customer chart with new data
                if (res.customer_summary.balance_stats) {
                    updateDailyCustomerChart(res.customer_summary.balance_stats);
                }
            } else {
                // Reset to zero if no data
                $('#daily-total-customers').text('0');
                $('#daily-total-transactions').text('0');
                $('#daily-net-amount').text('₹0.00');
                $('#daily-active-balances').text('0');
            }
        }, 'json').fail(function(xhr, status, error) {
            console.log('Daily customer summary AJAX error:', error);
        });
    });

    $('#weekly-ending-date').on('change', function() {
        var week_ending = $(this).val();
        $.get('<?= site_url('dashboard/weekly_stats') ?>', {week_ending: week_ending}, function(res) {
            if (res && res.weekly_stats) {
                var rows = '';
                if (res.weekly_stats.length > 0) {
                    res.weekly_stats.forEach(function(row) {
                        rows += '<tr>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.date || '') + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.total_vehicles || 0) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.total_amount || 0) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.paid_amount || 0) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.unpaid_amount || 0) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900">' + (row.profit || 0) + '</td>' +
                        '</tr>';
                    });
                } else {
                    rows = '<tr><td colspan="6" class="text-center text-gray-400">No data</td></tr>';
                }
                $('#weekly-table-body').html(rows);
            }
        }, 'json');
    });

    $('#monthly-month, #monthly-year').on('change', function() {
        var month = $('#monthly-month').val();
        var year = $('#monthly-year').val();
        $.get('<?= site_url('dashboard/monthly_stats') ?>', {month: month, year: year}, function(res) {
            if (res && res.monthly_vehicle_counts && res.monthly_summary) {
                var rows = '';
                $.each(res.monthly_vehicle_counts, function(type, count) {
                    rows += '<tr>' +
                        '<td class="px-4 py-2 text-sm text-gray-900">' + type + '</td>' +
                        '<td class="px-4 py-2 text-sm text-gray-900">' + count + '</td>' +
                    '</tr>';
                });
                $('#monthly-table-body').html(rows);
                $('#monthly-total-vehicles').text(res.monthly_summary.total_vehicles || 0);
                $('#monthly-total-amount').text(res.monthly_summary.total_amount || 0);
                $('#monthly-paid-amount').text(res.monthly_summary.paid_amount || 0);
                $('#monthly-unpaid-amount').text(res.monthly_summary.unpaid_amount || 0);
                $('#monthly-profit').text(res.monthly_summary.profit || 0);
            }
        }, 'json');
    });

    $('#daily-excel').on('click', function() {
        var date = $('#daily-date').val();
        window.location = '<?= site_url('dashboard/export_daily?date=') ?>' + encodeURIComponent(date);
    });
    $('#daily-pdf').on('click', function() {
        var date = $('#daily-date').val();
        window.location = '<?= site_url('dashboard/export_daily_pdf?date=') ?>' + encodeURIComponent(date);
    });
    $('#weekly-excel').on('click', function() {
        var week_ending = $('#weekly-ending-date').val();
        window.location = '<?= site_url('dashboard/export_weekly?week_ending=') ?>' + encodeURIComponent(week_ending);
    });
    $('#weekly-pdf').on('click', function() {
        var week_ending = $('#weekly-ending-date').val();
        window.location = '<?= site_url('dashboard/export_weekly_pdf?week_ending=') ?>' + encodeURIComponent(week_ending);
    });
    $('#monthly-excel').on('click', function() {
        var month = $('#monthly-month').val();
        var year = $('#monthly-year').val();
        window.location = '<?= site_url('dashboard/export_monthly?month=') ?>' + encodeURIComponent(month) + '&year=' + encodeURIComponent(year);
    });
    $('#monthly-pdf').on('click', function() {
        var month = $('#monthly-month').val();
        var year = $('#monthly-year').val();
        window.location = '<?= site_url('dashboard/export_monthly_pdf?month=') ?>' + encodeURIComponent(month) + '&year=' + encodeURIComponent(year);
    });
});
</script> 