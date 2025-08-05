<!-- Tabs -->
<div class="flex space-x-4 border-b mb-6">
    <button class="py-2 px-4 focus:outline-none border-b-2 font-semibold text-blue-600 border-blue-600 transition-colors" id="tab-daily-btn">Daily</button>
    <button class="py-2 px-4 focus:outline-none text-gray-600 hover:text-blue-600 transition-colors" id="tab-weekly-btn">Weekly</button>
    <button class="py-2 px-4 focus:outline-none text-gray-600 hover:text-blue-600 transition-colors" id="tab-monthly-btn">Monthly</button>
</div>

    <!-- Summary Cards -->

    <!-- Daily Tab Content -->
    <div id="tab-daily" class="tab-pane">
        <form method="get" id="daily-form" class="flex items-center space-x-2 mb-6" onsubmit="return false;">
            <label class="mr-2 font-medium">Date:</label>
            <input type="date" name="date" id="daily-date" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?= isset($date) ? htmlspecialchars($date) : date('Y-m-d') ?>">
            <button type="button" id="daily-excel" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center text-sm font-medium ml-2"><i class="fas fa-file-excel mr-2"></i>Excel</button>
            <button type="button" id="daily-pdf" class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded flex items-center text-sm font-medium"><i class="fas fa-file-pdf mr-2"></i>PDF</button>
        </form>
        <!-- Daily Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6" id="daily-summary-cards">
            <div class="bg-blue-600 rounded-lg shadow p-6 text-white flex items-center justify-between">
                <div>
                    <div class="text-lg font-medium mb-1">Total Vehicles</div>
                    <div class="text-2xl font-bold" id="daily-total-vehicles"><?= isset($summary['totalVehicles']) ? (int)$summary['totalVehicles'] : 0 ?></div>
                </div>
                <i class="fas fa-car text-3xl"></i>
            </div>
            <div class="bg-green-600 rounded-lg shadow p-6 text-white flex items-center justify-between">
                <div>
                    <div class="text-lg font-medium mb-1">Paid Amount</div>
                    <div class="text-2xl font-bold" id="daily-paid-amount"><?= isset($summary['paidAmount']) ? (float)$summary['paidAmount'] : 0 ?></div>
                </div>
                <i class="fas fa-check-circle text-3xl"></i>
            </div>
            <div class="bg-yellow-400 rounded-lg shadow p-6 text-white flex items-center justify-between">
                <div>
                    <div class="text-lg font-medium mb-1">Unpaid Amount</div>
                    <div class="text-2xl font-bold" id="daily-unpaid-amount"><?= isset($summary['unpaidAmount']) ? (float)$summary['unpaidAmount'] : 0 ?></div>
                </div>
                <i class="fas fa-exclamation-circle text-3xl"></i>
            </div>
            <div class="bg-cyan-400 rounded-lg shadow p-6 text-white flex items-center justify-between">
                <div>
                    <div class="text-lg font-medium mb-1">Profit</div>
                    <div class="text-2xl font-bold" id="daily-profit"><?= isset($summary['profit']) ? (float)$summary['profit'] : 0 ?></div>
                </div>
                <i class="fas fa-coins text-3xl"></i>
            </div>
        </div>
        
        <!-- Daily Chart Container -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold mb-4">Daily Vehicle Statistics</h3>
            <div class="chart-container" style="height: 400px;">
                <canvas id="vehicleChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Weekly Tab Content -->
    <div id="tab-weekly" class="tab-pane hidden">
        <form method="get" id="weekly-form" class="flex items-center space-x-2 mb-6" onsubmit="return false;">
            <label class="mr-2 font-medium">Week Ending:</label>
            <input type="date" name="week_ending" id="weekly-ending-date" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" value="<?= isset($week_ending) ? htmlspecialchars($week_ending) : date('Y-m-d') ?>">
            <button type="button" id="weekly-excel" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center text-sm font-medium ml-2"><i class="fas fa-file-excel mr-2"></i>Excel</button>
            <button type="button" id="weekly-pdf" class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded flex items-center text-sm font-medium"><i class="fas fa-file-pdf mr-2"></i>PDF</button>
        </form>
        <div class="bg-white shadow rounded-lg p-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Vehicles</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Paid Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Unpaid Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profit</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="weekly-table-body">
                    <?php if (!empty($weekly_stats)): foreach ($weekly_stats as $row): ?>
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['date']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (int)$row['total_vehicles'] ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (float)$row['total_amount'] ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (float)$row['paid_amount'] ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (float)$row['unpaid_amount'] ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (float)$row['profit'] ?></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" class="text-center text-gray-400">No data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Weekly Chart Container -->
        <div class="bg-white shadow rounded-lg p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4">Weekly Statistics</h3>
            <div class="chart-container" style="height: 400px;">
                <canvas id="weekly-chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Monthly Tab Content -->
    <div id="tab-monthly" class="tab-pane hidden">
        <form method="get" id="monthly-form" class="flex items-center space-x-2 mb-6" onsubmit="return false;">
            <label class="mr-2 font-medium">Month:</label>
            <select name="month" id="monthly-month" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php foreach (range(1, 12) as $m): ?>
                    <option value="<?= $m ?>" <?= (isset($month) && $month == $m) ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                <?php endforeach; ?>
            </select>
            <label class="ml-2 mr-2 font-medium">Year:</label>
            <select name="year" id="monthly-year" class="border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <?php for ($y = date('Y')-5; $y <= date('Y')+1; $y++): ?>
                    <option value="<?= $y ?>" <?= (isset($year) && $year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button type="button" id="monthly-excel" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center text-sm font-medium ml-2"><i class="fas fa-file-excel mr-2"></i>Excel</button>
            <button type="button" id="monthly-pdf" class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded flex items-center text-sm font-medium"><i class="fas fa-file-pdf mr-2"></i>PDF</button>
        </form>
        <div class="bg-white shadow rounded-lg p-4 mb-4">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vehicle Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="monthly-table-body">
                    <?php foreach ($monthly_vehicle_counts as $type => $count): ?>
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($type) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= (int)$count ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="px-2 py-2" id="monthly-summary-block">
            <div class="font-bold">Total Vehicles: <span class="font-normal" id="monthly-total-vehicles"><?= (int)$monthly_summary['total_vehicles'] ?></span></div>
            <div class="font-bold">Total Amount: <span class="font-normal" id="monthly-total-amount"><?= (float)$monthly_summary['total_amount'] ?></span></div>
            <div class="font-bold text-green-700">Paid Amount: <span class="font-normal" id="monthly-paid-amount"><?= (float)$monthly_summary['paid_amount'] ?></span></div>
            <div class="font-bold text-yellow-600">Unpaid Amount: <span class="font-normal" id="monthly-unpaid-amount"><?= (float)$monthly_summary['unpaid_amount'] ?></span></div>
            <div class="font-bold text-cyan-600">Profit: <span class="font-normal" id="monthly-profit"><?= (float)$monthly_summary['profit'] ?></span></div>
        </div>
        
        <!-- Monthly Chart Container -->
        <div class="bg-white shadow rounded-lg p-6 mt-6">
            <h3 class="text-lg font-semibold mb-4">Monthly Statistics</h3>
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

$(document).ready(function() {
    
    // Wait a bit to ensure Chart.js is fully loaded
    setTimeout(function() {
        // Load initial chart with error handling
        try {
            if (typeof Chart !== 'undefined') {
                loadDailyChart();
            } else {
                console.error('Chart.js not available after timeout');
            }
        } catch (error) {
            console.log('Error loading initial chart:', error);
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
            btn.classList.add('border-b-2', 'font-semibold', 'text-blue-600', 'border-blue-600');
            btn.classList.remove('text-gray-600', 'hover:text-blue-600');
            pane.classList.remove('hidden');
            
            // Load appropriate chart based on tab
            setTimeout(() => {
                if (j === 0) loadDailyChart();
                else if (j === 1) loadWeeklyChart();
                else if (j === 2) loadMonthlyChart();
            }, 100); // Small delay to ensure DOM is ready
        } else {
            // Inactive state - gray text with hover effect
            btn.classList.remove('border-b-2', 'font-semibold', 'text-blue-600', 'border-blue-600');
            btn.classList.add('text-gray-600', 'hover:text-blue-600');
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