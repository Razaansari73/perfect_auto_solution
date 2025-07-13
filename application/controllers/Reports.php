<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Reports_model');
    }

    public function index() {
        $filters = $this->input->get() ?: [];
        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 10;
        $page = isset($filters['page']) ? (int)$filters['page'] : 1;
        $offset = ($page - 1) * $limit;
        $filters['limit'] = $limit;
        $filters['offset'] = $offset;
        $data = $this->Reports_model->get_filtered($filters);
        $data['filters'] = $filters;
        $data['active_page'] = 'reports';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        $data['title'] = 'Reports';
        $data['current_page'] = $page;
        $data['per_page'] = $limit;
        $data['total_records'] = isset($data['summary']['total_records']) ? $data['summary']['total_records'] : 0;
        $data['total_pages'] = ceil($data['total_records'] / $limit);
        $this->load->view('templates/header', $data);
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }

    public function filter() {
        $filters = $this->input->post();
        $data = $this->Reports_model->get_filtered($filters);
        $data['filters'] = $filters;
        $data['active_page'] = 'reports';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        $this->load->view('templates/header', $data);
        $this->load->view('reports/index', $data);
        $this->load->view('templates/footer');
    }

    public function export_excel() {
        $filters = $this->input->get() ?: [];
        // Remove pagination filters for export
        unset($filters['limit']);
        unset($filters['offset']);
        unset($filters['page']);
        $results = $this->Reports_model->get_filtered($filters);
        $rows = isset($results['results']) ? $results['results'] : $results;
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="reports_export.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Vehicle Type', 'Customer Name', 'Mobile Number', 'Amount', 'Payment Status', 'Entry Date']);
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['vehicle_type'],
                $row['customer_name'],
                $row['mobile_number'],
                $row['amount'],
                $row['payment_status'],
                $row['entry_date'],
            ]);
        }
        fclose($output);
        exit;
    }

    public function export_pdf() {
        $filters = $this->input->get() ?: [];
        // Remove pagination filters for export
        unset($filters['limit']);
        unset($filters['offset']);
        unset($filters['page']);
        $results = $this->Reports_model->get_filtered($filters);
        $rows = isset($results['results']) ? $results['results'] : $results;
        // Simple PDF output using HTML
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment;filename="reports_export.pdf"');
        echo '<h2>Reports Export</h2>';
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<tr><th>Vehicle Type</th><th>Customer Name</th><th>Mobile Number</th><th>Amount</th><th>Payment Status</th><th>Entry Date</th></tr>';
        foreach ($rows as $row) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['vehicle_type']) . '</td>';
            echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
            echo '<td>' . htmlspecialchars($row['mobile_number']) . '</td>';
            echo '<td>' . htmlspecialchars($row['amount']) . '</td>';
            echo '<td>' . htmlspecialchars($row['payment_status']) . '</td>';
            echo '<td>' . htmlspecialchars($row['entry_date']) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        exit;
    }
} 