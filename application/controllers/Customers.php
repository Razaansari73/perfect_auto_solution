<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->model('Transaction_model');
        $this->load->model('Vehicle_model');
    }

    public function index() {
        $filters = $this->input->get() ?: [];
        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 10;
        $page = isset($filters['page']) ? (int)$filters['page'] : 1;
        $offset = ($page - 1) * $limit;
        
        $search = isset($filters['search']) ? $filters['search'] : '';
        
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
            $existing = $this->Customer_model->get_customer_by_mobile($data['mobile_number']);
            if ($existing) {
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
                $materials = $this->input->post('materials'); // expects array of materials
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
        $limit = isset($filters['limit']) ? (int)$filters['limit'] : 10;
        $page = isset($filters['page']) ? (int)$filters['page'] : 1;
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
                redirect('customers/' );
            } else {
                $this->session->set_flashdata('error', 'Failed to add payment.');
            }
        }
        
        // Get customer's vehicles for dropdown
        $vehicles = $this->Vehicle_model->get_vehicles(100, 0, ''); // Get all vehicles for now
        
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
                redirect('customers/');
            } else {
                $this->session->set_flashdata('error', 'Failed to add charge.');
            }
        }
        
        // Get customer's vehicles for dropdown
        $vehicles = $this->Vehicle_model->get_vehicles(100, 0, ''); // Get all vehicles for now
        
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

    public function delete($id) {
        $customer = $this->Customer_model->get_customer($id);
        if (!$customer) {
            show_404();
        }
        
        if ($this->Customer_model->delete_customer($id)) {
            $this->session->set_flashdata('success', 'Customer deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete customer.');
        }
        
        redirect('customers');
    }

    // AJAX: List customers (table + pagination)
    public function ajax_list() {
        $page = $this->input->get('page') ?: 1;
        $limit = $this->input->get('limit') ?: 10;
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
} 