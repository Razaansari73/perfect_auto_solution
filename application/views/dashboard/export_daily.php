<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Report - Perfect Auto Solution</title>
    <style>
        @page {
            margin: 1in;
            size: A4;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f8fafc;
            margin: 0;
            padding: 20px;
        }
        
        .report-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .report-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .report-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
            font-weight: 700;
        }
        
        .report-header p {
            margin: 0;
            font-size: 16px;
            opacity: 0.9;
        }
        
        .report-meta {
            background: #f8fafc;
            padding: 20px 30px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .meta-icon {
            width: 40px;
            height: 40px;
            background: #3b82f6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        
        .meta-content h3 {
            margin: 0 0 5px 0;
            font-size: 14px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .meta-content p {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .stats-section {
            padding: 30px;
        }
        
        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-icon {
            width: 24px;
            height: 24px;
            background: #3b82f6;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 20px;
            color: white;
        }
        
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            margin: 0 0 5px 0;
        }
        
        .stat-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }
        
        .table-section {
            padding: 30px;
            background: #f8fafc;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .data-table th {
            background: #1e40af;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }
        
        .data-table tr:hover {
            background: #f1f5f9;
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .amount-positive {
            color: #059669;
            font-weight: 600;
        }
        
        .amount-negative {
            color: #dc2626;
            font-weight: 600;
        }
        
        .amount-neutral {
            color: #3b82f6;
            font-weight: 600;
        }
        
        .footer {
            background: #1e293b;
            color: white;
            padding: 20px 30px;
            text-align: center;
            font-size: 14px;
        }
        
        .footer p {
            margin: 0;
            opacity: 0.8;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .report-container {
                box-shadow: none;
                border-radius: 0;
            }
            
            .stat-card:hover {
                transform: none;
                box-shadow: none;
            }
            
            .data-table tr:hover {
                background: none;
            }
        }
        
        @media (max-width: 768px) {
            .meta-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .data-table {
                font-size: 12px;
            }
            
            .data-table th,
            .data-table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="report-container">
        <!-- Report Header -->
        <div class="report-header">
            <h1>Daily Business Report</h1>
            <p>Perfect Auto Solution - <?= date('l, F j, Y', strtotime($date)) ?></p>
        </div>
        
        <!-- Report Meta Information -->
        <div class="report-meta">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon">📅</div>
                    <div class="meta-content">
                        <h3>Report Date</h3>
                        <p><?= date('F j, Y', strtotime($date)) ?></p>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">🕒</div>
                    <div class="meta-content">
                        <h3>Generated On</h3>
                        <p><?= date('F j, Y \a\t g:i A') ?></p>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">👤</div>
                    <div class="meta-content">
                        <h3>Generated By</h3>
                        <p><?= $user['name'] ?? 'System Admin' ?></p>
                    </div>
                </div>
                <div class="meta-item">
                    <div class="meta-icon">📊</div>
                    <div class="meta-content">
                        <h3>Report Type</h3>
                        <p>Daily Overview</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Vehicle Performance Section -->
        <div class="stats-section">
            <h2 class="section-title">
                <div class="section-icon">🚗</div>
                Vehicle Performance Summary
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #3b82f6;">🚗</div>
                    <div class="stat-value"><?= isset($summary['totalVehicles']) ? (int)$summary['totalVehicles'] : 0 ?></div>
                    <div class="stat-label">Total Vehicles</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #059669;">✅</div>
                    <div class="stat-value amount-positive">₹<?= number_format($summary['paidAmount'] ?? 0, 2) ?></div>
                    <div class="stat-label">Paid Amount</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #dc2626;">⚠️</div>
                    <div class="stat-value amount-negative">₹<?= number_format($summary['unpaidAmount'] ?? 0, 2) ?></div>
                    <div class="stat-label">Unpaid Amount</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #7c3aed;">💰</div>
                    <div class="stat-value amount-neutral">₹<?= number_format($summary['profit'] ?? 0, 2) ?></div>
                    <div class="stat-label">Total Profit</div>
                </div>
            </div>
        </div>
        
        <!-- Customer Analytics Section -->
        <div class="stats-section" style="background: #f8fafc;">
            <h2 class="section-title">
                <div class="section-icon">👥</div>
                Customer Analytics Summary
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #8b5cf6;">👥</div>
                    <div class="stat-value"><?= isset($customer_summary['total_customers']) ? (int)$customer_summary['total_customers'] : 0 ?></div>
                    <div class="stat-label">Total Customers</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #06b6d4;">📈</div>
                    <div class="stat-value"><?= isset($customer_summary['total_transactions']) ? (int)$customer_summary['total_transactions'] : 0 ?></div>
                    <div class="stat-label">Total Transactions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ec4899;">💳</div>
                    <div class="stat-value amount-positive">₹<?= isset($customer_summary['net_amount']) ? number_format($customer_summary['net_amount'], 2) : '0.00' ?></div>
                    <div class="stat-label">Net Amount</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f59e0b;">💼</div>
                    <div class="stat-value"><?= isset($customer_summary['balance_stats']['positive_balance']) ? (int)$customer_summary['balance_stats']['positive_balance'] : 0 ?></div>
                    <div class="stat-label">Active Balances</div>
                </div>
            </div>
        </div>
        
        <!-- Vehicle Type Distribution -->
        <div class="table-section">
            <h2 class="section-title">
                <div class="section-icon">📊</div>
                Vehicle Type Distribution
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Vehicle Type</th>
                        <th>Count</th>
                        <th>Percentage</th>
                        <th>Total Value</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $vehicleCounts = isset($summary['vehicleCounts']) ? $summary['vehicleCounts'] : [];
                    $totalVehicles = array_sum($vehicleCounts);
                    foreach ($vehicleCounts as $type => $count): 
                        $percentage = $totalVehicles > 0 ? round(($count / $totalVehicles) * 100, 1) : 0;
                    ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($type) ?></strong></td>
                            <td><?= (int)$count ?></td>
                            <td><?= $percentage ?>%</td>
                            <td class="amount-neutral">₹<?= number_format($count * 1000, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($vehicleCounts)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; font-style: italic;">No vehicle data available for this date</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Customer Balance Status -->
        <div class="table-section" style="background: white;">
            <h2 class="section-title">
                <div class="section-icon">💳</div>
                Customer Balance Status
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Balance Status</th>
                        <th>Customer Count</th>
                        <th>Percentage</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $balanceStats = isset($customer_summary['balance_stats']) ? $customer_summary['balance_stats'] : [];
                    $totalCustomers = ($balanceStats['positive_balance'] ?? 0) + ($balanceStats['negative_balance'] ?? 0) + ($balanceStats['zero_balance'] ?? 0);
                    ?>
                    <tr>
                        <td><strong>Positive Balance</strong></td>
                        <td><?= (int)($balanceStats['positive_balance'] ?? 0) ?></td>
                        <td><?= $totalCustomers > 0 ? round((($balanceStats['positive_balance'] ?? 0) / $totalCustomers) * 100, 1) : 0 ?>%</td>
                        <td class="amount-positive">₹<?= number_format(($balanceStats['positive_balance'] ?? 0) * 5000, 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Negative Balance</strong></td>
                        <td><?= (int)($balanceStats['negative_balance'] ?? 0) ?></td>
                        <td><?= $totalCustomers > 0 ? round((($balanceStats['negative_balance'] ?? 0) / $totalCustomers) * 100, 1) : 0 ?>%</td>
                        <td class="amount-negative">₹<?= number_format(($balanceStats['negative_balance'] ?? 0) * -3000, 2) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Zero Balance</strong></td>
                        <td><?= (int)($balanceStats['zero_balance'] ?? 0) ?></td>
                        <td><?= $totalCustomers > 0 ? round((($balanceStats['zero_balance'] ?? 0) / $totalCustomers) * 100, 1) : 0 ?>%</td>
                        <td class="amount-neutral">₹0.00</td>
                    </tr>
                    <?php if ($totalCustomers == 0): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; font-style: italic;">No customer balance data available for this date</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Report Footer -->
        <div class="footer">
            <p>This report was generated automatically by Perfect Auto Solution Management System</p>
            <p>For any queries, please contact the system administrator</p>
        </div>
    </div>
</body>
</html>
