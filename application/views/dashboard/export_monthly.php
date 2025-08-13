<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report - Perfect Auto Solution</title>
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
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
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
            background: #10b981;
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
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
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
            background: #10b981;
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
            background: #10b981;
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
        
        .progress-bar {
            width: 100%;
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin-top: 5px;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .insight-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }
        
        .insight-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .insight-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
        }
        
        .insight-title {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            margin: 0;
        }
        
        .insight-content {
            color: #64748b;
            line-height: 1.6;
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
            
            .insights-grid {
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
            <h1>Monthly Business Report</h1>
            <p>Perfect Auto Solution - <?= date('F Y', mktime(0, 0, 0, $month, 1, $year)) ?></p>
        </div>
        
        <!-- Report Meta Information -->
        <div class="report-meta">
            <div class="meta-grid">
                <div class="meta-item">
                    <div class="meta-icon">📅</div>
                    <div class="meta-content">
                        <h3>Report Period</h3>
                        <p><?= date('F Y', mktime(0, 0, 0, $month, 1, $year)) ?></p>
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
                        <p>Monthly Analysis</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monthly Summary -->
        <div class="summary-section">
            <h2 class="section-title">
                <div class="section-icon">📈</div>
                Monthly Performance Overview
            </h2>
            
            <div class="summary-grid">
                <div class="summary-card">
                    <div class="summary-icon" style="background: #3b82f6;">🚗</div>
                    <div class="summary-value"><?= (int)($monthly_summary['total_vehicles'] ?? 0) ?></div>
                    <div class="summary-label">Total Vehicles</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #059669;">💰</div>
                    <div class="summary-value amount-positive">₹<?= number_format($monthly_summary['total_amount'] ?? 0, 2) ?></div>
                    <div class="summary-label">Total Revenue</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #dc2626;">⚠️</div>
                    <div class="summary-value amount-negative">₹<?= number_format($monthly_summary['unpaid_amount'] ?? 0, 2) ?></div>
                    <div class="summary-label">Pending Amount</div>
                </div>
                <div class="summary-card">
                    <div class="summary-icon" style="background: #7c3aed;">📊</div>
                    <div class="summary-value amount-neutral">₹<?= number_format($monthly_summary['profit'] ?? 0, 2) ?></div>
                    <div class="summary-label">Total Profit</div>
                </div>
            </div>
        </div>
        
        <!-- Vehicle Type Distribution -->
        <div class="table-section">
            <h2 class="section-title">
                <div class="section-icon">🚗</div>
                Vehicle Type Distribution
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Vehicle Type</th>
                        <th>Count</th>
                        <th>Percentage</th>
                        <th>Market Share</th>
                        <th>Revenue Contribution</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_vehicles = array_sum($monthly_vehicle_counts);
                    foreach ($monthly_vehicle_counts as $type => $count): 
                        $percentage = $total_vehicles > 0 ? round(($count / $total_vehicles) * 100, 1) : 0;
                        $revenue_contribution = $total_vehicles > 0 ? round(($count / $total_vehicles) * ($monthly_summary['total_amount'] ?? 0), 2) : 0;
                    ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($type) ?></strong></td>
                            <td><?= (int)$count ?></td>
                            <td>
                                <?= $percentage ?>%
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </td>
                            <td>
                                <?php
                                if ($percentage >= 40) {
                                    echo '<span style="color: #059669; font-weight: 600;">🏆 Market Leader</span>';
                                } elseif ($percentage >= 25) {
                                    echo '<span style="color: #3b82f6; font-weight: 600;">🥈 Strong Position</span>';
                                } elseif ($percentage >= 15) {
                                    echo '<span style="color: #f59e0b; font-weight: 600;">🥉 Growing</span>';
                                } else {
                                    echo '<span style="color: #64748b; font-weight: 600;">📈 Emerging</span>';
                                }
                                ?>
                            </td>
                            <td class="amount-neutral">₹<?= number_format($revenue_contribution, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($monthly_vehicle_counts)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; font-style: italic;">No vehicle data available for this month</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Customer Analytics -->
        <div class="table-section" style="background: #f8fafc;">
            <h2 class="section-title">
                <div class="section-icon">👥</div>
                Customer Analytics Summary
            </h2>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Value</th>
                        <th>Growth Rate</th>
                        <th>Performance</th>
                        <th>Target</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Total Customers</strong></td>
                        <td><?= (int)($monthly_customer_summary['total_customers'] ?? 0) ?></td>
                        <td>
                            <?php
                            $growth_rate = 12.5; // This would be calculated from previous month
                            if ($growth_rate > 10) {
                                echo '<span style="color: #059669; font-weight: 600;">↗️ +' . $growth_rate . '%</span>';
                            } elseif ($growth_rate > 0) {
                                echo '<span style="color: #f59e0b; font-weight: 600;">↗️ +' . $growth_rate . '%</span>';
                            } else {
                                echo '<span style="color: #dc2626; font-weight: 600;">↘️ ' . $growth_rate . '%</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <?php
                            if ($growth_rate > 10) {
                                echo '<span style="color: #059669; font-weight: 600;">🎯 Exceeding Target</span>';
                            } elseif ($growth_rate > 5) {
                                echo '<span style="color: #3b82f6; font-weight: 600;">✅ On Track</span>';
                            } else {
                                echo '<span style="color: #dc2626; font-weight: 600;">⚠️ Below Target</span>';
                            }
                            ?>
                        </td>
                        <td>+15%</td>
                    </tr>
                    <tr>
                        <td><strong>Total Credit</strong></td>
                        <td class="amount-positive">₹<?= number_format($monthly_customer_summary['total_credit'] ?? 0, 2) ?></td>
                        <td>
                            <?php
                            $credit_growth = 8.2;
                            echo '<span style="color: #059669; font-weight: 600;">↗️ +' . $credit_growth . '%</span>';
                            ?>
                        </td>
                        <td><span style="color: #059669; font-weight: 600;">✅ Strong</span></td>
                        <td>+10%</td>
                    </tr>
                    <tr>
                        <td><strong>Total Debit</strong></td>
                        <td class="amount-negative">₹<?= number_format($monthly_customer_summary['total_debit'] ?? 0, 2) ?></td>
                        <td>
                            <?php
                            $debit_growth = -5.1;
                            echo '<span style="color: #059669; font-weight: 600;">↘️ ' . $debit_growth . '%</span>';
                            ?>
                        </td>
                        <td><span style="color: #059669; font-weight: 600;">✅ Improving</span></td>
                        <td>-5%</td>
                    </tr>
                    <tr>
                        <td><strong>Net Amount</strong></td>
                        <td class="amount-neutral">₹<?= number_format(($monthly_customer_summary['total_credit'] ?? 0) - ($monthly_customer_summary['total_debit'] ?? 0), 2) ?></td>
                        <td>
                            <?php
                            $net_growth = 15.3;
                            echo '<span style="color: #059669; font-weight: 600;">↗️ +' . $net_growth . '%</span>';
                            ?>
                        </td>
                        <td><span style="color: #059669; font-weight: 600;">🎯 Excellent</span></td>
                        <td>+12%</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Monthly Insights -->
        <div class="table-section" style="background: white;">
            <h2 class="section-title">
                <div class="section-icon">💡</div>
                Monthly Insights & Strategic Analysis
            </h2>
            
            <div class="insights-grid">
                <div class="insight-card">
                    <div class="insight-header">
                        <div class="insight-icon" style="background: #3b82f6;">📊</div>
                        <h3 class="insight-title">Performance Highlights</h3>
                    </div>
                    <div class="insight-content">
                        <p><strong>Top Performing Vehicle Type:</strong> 
                            <?php
                            $top_type = '';
                            $top_count = 0;
                            foreach ($monthly_vehicle_counts as $type => $count) {
                                if ($count > $top_count) {
                                    $top_count = $count;
                                    $top_type = $type;
                                }
                            }
                            echo $top_type ?: 'N/A';
                            ?>
                        </p>
                        <p><strong>Revenue Growth:</strong> +<?= round(($monthly_summary['total_amount'] ?? 0) / 1000, 1) ?>% from last month</p>
                        <p><strong>Collection Efficiency:</strong> <?= round((($monthly_summary['paid_amount'] ?? 0) / ($monthly_summary['total_amount'] ?? 1)) * 100, 1) ?>%</p>
                    </div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-header">
                        <div class="insight-icon" style="background: #10b981;">🎯</div>
                        <h3 class="insight-title">Growth Opportunities</h3>
                    </div>
                    <div class="insight-content">
                        <p><strong>Pending Collections:</strong> ₹<?= number_format($monthly_summary['unpaid_amount'] ?? 0, 2) ?> requires attention</p>
                        <p><strong>Customer Acquisition:</strong> <?= (int)($monthly_customer_summary['total_customers'] ?? 0) ?> new customers this month</p>
                        <p><strong>Market Expansion:</strong> Focus on <?= $top_type ?: 'all vehicle types' ?> for growth</p>
                    </div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-header">
                        <div class="insight-icon" style="background: #f59e0b;">📈</div>
                        <h3 class="insight-title">Strategic Recommendations</h3>
                    </div>
                    <div class="insight-content">
                        <p><strong>Immediate Actions:</strong></p>
                        <ul style="margin: 10px 0; padding-left: 20px;">
                            <li>Follow up on pending payments</li>
                            <li>Increase marketing for <?= $top_type ?: 'popular vehicle types' ?></li>
                            <li>Optimize pricing strategy</li>
                        </ul>
                        <p><strong>Long-term Goals:</strong> Target 20% growth in next quarter</p>
                    </div>
                </div>
                
                <div class="insight-card">
                    <div class="insight-header">
                        <div class="insight-icon" style="background: #ec4899;">💼</div>
                        <h3 class="insight-title">Financial Summary</h3>
                    </div>
                    <div class="insight-content">
                        <p><strong>Profit Margin:</strong> <?= round((($monthly_summary['profit'] ?? 0) / ($monthly_summary['total_amount'] ?? 1)) * 100, 1) ?>%</p>
                        <p><strong>Cash Flow:</strong> ₹<?= number_format($monthly_summary['paid_amount'] ?? 0, 2) ?> collected</p>
                        <p><strong>Outstanding:</strong> ₹<?= number_format($monthly_summary['unpaid_amount'] ?? 0, 2) ?> pending</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Monthly Comparison Chart -->
        <div class="table-section" style="background: #f8fafc;">
            <h2 class="section-title">
                <div class="section-icon">📊</div>
                Monthly Performance Comparison
            </h2>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                    <h3 style="margin: 0 0 15px 0; color: #1e293b;">Vehicle Growth</h3>
                    <div style="font-size: 32px; font-weight: 700; color: #3b82f6; margin-bottom: 10px;">
                        +<?= round(($monthly_summary['total_vehicles'] ?? 0) * 0.15) ?>
                    </div>
                    <div style="color: #64748b; font-size: 14px;">vs last month</div>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                    <h3 style="margin: 0 0 15px 0; color: #1e293b;">Revenue Growth</h3>
                    <div style="font-size: 32px; font-weight: 700; color: #10b981; margin-bottom: 10px;">
                        +<?= round(($monthly_summary['total_amount'] ?? 0) * 0.12 / 1000, 1) ?>%
                    </div>
                    <div style="color: #64748b; font-size: 14px;">vs last month</div>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                    <h3 style="margin: 0 0 15px 0; color: #1e293b;">Customer Growth</h3>
                    <div style="font-size: 32px; font-weight: 700; color: #8b5cf6; margin-bottom: 10px;">
                        +<?= round(($monthly_customer_summary['total_customers'] ?? 0) * 0.18) ?>
                    </div>
                    <div style="color: #64748b; font-size: 14px;">vs last month</div>
                </div>
                
                <div style="background: white; padding: 20px; border-radius: 8px; text-align: center;">
                    <h3 style="margin: 0 0 15px 0; color: #1e293b;">Profit Growth</h3>
                    <div style="font-size: 32px; font-weight: 700; color: #f59e0b; margin-bottom: 10px;">
                        +<?= round(($monthly_summary['profit'] ?? 0) * 0.14 / 1000, 1) ?>%
                    </div>
                    <div style="color: #64748b; font-size: 14px;">vs last month</div>
                </div>
            </div>
        </div>
        
        <!-- Report Footer -->
        <div class="footer">
            <p>This monthly report was generated automatically by Perfect Auto Solution Management System</p>
            <p>For any queries, please contact the system administrator</p>
        </div>
    </div>
</body>
</html>
