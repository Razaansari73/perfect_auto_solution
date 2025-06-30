<!-- Tabs -->
<div class="flex space-x-4 border-b mb-6">
    <button class="py-2 px-4 focus:outline-none border-b-2 font-semibold text-blue-600 border-blue-600" id="tab-daily-btn">Daily</button>
    <button class="py-2 px-4 focus:outline-none text-gray-600 hover:text-blue-600" id="tab-weekly-btn">Weekly</button>
    <button class="py-2 px-4 focus:outline-none text-gray-600 hover:text-blue-600" id="tab-monthly-btn">Monthly</button>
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
    <!-- ... Daily summary and charts as before ... -->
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
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Tab switching
    $('#tab-daily-btn').click(function() {
        $('.chart-container').addClass('hidden');
        $('#daily-chart').removeClass('hidden');
        $('.bg-blue-600').removeClass('bg-blue-600 text-white').addClass('bg-gray-200 text-gray-700');
        $(this).removeClass('bg-gray-200 text-gray-700').addClass('bg-blue-600 text-white');
        loadDailyChart();
    });

    $('#tab-weekly-btn').click(function() {
        $('.chart-container').addClass('hidden');
        $('#weekly-chart').removeClass('hidden');
        $('.bg-blue-600').removeClass('bg-blue-600 text-white').addClass('bg-gray-200 text-gray-700');
        $(this).removeClass('bg-gray-200 text-gray-700').addClass('bg-blue-600 text-white');
        loadWeeklyChart();
    });

    $('#tab-monthly-btn').click(function() {
        $('.chart-container').addClass('hidden');
        $('#monthly-chart').removeClass('hidden');
        $('.bg-blue-600').removeClass('bg-blue-600 text-white').addClass('bg-gray-200 text-gray-700');
        $(this).removeClass('bg-gray-200 text-gray-700').addClass('bg-blue-600 text-white');
        loadMonthlyChart();
    });

    // Load initial chart
    loadDailyChart();

    function loadDailyChart() {
        const ctx = document.getElementById('vehicleChart').getContext('2d');
        
        // Destroy existing chart if it exists
        if (window.vehicleChart) {
            window.vehicleChart.destroy();
        }

        const vehicleData = <?= json_encode($summary['vehicleCounts'] ?? []) ?>;
        
        window.vehicleChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Cars', 'Bikes', 'Autos'],
                datasets: [{
                    label: 'Vehicle Count',
                    data: [vehicleData.Car || 0, vehicleData.Bike || 0, vehicleData.Auto || 0],
                    backgroundColor: ['#3B82F6', '#10B981', '#F59E0B'],
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true, precision: 0 } }
            }
        });
    }

    function loadWeeklyChart() {
        const ctx = document.getElementById('weekly-chart').getContext('2d');
        
        if (window.weeklyChart) {
            window.weeklyChart.destroy();
        }

        // Load weekly data via AJAX
        $.get(window.API_BASE_URL + 'api/dashboard/weekly-stats', function(response) {
            if (response.success) {
                const data = response.data;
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
            }
        });
    }

    function loadMonthlyChart() {
        const ctx = document.getElementById('monthly-chart').getContext('2d');
        
        if (window.monthlyChart) {
            window.monthlyChart.destroy();
        }

        // Load monthly data via AJAX
        $.get(window.API_BASE_URL + 'api/dashboard/monthly-stats', function(response) {
            if (response.success) {
                const data = response.data.daily_stats;
                const labels = data.map(item => item.date);
                const amounts = data.map(item => parseFloat(item.total_amount || 0));
                const vehicles = data.map(item => parseInt(item.total_vehicles || 0));

                window.monthlyChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Total Amount',
                            data: amounts,
                            backgroundColor: 'rgba(59, 130, 246, 0.8)',
                            borderColor: '#3B82F6',
                            borderWidth: 1
                        }, {
                            label: 'Total Vehicles',
                            data: vehicles,
                            backgroundColor: 'rgba(16, 185, 129, 0.8)',
                            borderColor: '#10B981',
                            borderWidth: 1,
                            yAxisID: 'y1'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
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
            }
        });
    }
});

// Tab switching logic
const tabBtns = [
    {btn: document.getElementById('tab-daily-btn'), pane: document.getElementById('tab-daily')},
    {btn: document.getElementById('tab-weekly-btn'), pane: document.getElementById('tab-weekly')},
    {btn: document.getElementById('tab-monthly-btn'), pane: document.getElementById('tab-monthly')},
];
tabBtns.forEach(({btn, pane}, idx) => {
    btn.addEventListener('click', function() {
        tabBtns.forEach(({btn, pane}, j) => {
            if (j === idx) {
                btn.classList.add('border-b-2', 'font-semibold', 'text-blue-600', 'border-blue-600');
                btn.classList.remove('text-gray-600');
                pane.classList.remove('hidden');
            } else {
                btn.classList.remove('border-b-2', 'font-semibold', 'text-blue-600', 'border-blue-600');
                btn.classList.add('text-gray-600');
                pane.classList.add('hidden');
            }
        });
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
                // TODO: update charts if needed
            }
        }, 'json');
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
    $('#weekly-excel').on('click', function() {
        var week_ending = $('#weekly-ending-date').val();
        window.location = '<?= site_url('dashboard/export_weekly?week_ending=') ?>' + encodeURIComponent(week_ending);
    });
    $('#monthly-excel').on('click', function() {
        var month = $('#monthly-month').val();
        var year = $('#monthly-year').val();
        window.location = '<?= site_url('dashboard/export_monthly?month=') ?>' + encodeURIComponent(month) + '&year=' + encodeURIComponent(year);
    });
});
</script> 