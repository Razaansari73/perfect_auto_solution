<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('vehicle_model');
        $this->load->model('customer_model');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
        
        // Update last activity
        $this->session->set_userdata('last_activity', time());
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['active_page'] = 'dashboard';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        
        // Get overall summary (not just today)
        $summary = $this->vehicle_model->get_overall_summary();
        
        // Ensure summary has all required fields with fallbacks
        $data['summary'] = [
            'date' => date('Y-m-d'),
            'vehicleCounts' => $summary['vehicleCounts'] ?? ['Car' => 0, 'Bike' => 0, 'Auto' => 0],
            'totalVehicles' => $summary['totalVehicles'] ?? 0,
            'totalAmount' => $summary['totalAmount'] ?? 0,
            'paidAmount' => $summary['paidAmount'] ?? 0,
            'unpaidAmount' => $summary['unpaidAmount'] ?? 0,
            'profit' => $summary['profit'] ?? 0,
            'paymentStats' => $summary['paymentStats'] ?? ['Paid' => ['count' => 0, 'amount' => 0], 'Unpaid' => ['count' => 0, 'amount' => 0]]
        ];
        
        // Get overall customer summary (not just today)
        $customer_summary = $this->customer_model->get_overall_customer_summary();
        $data['customer_summary'] = [
            'total_customers' => $customer_summary['total_customers'] ?? 0,
            'total_transactions' => $customer_summary['total_transactions'] ?? 0,
            'total_credit' => $customer_summary['total_credit'] ?? 0,
            'total_debit' => $customer_summary['total_debit'] ?? 0,
            'net_amount' => $customer_summary['net_amount'] ?? 0,
            'balance_stats' => $customer_summary['balance_stats'] ?? ['positive_balance' => 0, 'negative_balance' => 0, 'zero_balance' => 0]
        ];
        
        // Get today's date for daily data
        $today = date('Y-m-d');
        
        // Get weekly stats for current week
        $weekly_stats = $this->vehicle_model->get_weekly_stats($today);
        $data['weekly_stats'] = $weekly_stats ? array_map(function($item) {
            return is_object($item) ? (array)$item : $item;
        }, $weekly_stats) : [];
        
        // Get weekly customer stats
        $weekly_customer_stats = $this->customer_model->get_weekly_customer_stats($today);
        $data['weekly_customer_stats'] = $weekly_customer_stats ? array_map(function($item) {
            return is_object($item) ? (array)$item : $item;
        }, $weekly_customer_stats) : [];
        
        // Get monthly stats for current month
        $current_month = (int)date('m');
        $current_year = (int)date('Y');
        $monthly = $this->vehicle_model->get_monthly_stats($current_year, $current_month);
        
        // Process monthly vehicle counts
        $data['monthly_vehicle_counts'] = ['Car' => 0, 'Bike' => 0, 'Auto' => 0];
        if (!empty($monthly['vehicle_counts'])) {
            foreach ($monthly['vehicle_counts'] as $row) {
                $data['monthly_vehicle_counts'][$row['vehicle_type']] = $row['count'];
            }
        }
        
        // Process monthly summary with error handling
        $monthly_totals = $monthly['monthly_totals'] ?? null;
        $data['monthly_summary'] = [
            'total_vehicles' => $monthly_totals ? ($monthly_totals->total_vehicles ?? 0) : 0,
            'total_amount' => $monthly_totals ? ($monthly_totals->total_amount ?? 0) : 0,
            'paid_amount' => $monthly_totals ? ($monthly_totals->paid_amount ?? 0) : 0,
            'unpaid_amount' => $monthly_totals ? ($monthly_totals->unpaid_amount ?? 0) : 0,
            'profit' => $monthly_totals ? ($monthly_totals->paid_amount ?? 0) : 0,
        ];
        
        // Get monthly customer stats
        $monthly_customer = $this->customer_model->get_monthly_customer_stats($current_year, $current_month);
        $data['monthly_customer_summary'] = [
            'total_customers' => $monthly_customer['customer_counts']->total_customers ?? 0,
            'first_half' => $monthly_customer['customer_counts']->first_half ?? 0,
            'second_half' => $monthly_customer['customer_counts']->second_half ?? 0,
            'total_transactions' => $monthly_customer['transaction_summary']->total_transactions ?? 0,
            'total_credit' => $monthly_customer['transaction_summary']->total_credit ?? 0,
            'total_debit' => $monthly_customer['transaction_summary']->total_debit ?? 0
        ];
        
        // Set current month and year
        $data['month'] = $current_month;
        $data['year'] = $current_year;
        $data['week_ending'] = $today;
        
        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    public function daily_summary() {
        $date = $this->input->get('date') ?: date('Y-m-d');
        $summary = $this->vehicle_model->get_daily_summary($date);
        
        if ($this->input->is_ajax_request() || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            echo json_encode(['summary' => $summary]);
            return;
        }
        
        $data['summary'] = $summary;
        $this->load->view('dashboard/daily_summary', $data);
    }

    public function daily_customer_summary() {
        $date = $this->input->get('date') ?: date('Y-m-d');
        $customer_summary = $this->customer_model->get_daily_customer_summary($date);
        
        if ($this->input->is_ajax_request() || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            echo json_encode(['customer_summary' => $customer_summary]);
            return;
        }
        
        $data['customer_summary'] = $customer_summary;
        $this->load->view('dashboard/daily_customer_summary', $data);
    }

    public function weekly_stats() {
        $end_date = $this->input->get('week_ending') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
        
        $weekly_stats = $weekly_stats ? array_map(function($item) {
            return is_object($item) ? (array)$item : $item;
        }, $weekly_stats) : [];
        
        if ($this->input->is_ajax_request() || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            echo json_encode(['weekly_stats' => $weekly_stats]);
            return;
        }
        
        $data['weekly_stats'] = $weekly_stats;
        $this->load->view('dashboard/weekly_stats', $data);
    }

    public function monthly_stats() {
        $year = $this->input->get('year') ?: date('Y');
        $month = $this->input->get('month') ?: date('n');
        $monthly = $this->vehicle_model->get_monthly_stats($year, $month);
        
        $monthly_vehicle_counts = ['Car' => 0, 'Bike' => 0, 'Auto' => 0];
        if (!empty($monthly['vehicle_counts'])) {
            foreach ($monthly['vehicle_counts'] as $row) {
                $monthly_vehicle_counts[$row['vehicle_type']] = $row['count'];
            }
        }
        
        $monthly_summary = [
            'total_vehicles' => $monthly['monthly_totals']->total_vehicles ?? 0,
            'total_amount' => $monthly['monthly_totals']->total_amount ?? 0,
            'paid_amount' => $monthly['monthly_totals']->paid_amount ?? 0,
            'unpaid_amount' => $monthly['monthly_totals']->unpaid_amount ?? 0,
            'profit' => $monthly['monthly_totals']->paid_amount ?? 0,
        ];
        
        if ($this->input->is_ajax_request() || strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            echo json_encode([
                'monthly_vehicle_counts' => $monthly_vehicle_counts,
                'monthly_summary' => $monthly_summary
            ]);
            return;
        }
        
        $data['monthly_vehicle_counts'] = $monthly_vehicle_counts;
        $data['monthly_summary'] = $monthly_summary;
        $this->load->view('dashboard/monthly_stats', $data);
    }

    public function export_daily() {
        $date = $this->input->get('date') ?: date('Y-m-d');
        $summary = $this->vehicle_model->get_daily_summary($date);
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment;filename=\"daily_summary_{$date}.csv\"");
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Total Vehicles', 'Paid Amount', 'Unpaid Amount', 'Profit']);
        fputcsv($output, [$date, $summary['totalVehicles'], $summary['paidAmount'], $summary['unpaidAmount'], $summary['profit']]);
        fclose($output);
        exit;
    }

    public function export_weekly() {
        $end_date = $this->input->get('week_ending') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
        
        // Convert stdClass objects to arrays if needed
        if ($weekly_stats) {
            $weekly_stats = array_map(function($item) {
                return is_object($item) ? (array)$item : $item;
            }, $weekly_stats);
        } else {
            $weekly_stats = [];
        }
        
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment;filename=\"weekly_stats_{$end_date}.csv\"");
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Total Vehicles', 'Total Amount', 'Paid Amount', 'Unpaid Amount', 'Profit']);
        foreach ($weekly_stats as $row) {
            fputcsv($output, [
                $row['date'],
                $row['total_vehicles'],
                $row['total_amount'],
                $row['paid_amount'],
                $row['unpaid_amount'],
                $row['profit'] ?? $row['paid_amount']
            ]);
        }
        fclose($output);
        exit;
    }

    public function export_monthly() {
        $year = $this->input->get('year') ?: date('Y');
        $month = $this->input->get('month') ?: date('n');
        $monthly = $this->vehicle_model->get_monthly_stats($year, $month);
        $monthly_vehicle_counts = [
            'Car' => 0,
            'Bike' => 0,
            'Auto' => 0
        ];
        if (!empty($monthly['vehicle_counts'])) {
            foreach ($monthly['vehicle_counts'] as $row) {
                $monthly_vehicle_counts[$row['vehicle_type']] = $row['count'];
            }
        }
        $monthly_summary = [
            'total_vehicles' => $monthly['monthly_totals']->total_vehicles ?? 0,
            'total_amount' => $monthly['monthly_totals']->total_amount ?? 0,
            'paid_amount' => $monthly['monthly_totals']->paid_amount ?? 0,
            'unpaid_amount' => $monthly['monthly_totals']->unpaid_amount ?? 0,
            'profit' => $monthly['monthly_totals']->paid_amount ?? 0,
        ];
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment;filename=\"monthly_stats_{$year}_{$month}.csv\"");
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Vehicle Type', 'Total']);
        foreach ($monthly_vehicle_counts as $type => $count) {
            fputcsv($output, [$type, $count]);
        }
        fputcsv($output, []);
        fputcsv($output, ['Total Vehicles', $monthly_summary['total_vehicles']]);
        fputcsv($output, ['Total Amount', $monthly_summary['total_amount']]);
        fputcsv($output, ['Paid Amount', $monthly_summary['paid_amount']]);
        fputcsv($output, ['Unpaid Amount', $monthly_summary['unpaid_amount']]);
        fputcsv($output, ['Profit', $monthly_summary['profit']]);
        fclose($output);
        exit;
    }

    public function export_daily_pdf() {
        $date = $this->input->get('date') ?: date('Y-m-d');
        $summary = $this->vehicle_model->get_daily_summary($date);
        
        // Ensure we have valid data
        $total_vehicles = $summary['totalVehicles'] ?? 0;
        $total_amount = $summary['totalAmount'] ?? 0;
        $paid_amount = $summary['paidAmount'] ?? 0;
        $unpaid_amount = $summary['unpaidAmount'] ?? 0;
        $profit = $summary['profit'] ?? 0;
        $vehicle_counts = $summary['vehicleCounts'] ?? ['Car' => 0, 'Bike' => 0, 'Auto' => 0];
        
        // Create HTML content for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Daily Summary Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .header h1 { color: #333; margin: 0; font-size: 28px; }
                .header p { color: #666; margin: 5px 0; font-size: 14px; }
                .summary-grid { display: table; width: 100%; margin: 20px 0; border-collapse: collapse; }
                .summary-item { display: table-cell; text-align: center; padding: 15px; border: 1px solid #ddd; vertical-align: top; }
                .summary-item h3 { margin: 0 0 10px 0; color: #333; font-size: 16px; }
                .summary-item .value { font-size: 24px; font-weight: bold; color: #007bff; }
                .vehicle-stats { margin: 20px 0; }
                .vehicle-stats h3 { color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px; font-size: 18px; }
                .vehicle-item { display: table; width: 100%; margin: 5px 0; }
                .vehicle-item span:first-child { display: table-cell; width: 70%; font-weight: bold; }
                .vehicle-item span:last-child { display: table-cell; width: 30%; text-align: right; }
                .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; border-top: 1px solid #ddd; padding-top: 10px; }
                .no-data { text-align: center; color: #666; font-style: italic; padding: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Daily Summary Report</h1>
                <p>Date: ' . date('F j, Y', strtotime($date)) . '</p>
                <p>Generated on: ' . date('F j, Y g:i A') . '</p>
            </div>
            
            <div class="summary-grid">
                <div class="summary-item">
                    <h3>Total Vehicles</h3>
                    <div class="value">' . $total_vehicles . '</div>
                </div>
                <div class="summary-item">
                    <h3>Total Amount</h3>
                    <div class="value">₹' . number_format($total_amount, 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Paid Amount</h3>
                    <div class="value">₹' . number_format($paid_amount, 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Unpaid Amount</h3>
                    <div class="value">₹' . number_format($unpaid_amount, 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Profit</h3>
                    <div class="value">₹' . number_format($profit, 2) . '</div>
                </div>
            </div>
            
            <div class="vehicle-stats">
                <h3>Vehicle Breakdown</h3>';
        
        if (is_array($vehicle_counts) && !empty(array_filter($vehicle_counts))) {
            foreach ($vehicle_counts as $type => $count) {
                if ($count > 0) {
                    $html .= '
                    <div class="vehicle-item">
                        <span>' . htmlspecialchars($type) . '</span>
                        <span>' . $count . ' vehicles</span>
                    </div>';
                }
            }
        } else {
            $html .= '<div class="no-data">No vehicle data available for this date</div>';
        }
        
        $html .= '
            </div>
            
            <div class="footer">
                <p>Perfect Auto Solution - Daily Summary Report</p>
            </div>
        </body>
        </html>';
        
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment;filename=\"daily_summary_{$date}.pdf\"");
        
        echo $html;
        exit;
    }

    public function export_weekly_pdf() {
        $end_date = $this->input->get('week_ending') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
        
        // Convert stdClass objects to arrays if needed
        if ($weekly_stats) {
            $weekly_stats = array_map(function($item) {
                return is_object($item) ? (array)$item : $item;
            }, $weekly_stats);
        } else {
            $weekly_stats = [];
        }
        
        // Calculate weekly totals
        $weekly_totals = [
            'total_vehicles' => 0,
            'total_amount' => 0,
            'paid_amount' => 0,
            'unpaid_amount' => 0,
            'profit' => 0
        ];
        
        if (!empty($weekly_stats)) {
            foreach ($weekly_stats as $row) {
                $weekly_totals['total_vehicles'] += $row['total_vehicles'] ?? 0;
                $weekly_totals['total_amount'] += $row['total_amount'] ?? 0;
                $weekly_totals['paid_amount'] += $row['paid_amount'] ?? 0;
                $weekly_totals['unpaid_amount'] += $row['unpaid_amount'] ?? 0;
                $weekly_totals['profit'] += $row['paid_amount'] ?? 0;
            }
        }
        
        // Create HTML content for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Weekly Statistics Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .header h1 { color: #333; margin: 0; font-size: 28px; }
                .header p { color: #666; margin: 5px 0; font-size: 14px; }
                .summary-grid { display: table; width: 100%; margin: 20px 0; border-collapse: collapse; }
                .summary-item { display: table-cell; text-align: center; padding: 15px; border: 1px solid #ddd; vertical-align: top; }
                .summary-item h3 { margin: 0 0 10px 0; color: #333; font-size: 16px; }
                .summary-item .value { font-size: 20px; font-weight: bold; color: #007bff; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background-color: #f8f9fa; font-weight: bold; color: #333; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; border-top: 1px solid #ddd; padding-top: 10px; }
                .no-data { text-align: center; color: #666; font-style: italic; padding: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Weekly Statistics Report</h1>
                <p>Week Ending: ' . date('F j, Y', strtotime($end_date)) . '</p>
                <p>Generated on: ' . date('F j, Y g:i A') . '</p>
            </div>
            
            <div class="summary-grid">
                <div class="summary-item">
                    <h3>Total Vehicles</h3>
                    <div class="value">' . $weekly_totals['total_vehicles'] . '</div>
                </div>
                <div class="summary-item">
                    <h3>Total Amount</h3>
                    <div class="value">₹' . number_format($weekly_totals['total_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Paid Amount</h3>
                    <div class="value">₹' . number_format($weekly_totals['paid_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Unpaid Amount</h3>
                    <div class="value">₹' . number_format($weekly_totals['unpaid_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Profit</h3>
                    <div class="value">₹' . number_format($weekly_totals['profit'], 2) . '</div>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Total Vehicles</th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Unpaid Amount</th>
                        <th>Profit</th>
                    </tr>
                </thead>
                <tbody>';
        
        if (!empty($weekly_stats)) {
            foreach ($weekly_stats as $row) {
                $html .= '
                    <tr>
                        <td>' . date('F j, Y', strtotime($row['date'])) . '</td>
                        <td>' . ($row['total_vehicles'] ?? 0) . '</td>
                        <td>₹' . number_format($row['total_amount'] ?? 0, 2) . '</td>
                        <td>₹' . number_format($row['paid_amount'] ?? 0, 2) . '</td>
                        <td>₹' . number_format($row['unpaid_amount'] ?? 0, 2) . '</td>
                        <td>₹' . number_format($row['paid_amount'] ?? 0, 2) . '</td>
                    </tr>';
            }
        } else {
            $html .= '<tr><td colspan="6" class="no-data">No data available for this week</td></tr>';
        }
        
        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>Perfect Auto Solution - Weekly Statistics Report</p>
            </div>
        </body>
        </html>';
        
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment;filename=\"weekly_stats_{$end_date}.pdf\"");
        
        echo $html;
        exit;
    }

    public function export_monthly_pdf() {
        $year = $this->input->get('year') ?: date('Y');
        $month = $this->input->get('month') ?: date('n');
        $monthly = $this->vehicle_model->get_monthly_stats($year, $month);
        
        // Ensure we have valid data
        $monthly_vehicle_counts = ['Car' => 0, 'Bike' => 0, 'Auto' => 0];
        if (!empty($monthly['vehicle_counts'])) {
            foreach ($monthly['vehicle_counts'] as $row) {
                $monthly_vehicle_counts[$row['vehicle_type']] = $row['count'];
            }
        }
        
        $monthly_summary = [
            'total_vehicles' => $monthly['monthly_totals']->total_vehicles ?? 0,
            'total_amount' => $monthly['monthly_totals']->total_amount ?? 0,
            'paid_amount' => $monthly['monthly_totals']->paid_amount ?? 0,
            'unpaid_amount' => $monthly['monthly_totals']->unpaid_amount ?? 0,
            'profit' => $monthly['monthly_totals']->paid_amount ?? 0,
        ];
        
        $month_name = date('F', mktime(0, 0, 0, $month, 1));
        
        // Create HTML content for PDF
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Monthly Statistics Report</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .header h1 { color: #333; margin: 0; font-size: 28px; }
                .header p { color: #666; margin: 5px 0; font-size: 14px; }
                .summary-grid { display: table; width: 100%; margin: 20px 0; border-collapse: collapse; }
                .summary-item { display: table-cell; text-align: center; padding: 15px; border: 1px solid #ddd; vertical-align: top; }
                .summary-item h3 { margin: 0 0 10px 0; color: #333; font-size: 16px; }
                .summary-item .value { font-size: 20px; font-weight: bold; color: #007bff; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background-color: #f8f9fa; font-weight: bold; color: #333; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .footer { margin-top: 30px; text-align: center; color: #666; font-size: 12px; border-top: 1px solid #ddd; padding-top: 10px; }
                .no-data { text-align: center; color: #666; font-style: italic; padding: 20px; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>Monthly Statistics Report</h1>
                <p>Month: ' . $month_name . ' ' . $year . '</p>
                <p>Generated on: ' . date('F j, Y g:i A') . '</p>
            </div>
            
            <div class="summary-grid">
                <div class="summary-item">
                    <h3>Total Vehicles</h3>
                    <div class="value">' . $monthly_summary['total_vehicles'] . '</div>
                </div>
                <div class="summary-item">
                    <h3>Total Amount</h3>
                    <div class="value">₹' . number_format($monthly_summary['total_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Paid Amount</h3>
                    <div class="value">₹' . number_format($monthly_summary['paid_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Unpaid Amount</h3>
                    <div class="value">₹' . number_format($monthly_summary['unpaid_amount'], 2) . '</div>
                </div>
                <div class="summary-item">
                    <h3>Profit</h3>
                    <div class="value">₹' . number_format($monthly_summary['profit'], 2) . '</div>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Vehicle Type</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>';
        
        $has_data = false;
        foreach ($monthly_vehicle_counts as $type => $count) {
            if ($count > 0) {
                $has_data = true;
                $html .= '
                <tr>
                    <td>' . htmlspecialchars($type) . '</td>
                    <td>' . $count . '</td>
                </tr>';
            }
        }
        
        if (!$has_data) {
            $html .= '<tr><td colspan="2" class="no-data">No vehicle data available for this month</td></tr>';
        }
        
        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>Perfect Auto Solution - Monthly Statistics Report</p>
            </div>
        </body>
        </html>';
        
        // Set headers for PDF download
        header('Content-Type: application/pdf');
        header("Content-Disposition: attachment;filename=\"monthly_stats_{$year}_{$month}.pdf\"");
        
        echo $html;
        exit;
    }
} 