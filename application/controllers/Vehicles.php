<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicles extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('vehicle_model');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        // Pagination parameters
        $per_page = 10;
        $current_page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        $offset = ($current_page - 1) * $per_page;
        
        // Search filter
        $search = $this->input->get('search') ?: '';
        $filters = ['search' => $search];
        
        // Get vehicles with pagination
        $data['vehicles'] = $this->vehicle_model->get_vehicles($per_page, $offset, $search);
        $data['total_vehicles'] = $this->vehicle_model->count_vehicles($search);
        $data['total_pages'] = ceil($data['total_vehicles'] / $per_page);
        $data['current_page'] = $current_page;
        $data['per_page'] = $per_page;
        $data['filters'] = $filters;
        
        $data['title'] = 'Vehicle Management';
        $data['active_page'] = 'vehicles';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        
        $this->load->view('templates/header', $data);
        $this->load->view('vehicles/index', $data);
        $this->load->view('templates/footer');
    }

    // AJAX: Add vehicle
    public function ajax_add() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('vehicle_type', 'Vehicle Type', 'required|in_list[Car,Bike,Auto]');
        $this->form_validation->set_rules('vehicle_number', 'Vehicle Number', 'required');
        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');
        $this->form_validation->set_rules('payment_status', 'Payment Status', 'required|in_list[Paid,Unpaid]');
        $this->form_validation->set_rules('entry_date', 'Entry Date', 'required');

        if ($this->form_validation->run()) {
            // Check vehicle number uniqueness
            $vehicle_number = $this->input->post('vehicle_number');
            if (!$this->vehicle_model->is_vehicle_number_unique($vehicle_number)) {
                echo json_encode(['success' => false, 'message' => 'Vehicle number already exists. Please use a different number.']);
                exit;
            }
            
            $data = [
                'vehicle_type' => $this->input->post('vehicle_type'),
                'vehicle_number' => $this->input->post('vehicle_number'),
                'customer_name' => $this->input->post('customer_name'),
                'mobile_number' => $this->input->post('mobile_number'),
                'amount' => $this->input->post('amount'),
                'payment_status' => $this->input->post('payment_status'),
                'entry_date' => $this->input->post('entry_date'),
            ];
            $id = $this->vehicle_model->create_vehicle($data);
            if ($id) {
                echo json_encode(['success' => true, 'message' => 'Vehicle added successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add vehicle.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => validation_errors()]);
        }
        exit;
    }

    // AJAX: List vehicles (table + pagination)
    public function ajax_list() {
        $page = $this->input->get('page') ?: 1;
        $limit = $this->input->get('limit') ?: 10;
        $search = $this->input->get('search') ?: '';
        $offset = ($page - 1) * $limit;

        $vehicles = $this->vehicle_model->get_vehicles($limit, $offset, $search);
        $total = $this->vehicle_model->count_vehicles($search);
        $total_pages = ceil($total / $limit);

        // Table rows HTML
        $rows = '';
        if (empty($vehicles)) {
            $rows = '<tr><td colspan="9" class="px-6 py-4 text-center text-gray-500">No vehicles found.</td></tr>';
        } else {
            foreach ($vehicles as $v) {
                $statusClass = $v['payment_status'] == 'Paid' ? 'status-paid' : 'status-unpaid';
                $rows .= '<tr>
                    <td>'.htmlspecialchars($v['id']).'</td>
                    <td>'.htmlspecialchars($v['vehicle_type']).'</td>
                    <td><strong>'.htmlspecialchars($v['vehicle_number']).'</strong></td>
                    <td>'.htmlspecialchars($v['customer_name']).'</td>
                    <td>'.htmlspecialchars($v['mobile_number']).'</td>
                    <td><strong>₹'.number_format($v['amount'], 2).'</strong></td>
                    <td>
                        <span class="status-badge '.$statusClass.'">
                            '.htmlspecialchars($v['payment_status']).'
                        </span>
                    </td>
                    <td>'.date('d/m/Y', strtotime($v['entry_date'])).'</td>
                    <td>
                        <button class="action-btn edit btn-edit" data-id="'.htmlspecialchars($v['id']).'" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete btn-delete" data-id="'.htmlspecialchars($v['id']).'" title="Delete">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>';
            }
        }

        // Pagination HTML
        $pagination = '';
        if ($total_pages > 1) {
            $pagination .= '<div class="flex justify-between items-center">';
            $pagination .= '<div class="text-sm text-gray-700">';
            $pagination .= 'Showing ' . (($page - 1) * $limit) + 1 . ' to ' . min($page * $limit, $total) . ' of ' . $total . ' results';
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
            'pagination' => $pagination,
            'total' => $total
        ]);
        exit;
    }

    // AJAX: Delete vehicle
    public function ajax_delete() {
        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Invalid vehicle ID.']);
            exit;
        }
        $deleted = $this->vehicle_model->delete_vehicle($id);
        if ($deleted) {
            echo json_encode(['success' => true, 'message' => 'Vehicle deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete vehicle.']);
        }
        exit;
    }

    // AJAX: Get vehicle data for edit modal
    public function ajax_get_vehicle() {
        $id = $this->input->get('id');
        $vehicle = $this->vehicle_model->get_vehicle($id);
        if ($vehicle) {
            echo json_encode(['success' => true, 'vehicle' => $vehicle]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Vehicle not found.']);
        }
        exit;
    }

    // AJAX: Check vehicle number uniqueness
    public function ajax_check_vehicle_number() {
        $vehicle_number = $this->input->get('vehicle_number');
        $exclude_id = $this->input->get('exclude_id');
        
        if (!$vehicle_number) {
            echo json_encode(['success' => false, 'message' => 'Vehicle number is required.']);
            exit;
        }
        
        $is_unique = $this->vehicle_model->is_vehicle_number_unique($vehicle_number, $exclude_id);
        echo json_encode(['success' => true, 'is_unique' => $is_unique]);
        exit;
    }

    // AJAX: Update vehicle
    public function ajax_update() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('id', 'ID', 'required|integer');
        $this->form_validation->set_rules('vehicle_type', 'Vehicle Type', 'required|in_list[Car,Bike,Auto]');
        $this->form_validation->set_rules('vehicle_number', 'Vehicle Number', 'required');
        $this->form_validation->set_rules('customer_name', 'Customer Name', 'required');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');
        $this->form_validation->set_rules('payment_status', 'Payment Status', 'required|in_list[Paid,Unpaid]');
        $this->form_validation->set_rules('entry_date', 'Entry Date', 'required');

        if ($this->form_validation->run()) {
            $id = $this->input->post('id');
            $vehicle_number = $this->input->post('vehicle_number');
            
            // Check vehicle number uniqueness (excluding current vehicle)
            if (!$this->vehicle_model->is_vehicle_number_unique($vehicle_number, $id)) {
                echo json_encode(['success' => false, 'message' => 'Vehicle number already exists. Please use a different number.']);
                exit;
            }
            
            $data = [
                'vehicle_type' => $this->input->post('vehicle_type'),
                'vehicle_number' => $this->input->post('vehicle_number'),
                'customer_name' => $this->input->post('customer_name'),
                'mobile_number' => $this->input->post('mobile_number'),
                'amount' => $this->input->post('amount'),
                'payment_status' => $this->input->post('payment_status'),
                'entry_date' => $this->input->post('entry_date'),
            ];
            $updated = $this->vehicle_model->update_vehicle($id, $data);
            if ($updated) {
                echo json_encode(['success' => true, 'message' => 'Vehicle updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update vehicle.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => validation_errors()]);
        }
        exit;
    }
} 