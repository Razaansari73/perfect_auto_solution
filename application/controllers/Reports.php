<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Reports_model');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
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
        $data['total_records'] = $data['summary']['total_records'] ?? 0;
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
        unset($filters['limit'], $filters['offset'], $filters['page']);
        
        $results = $this->Reports_model->get_filtered($filters);
        $rows = $results['results'] ?? $results;
        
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
        unset($filters['limit'], $filters['offset'], $filters['page']);
        
        $results = $this->Reports_model->get_filtered($filters);
        $rows = $results['results'] ?? $results;
        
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

    // AJAX: List reports (table + pagination)
    public function ajax_list() {
        $page = $this->input->get('page') ?: 1;
        $limit = $this->input->get('limit') ?: 10;
        $search = $this->input->get('search') ?: '';
        $offset = ($page - 1) * $limit;
        
        $filters = [
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search
        ];
        
        $data = $this->Reports_model->get_filtered($filters);
        $results = isset($data['results']) ? $data['results'] : [];
        $total_records = isset($data['summary']['total_records']) ? $data['summary']['total_records'] : 0;
        $total_pages = ceil($total_records / $limit);

        // Table rows HTML
        $rows = '';
        if (empty($results)) {
            $rows = '<tr><td colspan="6" class="px-6 py-4 text-center text-gray-500">No reports found.</td></tr>';
        } else {
            foreach ($results as $row) {
                $statusClass = $row['payment_status'] == 'Paid' ? 'status-paid' : 'status-unpaid';
                $rows .= '<tr>
                    <td>'.htmlspecialchars($row['vehicle_type']).'</td>
                    <td>'.htmlspecialchars($row['customer_name']).'</td>
                    <td>'.htmlspecialchars($row['mobile_number']).'</td>
                    <td><strong>₹'.number_format($row['amount'], 2).'</strong></td>
                    <td>
                        <span class="status-badge '.$statusClass.'">
                            '.htmlspecialchars($row['payment_status']).'
                        </span>
                    </td>
                    <td>'.date('d/m/Y', strtotime($row['entry_date'])).'</td>
                </tr>';
            }
        }

        // Pagination HTML
        $pagination = '';
        if ($total_pages > 1) {
            $pagination .= '<div class="flex justify-between items-center">';
            $pagination .= '<div class="text-sm text-gray-700">';
            $pagination .= 'Showing ' . (($page - 1) * $limit) + 1 . ' to ' . min($page * $limit, $total_records) . ' of ' . $total_records . ' results';
            $pagination .= '</div>';
            $pagination .= '<div class="flex space-x-2">';
            
            if ($page > 1) {
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="'.($page - 1).'">Previous</button>';
            }
            
            for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++) {
                $activeClass = $i == $page ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-50';
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium '.$activeClass.'" data-page="'.$i.'">'.$i.'</button>';
            }
            
            if ($page < $total_pages) {
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="'.($page + 1).'">Next</button>';
            }
            
            $pagination .= '</div></div>';
        }

        echo json_encode([
            'table' => $rows,
            'pagination' => $pagination
        ]);
        exit;
    }
} 