<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto py-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4">
            <div class="flex items-center space-x-2 mb-4 md:mb-0">
                <i class="fas fa-chart-bar text-blue-600 text-2xl"></i>
                <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
            </div>
            <div class="flex items-center space-x-2">
                <form method="get" action="" class="flex items-center space-x-2">
                    <input type="text" name="search" placeholder="Search by vehicle number, r..." value="<?= isset($filters['search']) ? htmlspecialchars($filters['search']) : '' ?>" class="border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" style="min-width:220px;">
                    <select name="limit" class="border border-gray-300 rounded px-2 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" onchange="this.form.submit()">
                        <option value="10" <?= (isset($filters['limit']) && $filters['limit'] == 10) ? 'selected' : '' ?>>10 / pa</option>
                        <option value="25" <?= (isset($filters['limit']) && $filters['limit'] == 25) ? 'selected' : '' ?>>25 / pa</option>
                        <option value="50" <?= (isset($filters['limit']) && $filters['limit'] == 50) ? 'selected' : '' ?>>50 / pa</option>
                    </select>
                    <input type="hidden" name="page" value="1">
                    <button type="submit" class="hidden"></button>
                </form>
                <a href="<?= site_url('reports/export_excel?' . http_build_query($filters ?? [])) ?>" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded flex items-center text-sm font-medium"><i class="fas fa-file-excel mr-2"></i>Export Excel</a>
                <a href="<?= site_url('reports/export_pdf?' . http_build_query($filters ?? [])) ?>" class="bg-red-400 hover:bg-red-500 text-white px-4 py-2 rounded flex items-center text-sm font-medium"><i class="fas fa-file-pdf mr-2"></i>Export PDF</a>
            </div>
        </div>
        <div class="bg-white shadow rounded-lg p-4 mb-6">
            <div class="flex items-center mb-4">
                <i class="fas fa-filter text-gray-500 mr-2"></i>
                <span class="font-semibold text-gray-700">Filter Records</span>
            </div>
            <form class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end" method="get" action="">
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
                <div class="flex space-x-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded flex items-center font-medium"><i class="fas fa-search mr-2"></i>Filter</button>
                    <a href="<?= site_url('reports') ?>" class="border border-gray-300 text-gray-700 px-4 py-2 rounded flex items-center font-medium"><i class="fas fa-times mr-2"></i>Clear</a>
                </div>
            </form>
        </div>
        <?php if (!empty($summary)): ?>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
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
        <?php if (!empty($results)): ?>
        <div class="bg-white shadow rounded-lg p-4">
            <table class="min-w-full divide-y divide-gray-200" id="reports-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Number</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobile</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php $serial = 1; foreach ($results as $row): ?>
                        <tr>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= $serial++ ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['vehicle_type']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['vehicle_number']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['mobile_number']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900">₹<?= htmlspecialchars($row['amount']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= htmlspecialchars($row['payment_status']) ?></td>
                            <td class="px-4 py-2 text-sm text-gray-900"><?= date('d/m/Y', strtotime($row['entry_date'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Pagination -->
            <!-- <?php if ($total_pages > 1): ?>
            <div class="flex justify-between items-center mt-4">
                <div class="text-sm text-gray-600">
                    Page <?= $current_page ?> of <?= $total_pages ?> (<?= $total_records ?> records)
                </div>
                <div class="flex space-x-1">
                    <?php for ($p = 1; $p <= $total_pages; $p++): ?>
                        <a href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>" class="px-3 py-1 rounded <?= $p == $current_page ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-blue-100' ?> text-sm font-medium">
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
            <?php endif; ?> -->
        </div>
        <?php elseif (isset($results)): ?>
        <div class="bg-white shadow rounded-lg p-4 text-center text-gray-500">No records found.</div>
        <?php endif; ?>
    </div>

    <!-- DataTables CSS/JS -->
<link rel="stylesheet" href="<?= $this->config->item('assets_url') ?>jquery.dataTables.min.css">


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?= $this->config->item('assets_url') ?>jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#reports-table').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        info: true,
        responsive: true,
        lengthMenu: [10, 25, 50, 100],
        pageLength: 10,
    });
});

</script>

</body>
</html> 