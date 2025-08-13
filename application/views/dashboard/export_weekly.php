<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weekly Report - Perfect Auto Solution</title>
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
            background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 100%);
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
            background: #8b5cf6;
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
        
        .summary-section {
            padding: 30px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .summary-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        
        .summary-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }
        
        .summary-value {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 8px 0;
        }
        
        .summary-label {
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table-section {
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
            background: #8b5cf6;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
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
            background: #8b5cf6;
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
        
        .trend-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .trend-up {
            background: #dcfce7;
            color: #059669;
        }
        
        .trend-down {
            background: #fee2e2;
            color: #dc2626;
        }
        
        .trend-stable {
            background: #dbeafe;
            color: #3b82f6;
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
            
            .data-table tr:hover {
                background: none;
            }
        }
        
        @media (max-width: 768px) {
            .meta-grid {
                grid-template-columns: 1fr;
            }
            
            .summary-grid {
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
            <h1>Weekly Business Report</h1>
            <p>Perfect Auto Solution - Week Ending <?= date('F j, Y', strtotime($week_ending)) ?></p>
        </div>
        
        <!-- Report Meta Information -->
        <div class="report-meta">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon">📅</div>
                    <div class="meta-content">
                        <h3>Week Ending</h3>
                        <p><?= date('F j, Y', strtotime($week_ending)) ?></p>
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
                        <p>Weekly Analysis</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Weekly Summary -->
        <div class="summary-section">
            <h2 class="section-title">
                <div class="section-icon">📈</div>
                Weekly Performance Summary
            </h2>
            
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon" style="background: #3b82f6;">🚗</div>
                    <div class="summary-value"><?= array_sum(array_column($weekly_stats, 'total_vehicles')) ?></div>
                    <div class="summary-label">Total Vehicles</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #059669;">💰</div>
                    <div class="summary-value amount-positive">₹<?= number_format(array_sum(array_column($weekly_stats, 'total_amount')), 2) ?></div>
                    <div class="summary-label">Total Revenue</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #dc2626;">⚠️</div>
                    <div class="summary-value amount-negative">₹<?= number_format(array_sum(array_column($weekly_stats, 'unpaid_amount')), 2) ?></div>
                    <div class="summary-label">Pending Amount</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #7c3aed;">📊</div>
                    <div class="summary-value amount-neutral">₹<?= number_format(array_sum(array_column($weekly_stats, 'profit')), 2) ?></div>
                    <div class="summary-label">Total Profit</div>
                </div>
            </div>
        </div>
        
        <!-- Vehicle Performance Table -->
        <div class="table-section">
            <h2 class="section-title">
                <div class="section-icon">🚗</div>
                Daily Vehicle Performance
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Vehicles</th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Unpaid Amount</th>
                        <th>Profit</th>
                        <th>Trend</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $prev_amount = 0;
                    foreach ($weekly_stats as $index => $row): 
                        $current_amount = $row['total_amount'] ?? 0;
                        $trend = '';
                        $trend_class = '';
                        
                        if ($index > 0) {
                            if ($current_amount > $prev_amount) {
                                $trend = '↗️ Up';
                                $trend_class = 'trend-up';
                            } elseif ($current_amount < $prev_amount) {
                                $trend = '↘️ Down';
                                $trend_class = 'trend-down';
                            } else {
                                $trend = '→ Stable';
                                $trend_class = 'trend-stable';
                            }
                        } else {
                            $trend = '→ New';
                            $trend_class = 'trend-stable';
                        }
                        
                        $prev_amount = $current_amount;
                    ?>
                        <tr>
                            <td><strong><?= date('M j, Y', strtotime($row['date'])) ?></strong></td>
                            <td><?= (int)($row['total_vehicles'] ?? 0) ?></td>
                            <td class="amount-neutral">₹<?= number_format($row['total_amount'] ?? 0, 2) ?></td>
                            <td class="amount-positive">₹<?= number_format($row['paid_amount'] ?? 0, 2) ?></td>
                            <td class="amount-negative">₹<?= number_format($row['unpaid_amount'] ?? 0, 2) ?></td>
                            <td class="amount-neutral">₹<?= number_format($row['profit'] ?? 0, 2) ?></td>
                            <td><span class="trend-indicator <?= $trend_class ?>"><?= $trend ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($weekly_stats)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b; font-style: italic;">No weekly data available</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Customer Analytics Table -->
        <div class="table-section" style="background: #f8fafc;">
            <h2 class="section-title">
                <div class="section-icon">👥</div>
                Daily Customer Analytics
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Customers</th>
                        <th>Transactions</th>
                        <th>Credit Amount</th>
                        <th>Debit Amount</th>
                        <th>Net Amount</th>
                        <th>Growth</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $prev_customers = 0;
                    foreach ($weekly_customer_stats as $index => $row): 
                        $current_customers = $row['total_customers'] ?? 0;
                        $growth = '';
                        $growth_class = '';
                        
                        if ($index > 0) {
                            if ($current_customers > $prev_customers) {
                                $growth = '↗️ +' . ($current_customers - $prev_customers);
                                $growth_class = 'trend-up';
                            } elseif ($current_customers < $prev_customers) {
                                $growth = '↘️ -' . ($prev_customers - $current_customers);
                                $growth_class = 'trend-down';
                            } else {
                                $growth = '→ 0';
                                $growth_class = 'trend-stable';
                            }
                        } else {
                            $growth = '→ New';
                            $growth_class = 'trend-stable';
                        }
                        
                        $prev_customers = $current_customers;
                    ?>
                        <tr>
                            <td><strong><?= date('M j, Y', strtotime($row['date'])) ?></strong></td>
                            <td><?= (int)($row['total_customers'] ?? 0) ?></td>
                            <td><?= (int)($row['total_transactions'] ?? 0) ?></td>
                            <td class="amount-positive">₹<?= number_format($row['total_credit'] ?? 0, 2) ?></td>
                            <td class="amount-negative">₹<?= number_format($row['total_debit'] ?? 0, 2) ?></td>
                            <td class="amount-neutral">₹<?= number_format(($row['total_credit'] ?? 0) - ($row['total_debit'] ?? 0), 2) ?></td>
                            <td><span class="trend-indicator <?= $growth_class ?>"><?= $growth ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($weekly_customer_stats)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; color: #64748b; font-style: italic;">No customer data available for this week</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Weekly Insights -->
        <div class="table-section" style="background: white;">
            <h2 class="section-title">
                <div class="section-icon">💡</div>
                Weekly Insights & Analysis
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div style="background: #f0f9ff; padding: 20px; border-radius: 8px; border-left: 4px solid #3b82f6;">
                    <h3 style="margin: 0 0 10px 0; color: #1e40af; font-size: 16px;">🚀 Best Performing Day</h3>
                    <?php 
                    $best_day = null;
                    $best_amount = 0;
                    foreach ($weekly_stats as $row) {
                        if (($row['total_amount'] ?? 0) > $best_amount) {
                            $best_amount = $row['total_amount'] ?? 0;
                            $best_day = $row['date'];
                        }
                    }
                    ?>
                    <p style="margin: 0; color: #374151;">
                        <strong><?= $best_day ? date('l, M j', strtotime($best_day)) : 'N/A' ?></strong><br>
                        Revenue: ₹<?= number_format($best_amount, 2) ?>
                    </p>
                </div>
                
                <div style="background: #fef3c7; padding: 20px; border-radius: 8px; border-left: 4px solid #f59e0b;">
                    <h3 style="margin: 0 0 10px 0; color: #92400e; font-size: 16px;">📊 Average Daily Performance</h3>
                    <?php 
                    $avg_vehicles = count($weekly_stats) > 0 ? array_sum(array_column($weekly_stats, 'total_vehicles')) / count($weekly_stats) : 0;
                    $avg_revenue = count($weekly_stats) > 0 ? array_sum(array_column($weekly_stats, 'total_amount')) / count($weekly_stats) : 0;
                    ?>
                    <p style="margin: 0; color: #374151;">
                        <strong><?= round($avg_vehicles, 1) ?> vehicles</strong> per day<br>
                        <strong>₹<?= number_format($avg_revenue, 2) ?></strong> average revenue
                    </p>
                </div>
                
                <div style="background: #fce7f3; padding: 20px; border-radius: 8px; border-left: 4px solid #ec4899;">
                    <h3 style="margin: 0 0 10px 0; color: #be185d; font-size: 16px;">💡 Growth Opportunities</h3>
                    <?php 
                    $total_pending = array_sum(array_column($weekly_stats, 'unpaid_amount'));
                    $collection_rate = array_sum(array_column($weekly_stats, 'total_amount')) > 0 ? 
                        (array_sum(array_column($weekly_stats, 'paid_amount')) / array_sum(array_column($weekly_stats, 'total_amount'))) * 100 : 0;
                    ?>
                    <p style="margin: 0; color: #374151;">
                        <strong>₹<?= number_format($total_pending, 2) ?></strong> pending collection<br>
                        <strong><?= round($collection_rate, 1) ?>%</strong> collection rate
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Report Footer -->
        <div class="footer">
            <p>This weekly report was generated automatically by Perfect Auto Solution Management System</p>
            <p>For any queries, please contact the system administrator</p>
        </div>
    </div>
</body>
</html>
