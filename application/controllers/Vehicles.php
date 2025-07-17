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
        $data['title'] = 'Vehicle Management';
        $data['active_page'] = 'vehicles';
        $data['user'] = [
            'name' => $this->session->userdata('user_name'),
            'email' => $this->session->userdata('user_email'),
        ];
        $data['vehicles'] = $this->vehicle_model->get_all_vehicles();
        $this->load->view('vehicles/index', $data);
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
        foreach ($vehicles as $v) {
            $typeBadge = '<span class="px-2 py-1 rounded text-xs font-bold '.(
                $v['vehicle_type']=='Car'?'bg-blue-100 text-blue-700':
                ($v['vehicle_type']=='Bike'?'bg-green-100 text-green-700':'bg-yellow-100 text-yellow-700')
            ).'">'.htmlspecialchars($v['vehicle_type']).'</span>';
            $statusBadge = '<span class="px-2 py-1 rounded text-xs font-bold '.(
                $v['payment_status']=='Paid'?'bg-green-200 text-green-800':'bg-red-200 text-red-800'
            ).'">'.htmlspecialchars($v['payment_status']).'</span>';
            $rows .= '<tr>
                <td class="px-4 py-2">'.htmlspecialchars($v['id']).'</td>
                <td class="px-4 py-2">'.$typeBadge.'</td>
                <td class="px-4 py-2">'.htmlspecialchars($v['vehicle_number']).'</td>
                <td class="px-4 py-2">'.htmlspecialchars($v['customer_name']).'</td>
                <td class="px-4 py-2">'.htmlspecialchars($v['mobile_number']).'</td>
                <td class="px-4 py-2 font-bold">&#8377; '.number_format($v['amount'],2).'</td>
                <td class="px-4 py-2">'.$statusBadge.'</td>
                <td class="px-4 py-2">'.date('d/m/Y', strtotime($v['entry_date'])).'</td>
                <td class="px-4 py-2">
                    <a href="javascript:void(0);" class="text-blue-600 hover:text-blue-900 btn-edit" data-id="'.htmlspecialchars($v['id']).'" title="Edit"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0);" class="text-red-600 hover:text-red-900 btn-delete" data-id="'.htmlspecialchars($v['id']).'" title="Delete"><i class="fa fa-trash"></i></a>
                </td>
            </tr>';
        }
        if (!$rows) {
            $rows = '<tr><td colspan="9" class="text-center text-gray-500 py-4">No vehicles found.</td></tr>';
        }

        // Pagination HTML
        $pagination = '';
        if ($total_pages > 1) {
            for ($i = 1; $i <= $total_pages; $i++) {
                $pagination .= '<button class="px-3 py-1 mx-1 rounded '.($i==$page?'bg-blue-600 text-white':'bg-gray-200').'" data-page="'.$i.'">'.$i.'</button>';
            }
        }

        echo json_encode([
            'table' => $rows,
            'pagination' => $pagination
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