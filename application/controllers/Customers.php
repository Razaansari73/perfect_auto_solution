<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->model('Transaction_model');
        $this->load->model('Vehicle_model');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        $filters = $this->input->get() ?: [];
        $limit = (int)($filters['limit'] ?? 10);
        $page = (int)($filters['page'] ?? 1);
        $offset = ($page - 1) * $limit;
        $search = $filters['search'] ?? '';
        
        $customers = $this->Customer_model->get_customers($limit, $offset, $search);
        $total_customers = $this->Customer_model->count_customers($search);
        
        // Get balance for each customer
        foreach ($customers as &$customer) {
            $customer['balance'] = $this->Customer_model->get_customer_balance($customer['id']);
        }
        
        $data = [
            'customers' => $customers,
            'total_customers' => $total_customers,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total_customers / $limit),
            'filters' => $filters,
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Customers'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/index', $data);
        $this->load->view('templates/footer');
    }

    public function create() {
        if ($this->input->post()) {
            $data = [
                'customer_name' => $this->input->post('customer_name'),
                'mobile_number' => $this->input->post('mobile_number'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'status' => 'active'
            ];
            
            // Check if customer already exists
            if ($this->Customer_model->get_customer_by_mobile($data['mobile_number'])) {
                $this->session->set_flashdata('error', 'Customer with this mobile number already exists.');
                redirect('customers/create');
            }
            
            $customer_id = $this->Customer_model->create_customer($data);
            if ($customer_id) {
                // Handle materials
                $materials = $this->input->post('materials');
                $materials_date = $this->input->post('materials_date');
                if ($materials && is_array($materials)) {
                    foreach ($materials as &$mat) {
                        $mat['date'] = $materials_date;
                    }
                    unset($mat);
                    $this->Customer_model->add_materials($customer_id, $materials);
                }
                $this->session->set_flashdata('success', 'Customer created successfully.');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to create customer.');
            }
        }
        
        $data = [
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Add Customer'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/create', $data);
        $this->load->view('templates/footer');
    }

    public function edit($id) {
        $customer = $this->Customer_model->get_customer($id);
        if (!$customer) {
            show_404();
        }
        
        if ($this->input->post()) {
            $data = [
                'customer_name' => $this->input->post('customer_name'),
                'mobile_number' => $this->input->post('mobile_number'),
                'email' => $this->input->post('email'),
                'address' => $this->input->post('address'),
                'status' => $this->input->post('status')
            ];
            
            // Check if mobile number is already taken by another customer
            $existing = $this->Customer_model->get_customer_by_mobile($data['mobile_number']);
            if ($existing && $existing['id'] != $id) {
                $this->session->set_flashdata('error', 'Mobile number is already registered with another customer.');
                redirect('customers/edit/' . $id);
            }
            
            if ($this->Customer_model->update_customer($id, $data)) {
                // Handle materials
                $materials = $this->input->post('materials');
                if ($materials && is_array($materials)) {
                    $this->Customer_model->update_materials($id, $materials);
                }
                $this->session->set_flashdata('success', 'Customer updated successfully.');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to update customer.');
            }
        }
        
        $data = [
            'customer' => $customer,
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Edit Customer'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/edit', $data);
        $this->load->view('templates/footer');
    }

    public function view($id) {
        $customer = $this->Customer_model->get_customer($id);
        if (!$customer) {
            show_404();
        }
        
        $filters = $this->input->get() ?: [];
        $limit = (int)($filters['limit'] ?? 10);
        $page = (int)($filters['page'] ?? 1);
        $offset = ($page - 1) * $limit;
        
        $transactions = $this->Customer_model->get_customer_transactions($id, $limit, $offset);
        $total_transactions = $this->Customer_model->count_customer_transactions($id);
        $summary = $this->Customer_model->get_customer_summary($id);
        
        $data = [
            'customer' => $customer,
            'transactions' => $transactions,
            'total_transactions' => $total_transactions,
            'summary' => $summary,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total_transactions / $limit),
            'filters' => $filters,
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Customer Details'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/view', $data);
        $this->load->view('templates/footer');
    }

    public function add_payment($customer_id) {
        $customer = $this->Customer_model->get_customer($customer_id);
        if (!$customer) {
            show_404();
        }
        
        if ($this->input->post()) {
            $amount = (float)$this->input->post('amount');
            $description = $this->input->post('description');
            $vehicle_id = $this->input->post('vehicle_id') ?: null;
            
            if ($amount <= 0) {
                $this->session->set_flashdata('error', 'Amount must be greater than zero.');
                redirect('customers/add_payment/' . $customer_id);
            }
            
            $transaction_id = $this->Transaction_model->add_payment($customer_id, $amount, $description, $vehicle_id);
            // Save new materials if provided
            $materials = $this->input->post('materials');
            $materials_date = $this->input->post('materials_date');
            if ($materials && is_array($materials)) {
                foreach ($materials as &$mat) {
                    $mat['date'] = $materials_date;
                }
                unset($mat);
                $this->Customer_model->add_materials($customer_id, array_filter($materials, function($m) {
                    return !empty($m['material_name']) && !empty($m['rate']) && !empty($m['quantity']);
                }));
            }
            if ($transaction_id) {
                $this->session->set_flashdata('success', 'Payment added successfully.');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to add payment.');
            }
        }
        
        // Get customer's vehicles for dropdown
        $vehicles = $this->Vehicle_model->get_vehicles(100, 0, '');
        
        $data = [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Add Payment'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/add_payment', $data);
        $this->load->view('templates/footer');
    }

    public function add_charge($customer_id) {
        $customer = $this->Customer_model->get_customer($customer_id);
        if (!$customer) {
            show_404();
        }
        
        if ($this->input->post()) {
            $amount = (float)$this->input->post('amount');
            $description = $this->input->post('description');
            $vehicle_id = $this->input->post('vehicle_id') ?: null;
            
            if ($amount <= 0) {
                $this->session->set_flashdata('error', 'Amount must be greater than zero.');
                redirect('customers/add_charge/' . $customer_id);
            }
            
            $transaction_id = $this->Transaction_model->add_charge($customer_id, $amount, $description, $vehicle_id);
            // Save new materials if provided
            $materials = $this->input->post('materials');
            $materials_date = $this->input->post('materials_date');
            if ($materials && is_array($materials)) {
                foreach ($materials as &$mat) {
                    $mat['date'] = $materials_date;
                }
                unset($mat);
                $this->Customer_model->add_materials($customer_id, array_filter($materials, function($m) {
                    return !empty($m['material_name']) && !empty($m['rate']) && !empty($m['quantity']);
                }));
            }
            if ($transaction_id) {
                $this->session->set_flashdata('success', 'Charge added successfully.');
                redirect('customers');
            } else {
                $this->session->set_flashdata('error', 'Failed to add charge.');
            }
        }
        
        // Get customer's vehicles for dropdown
        $vehicles = $this->Vehicle_model->get_vehicles(100, 0, '');
        
        $data = [
            'customer' => $customer,
            'vehicles' => $vehicles,
            'active_page' => 'customers',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Add Charge'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/add_charge', $data);
        $this->load->view('templates/footer');
    }

    

    // AJAX: List customers (table + pagination)
    public function ajax_list() {
        $page = (int)($this->input->get('page') ?: 1);
        $limit = (int)($this->input->get('limit') ?: 10);
        $search = $this->input->get('search') ?: '';
        $offset = ($page - 1) * $limit;

        $customers = $this->Customer_model->get_customers($limit, $offset, $search);
        $total_customers = $this->Customer_model->count_customers($search);
        $total_pages = ceil($total_customers / $limit);

        // Get balance for each customer
        foreach ($customers as &$customer) {
            $customer['balance'] = $this->Customer_model->get_customer_balance($customer['id']);
        }

        // Table rows HTML
        $rows = '';
        if (empty($customers)) {
            $rows = '<tr><td colspan="5" class="px-6 py-4 text-center text-gray-500">No customers found.</td></tr>';
        } else {
            foreach ($customers as $customer) {
                $balance = $customer['balance'];
                $balanceClass = $balance > 0 ? 'text-red-600' : ($balance < 0 ? 'text-green-600' : 'text-gray-600');
                $balanceText = $balance > 0 ? 'Owes ₹' . number_format($balance, 2) : 
                             ($balance < 0 ? 'Credit ₹' . number_format(abs($balance), 2) : '₹0.00');
                
                $rows .= '<tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <div class="text-sm font-medium text-gray-900">'.htmlspecialchars($customer['customer_name']).'</div>
                            '.($customer['address'] ? '<div class="text-sm text-gray-500">'.htmlspecialchars($customer['address']).'</div>' : '').'
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div>
                            <div class="text-sm text-gray-900">'.htmlspecialchars($customer['mobile_number']).'</div>
                            '.($customer['email'] ? '<div class="text-sm text-gray-500">'.htmlspecialchars($customer['email']).'</div>' : '').'
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium '.$balanceClass.'">'.$balanceText.'</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="'.base_url('customers/edit/'.$customer['id']).'" class="text-green-600 hover:text-green-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="'.base_url('customers/add_charge/'.$customer['id']).'" class="text-green-600 hover:text-green-900" title="Add Payment">
                                <i class="fas fa-plus-circle"></i>
                            </a>
                            <a href="'.base_url('customers/add_payment/'.$customer['id']).'" class="text-orange-600 hover:text-orange-900" title="Add Charge">
                                <i class="fas fa-minus-circle"></i>
                            </a>
                            <a href="#" class="text-red-600 hover:text-red-900" onclick="showDeleteConfirm('.$customer['id'].', \''.htmlspecialchars($customer['customer_name']).'\')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
            }
        }

        // Pagination HTML
        $pagination = '';
        if ($total_pages > 1) {
            $pagination .= '<div class="flex justify-between items-center">';
            $pagination .= '<div class="text-sm text-gray-700">';
            $pagination .= 'Showing ' . (($page - 1) * $limit) + 1 . ' to ' . min($page * $limit, $total_customers) . ' of ' . $total_customers . ' results';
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
    // ... existing code ...

    // Transaction History Methods
    public function transaction_history() {
        $filters = $this->input->get() ?: [];
        $limit = (int)($filters['limit'] ?? 20);
        $page = (int)($filters['page'] ?? 1);
        $offset = ($page - 1) * $limit;
        
        $filters['limit'] = $limit;
        $filters['offset'] = $offset;
        
        // Load the Transaction model if not already loaded
        if (!isset($this->Transaction_model)) {
            $this->load->model('Transaction_model');
        }
        
        $transactions = $this->Transaction_model->get_all_transactions($limit, $offset, $filters);
        $total_transactions = $this->Transaction_model->count_all_transactions($filters);
        $summary = $this->Transaction_model->get_all_transaction_summary($filters);
        
        // Check if we have both credit and debit transactions
        $hasCredit = false;
        $hasDebit = false;
        foreach ($transactions as $transaction) {
            if ($transaction['type'] == 'credit') $hasCredit = true;
            if ($transaction['type'] == 'debit') $hasDebit = true;
        }
        
        // Ensure transactions is an array
        if (!is_array($transactions)) {
            $transactions = [];
            log_message('error', 'Transactions is not an array: ' . gettype($transactions));
        }
        
        // Ensure summary is an object
        if (!is_object($summary)) {
            $summary = (object)[
                'total_transactions' => 0,
                'total_credit' => 0,
                'total_debit' => 0,
                'net_amount' => 0
            ];
            log_message('error', 'Summary is not an object: ' . gettype($summary));
        }
        
        $data = [
            'transactions' => $transactions,
            'total_transactions' => $total_transactions,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total_transactions / $limit),
            'filters' => $filters,
            'summary' => $summary,
            'active_page' => 'customers',
            'active_submenu' => 'transactions',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'All Transaction History'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/all_transactions', $data);
        $this->load->view('templates/footer');
    }

    public function transactions($customer_id) {
        $customer = $this->Customer_model->get_customer($customer_id);
        if (!$customer) {
            show_404();
        }

        $filters = $this->input->get() ?: [];
        $limit = (int)($filters['limit'] ?? 20);
        $page = (int)($filters['page'] ?? 1);
        $offset = ($page - 1) * $limit;
        
        $filters['customer_id'] = $customer_id;
        $filters['limit'] = $limit;
        $filters['offset'] = $offset;
        
        // Load the Transaction model if not already loaded
        if (!isset($this->Transaction_model)) {
            $this->load->model('Transaction_model');
        }
        
        $transactions = $this->Transaction_model->get_transactions($limit, $offset, $filters);
        $total_transactions = $this->Transaction_model->count_transactions($filters);
        $summary = $this->Transaction_model->get_transaction_summary($filters);
        
        // Check if we have both credit and debit transactions
        $hasCredit = false;
        $hasDebit = false;
        foreach ($transactions as $transaction) {
            if ($transaction['type'] == 'credit') $hasCredit = true;
            if ($transaction['type'] == 'debit') $hasDebit = true;
        }
        
        // Ensure transactions is an array
        if (!is_array($transactions)) {
            $transactions = [];
            log_message('error', 'Transactions is not an array: ' . gettype($transactions));
        }
        
        // Ensure summary is an object
        if (!is_object($summary)) {
            $summary = (object)[
                'total_transactions' => 0,
                'total_credit' => 0,
                'total_debit' => 0,
                'balance' => 0
            ];
            log_message('error', 'Summary is not an object: ' . gettype($summary));
        }
        
        $data = [
            'customer' => $customer,
            'transactions' => $transactions,
            'total_transactions' => $total_transactions,
            'current_page' => $page,
            'per_page' => $limit,
            'total_pages' => ceil($total_transactions / $limit),
            'filters' => $filters,
            'summary' => $summary,
            'active_page' => 'customers',
            'active_submenu' => 'transactions',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Transaction History - ' . $customer['customer_name']
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/transactions', $data);
        $this->load->view('templates/footer');
    }

    public function transaction_detail($transaction_id) {
        $transaction = $this->Transaction_model->get_transaction($transaction_id);
        if (!$transaction) {
            show_404();
        }

        $customer = $this->Customer_model->get_customer($transaction['customer_id']);
        
        $data = [
            'transaction' => $transaction,
            'customer' => $customer,
            'active_page' => 'customers',
            'active_submenu' => 'transactions',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Transaction Detail'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/transaction_detail', $data);
        $this->load->view('templates/footer');
    }

    public function edit_transaction($transaction_id) {
        $transaction = $this->Transaction_model->get_transaction($transaction_id);
        if (!$transaction) {
            show_404();
        }

        if ($this->input->post()) {
            $data = [
                'amount' => $this->input->post('amount'),
                'description' => $this->input->post('description'),
                'payment_method' => $this->input->post('payment_method'),
                'vehicle_id' => $this->input->post('vehicle_id') ?: null
            ];
            
            if ($this->Transaction_model->update_transaction($transaction_id, $data)) {
                $this->session->set_flashdata('success', 'Transaction updated successfully.');
                redirect('customers/transactions/' . $transaction['customer_id']);
            } else {
                $this->session->set_flashdata('error', 'Failed to update transaction.');
            }
        }

        $customer = $this->Customer_model->get_customer($transaction['customer_id']);
        $vehicles = $this->Vehicle_model->get_vehicles_by_customer($transaction['customer_id']);
        
        $data = [
            'transaction' => $transaction,
            'customer' => $customer,
            'vehicles' => $vehicles,
            'active_page' => 'customers',
            'active_submenu' => 'transactions',
            'user' => [
                'name' => $this->session->userdata('user_name'),
                'email' => $this->session->userdata('user_email'),
            ],
            'title' => 'Edit Transaction'
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('customers/edit_transaction', $data);
        $this->load->view('templates/footer');
    }

    public function delete_transaction($transaction_id) {
        $transaction = $this->Transaction_model->get_transaction($transaction_id);
        if (!$transaction) {
            show_404();
        }

        if ($this->Transaction_model->delete_transaction($transaction_id)) {
            $this->session->set_flashdata('success', 'Transaction deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete transaction.');
        }
        
        redirect('customers/transactions/' . $transaction['customer_id']);
    }

    public function ajax_delete_transaction() {
        if (!$this->input->is_ajax_request()) {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $transaction_id = $this->input->post('transaction_id');
        if (!$transaction_id) {
            echo json_encode(['success' => false, 'message' => 'Transaction ID is required']);
            exit;
        }

        // Load the Transaction model if not already loaded
        if (!isset($this->Transaction_model)) {
            $this->load->model('Transaction_model');
        }

        // Check if transaction exists
        $transaction = $this->Transaction_model->get_transaction($transaction_id);
        if (!$transaction) {
            echo json_encode(['success' => false, 'message' => 'Transaction not found']);
            exit;
        }

        // Delete the transaction
        $result = $this->Transaction_model->delete_transaction($transaction_id);
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Transaction deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete transaction']);
        }
        exit;
    }

    public function ajax_get_transaction_details() {
        if (!$this->input->is_ajax_request()) {
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        $transaction_id = $this->input->post('transaction_id');
        if (!$transaction_id) {
            echo json_encode(['success' => false, 'message' => 'Transaction ID is required']);
            exit;
        }

        if (!isset($this->Transaction_model)) {
            $this->load->model('Transaction_model');
        }

        $transaction = $this->Transaction_model->get_transaction($transaction_id);
        if (!$transaction || !is_array($transaction)) {
            echo json_encode(['success' => false, 'message' => 'Transaction not found']);
            exit;
        }

        $formatted_data = [
            'id' => $transaction['id'] ?? 'N/A',
            'type' => !empty($transaction['type']) ? ucfirst($transaction['type']) : 'N/A',
            'amount' => isset($transaction['amount']) ? number_format((float)$transaction['amount'], 2) : '0.00',
            'description' => !empty($transaction['description']) ? $transaction['description'] : 'No description',
            'payment_method' => !empty($transaction['payment_method']) ? ucfirst($transaction['payment_method']) : 'N/A',
            'created_at' => !empty($transaction['created_at']) ? date('d/m/Y H:i', strtotime($transaction['created_at'])) : 'N/A'
        ];

        echo json_encode(['success' => true, 'data' => $formatted_data]);
        exit;
    }

    public function export_all_transactions() {
        $filters = $this->input->get() ?: [];
        
        $transactions = $this->Transaction_model->get_all_transactions(1000, 0, $filters);
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="all_transactions_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // CSV headers
        fputcsv($output, ['Date', 'Customer', 'Mobile', 'Type', 'Amount', 'Description', 'Payment Method', 'Vehicle']);
        
        foreach ($transactions as $transaction) {
            fputcsv($output, [
                date('d/m/Y H:i', strtotime($transaction['created_at'])),
                $transaction['customer_name'],
                $transaction['mobile_number'],
                ucfirst($transaction['type']),
                '₹' . number_format($transaction['amount'], 2),
                $transaction['description'],
                $transaction['payment_method'],
                $transaction['vehicle_type'] ?: 'N/A'
            ]);
        }
        
        fclose($output);
        exit;
    }

    public function export_transactions($customer_id) {
        $customer = $this->Customer_model->get_customer($customer_id);
        if (!$customer) {
            show_404();
        }

        $filters = $this->input->get() ?: [];
        $filters['customer_id'] = $customer_id;
        
        $transactions = $this->Transaction_model->get_transactions(1000, 0, $filters); // Get all transactions
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment;filename="transactions_' . $customer['customer_name'] . '_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Date', 'Type', 'Amount', 'Description', 'Payment Method', 'Vehicle']);
        
        foreach ($transactions as $transaction) {
            fputcsv($output, [
                date('d/m/Y H:i', strtotime($transaction['created_at'])),
                ucfirst($transaction['type']),
                '₹' . number_format($transaction['amount'], 2),
                $transaction['description'],
                $transaction['payment_method'],
                $transaction['vehicle_type'] ?: 'N/A'
            ]);
        }
        
        fclose($output);
        exit;
    }

    // AJAX method for transaction list
    public function ajax_transactions($customer_id) {
        $page = (int)($this->input->get('page') ?: 1);
        $limit = (int)($this->input->get('limit') ?: 20);
        $search = $this->input->get('search') ?: '';
        $type = $this->input->get('type') ?: '';
        $date_from = $this->input->get('date_from') ?: '';
        $date_to = $this->input->get('date_to') ?: '';
        
        $offset = ($page - 1) * $limit;
        
        $filters = [
            'customer_id' => $customer_id,
            'limit' => $limit,
            'offset' => $offset,
            'search' => $search,
            'type' => $type,
            'date_from' => $date_from,
            'date_to' => $date_to
        ];
        
        $transactions = $this->Transaction_model->get_transactions($limit, $offset, $filters);
        $total_transactions = $this->Transaction_model->count_transactions($filters);
        $total_pages = ceil($total_transactions / $limit);

        // Generate table rows HTML
        $rows = '';
        if (empty($transactions)) {
            $rows = '<tr><td colspan="7" class="px-6 py-4 text-center text-gray-500">No transactions found.</td></tr>';
        } else {
            foreach ($transactions as $transaction) {
                $typeClass = $transaction['type'] == 'credit' ? 'text-green-600' : 'text-red-600';
                $typeIcon = $transaction['type'] == 'credit' ? 'fa-plus-circle' : 'fa-minus-circle';
                $amountPrefix = $transaction['type'] == 'credit' ? '+' : '-';
                
                $rows .= '<tr class="hover:bg-gray-50 transition-colors duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ' . date('d/m/Y H:i', strtotime($transaction['created_at'])) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ' . $typeClass . '">
                            <i class="fas ' . $typeIcon . ' mr-1"></i>
                            ' . ucfirst($transaction['type']) . '
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold ' . $typeClass . '">
                        ' . $amountPrefix . '₹' . number_format($transaction['amount'], 2) . '
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        ' . htmlspecialchars($transaction['description']) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ' . ucfirst($transaction['payment_method']) . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        ' . ($transaction['vehicle_type'] ? htmlspecialchars($transaction['vehicle_type']) : 'N/A') . '
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <a href="' . base_url('customers/transaction_detail/' . $transaction['id']) . '" 
                               class="text-blue-600 hover:text-blue-900" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="' . base_url('customers/edit_transaction/' . $transaction['id']) . '" 
                               class="text-green-600 hover:text-green-900" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="#" 
                               onclick="deleteTransaction(' . $transaction['id'] . ', \'' . htmlspecialchars($transaction['description']) . '\')" 
                               class="text-red-600 hover:text-red-900" title="Delete">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>';
            }
        }

        // Generate pagination HTML
        $pagination = '';
        if ($total_pages > 1) {
            $pagination .= '<div class="flex justify-between items-center">';
            $pagination .= '<div class="text-sm text-gray-700">';
            $pagination .= 'Showing ' . (($page - 1) * $limit) + 1 . ' to ' . min($page * $limit, $total_transactions) . ' of ' . $total_transactions . ' transactions';
            $pagination .= '</div>';
            $pagination .= '<div class="flex space-x-2">';
            
            if ($page > 1) {
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="' . ($page - 1) . '">Previous</button>';
            }
            
            for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++) {
                $activeClass = $i == $page ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-50';
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium ' . $activeClass . '" data-page="' . $i . '">' . $i . '</button>';
            }
            
            if ($page < $total_pages) {
                $pagination .= '<button class="pagination-btn px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50" data-page="' . ($page + 1) . '">Next</button>';
            }
            
            $pagination .= '</div></div>';
        }

        echo json_encode([
            'table' => $rows,
            'pagination' => $pagination,
            'summary' => [
                'total_transactions' => $total_transactions,
                'total_credit' => $this->Transaction_model->get_transaction_summary($filters)->total_credit ?? 0,
                'total_debit' => $this->Transaction_model->get_transaction_summary($filters)->total_debit ?? 0,
                'net_amount' => $this->Transaction_model->get_transaction_summary($filters)->net_amount ?? 0
            ]
        ]);
        exit;
    }

    public function delete($id) {
        $customer = $this->Customer_model->get_customer($id);
        if (!$customer) {
            $this->session->set_flashdata('error', 'Customer not found.');
            redirect('customers');
        }
        
        // Check if customer has any transactions
        $transactions = $this->Transaction_model->get_transactions_by_customer($id);
        if (!empty($transactions)) {
            $this->session->set_flashdata('error', 'Cannot delete customer with existing transactions.');
            redirect('customers');
        }
        
        // Check if customer has any vehicles
        $vehicles = $this->Vehicle_model->get_vehicles_by_customer($id);
        if (!empty($vehicles)) {
            $this->session->set_flashdata('error', 'Cannot delete customer with existing vehicles.');
            redirect('customers');
        }
        
        if ($this->Customer_model->delete_customer($id)) {
            $this->session->set_flashdata('success', 'Customer deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete customer.');
        }
        
        redirect('customers');
    }

} 