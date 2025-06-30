<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('vehicle_model');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        $data['title'] = 'Dashboard';
        $data['active_page'] = 'dashboard';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        // Ensure these variables are always set
        $data['monthly_vehicle_counts'] = isset($data['monthly_vehicle_counts']) ? $data['monthly_vehicle_counts'] : ['Car'=>0,'Bike'=>0,'Auto'=>0];
        $data['monthly_summary'] = isset($data['monthly_summary']) ? $data['monthly_summary'] : [
            'total_vehicles'=>0,'total_amount'=>0,'paid_amount'=>0,'unpaid_amount'=>0,'profit'=>0
        ];
        $data['month'] = isset($data['month']) ? $data['month'] : (int)date('m');
        $data['year'] = isset($data['year']) ? $data['year'] : (int)date('Y');
        
        // Get today's summary
        $today = date('Y-m-d');
        $data['summary'] = $this->vehicle_model->get_daily_summary($today);
        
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

    public function weekly_stats() {
        $end_date = $this->input->get('week_ending') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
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
        header('Content-Disposition: attachment;filename="daily_summary_{$date}.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Total Vehicles', 'Paid Amount', 'Unpaid Amount', 'Profit']);
        fputcsv($output, [$date, $summary['totalVehicles'], $summary['paidAmount'], $summary['unpaidAmount'], $summary['profit']]);
        fclose($output);
        exit;
    }

    public function export_weekly() {
        $end_date = $this->input->get('week_ending') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="weekly_stats_{$end_date}.csv"');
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
        header('Content-Disposition: attachment;filename="monthly_stats_{$year}_{$month}.csv"');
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
} 