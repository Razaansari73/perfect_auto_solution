<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicles extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('vehicle_model');
        header('Content-Type: application/json');
        
        // Check if user is logged in for all methods except index
        if (!$this->session->userdata('user_id')) {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
    }

    public function index() {
        if ($this->input->method() !== 'get') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $page = $this->input->get('page') ?: 1;
        $limit = $this->input->get('limit') ?: 10;
        $search = $this->input->get('search') ?: '';
        
        $offset = ($page - 1) * $limit;
        
        $vehicles = $this->vehicle_model->get_vehicles($limit, $offset, $search);
        $total = $this->vehicle_model->count_vehicles($search);
        
        echo json_encode([
            'success' => true,
            'data' => [
                'vehicles' => $vehicles,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ]
        ]);
    }

    public function view($id) {
        if ($this->input->method() !== 'get') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $vehicle = $this->vehicle_model->get_vehicle($id);
        
        if (!$vehicle) {
            $this->output->set_status_header(404);
            echo json_encode(['error' => 'Vehicle not found']);
            return;
        }

        echo json_encode([
            'success' => true,
            'data' => $vehicle
        ]);
    }

    public function add() {
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $vehicle_type = $this->input->post('vehicle_type');
        $vehicle_number = $this->input->post('vehicle_number');
        $customer_name = $this->input->post('customer_name');
        $mobile_number = $this->input->post('mobile_number');
        $amount = $this->input->post('amount');
        $payment_status = $this->input->post('payment_status');
        $entry_date = $this->input->post('entry_date');

        if (!$vehicle_type || !$vehicle_number || !$customer_name || !$mobile_number || !$amount || !$payment_status || !$entry_date) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'All fields are required']);
            return;
        }

        if (!in_array($vehicle_type, ['Car', 'Bike', 'Auto'])) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid vehicle type']);
            return;
        }

        if (!in_array($payment_status, ['Paid', 'Unpaid'])) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid payment status']);
            return;
        }

        if (!is_numeric($amount) || $amount <= 0) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid amount']);
            return;
        }

        $vehicle_data = [
            'vehicle_type' => $vehicle_type,
            'vehicle_number' => $vehicle_number,
            'customer_name' => $customer_name,
            'mobile_number' => $mobile_number,
            'amount' => $amount,
            'payment_status' => $payment_status,
            'entry_date' => $entry_date
        ];

        $vehicle_id = $this->vehicle_model->create_vehicle($vehicle_data);
        
        if ($vehicle_id) {
            echo json_encode([
                'success' => true,
                'message' => 'Vehicle added successfully',
                'data' => ['id' => $vehicle_id]
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode(['error' => 'Failed to add vehicle']);
        }
    }

    public function edit($id) {
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $vehicle = $this->vehicle_model->get_vehicle($id);
        
        if (!$vehicle) {
            $this->output->set_status_header(404);
            echo json_encode(['error' => 'Vehicle not found']);
            return;
        }

        $vehicle_type = $this->input->post('vehicle_type');
        $vehicle_number = $this->input->post('vehicle_number');
        $customer_name = $this->input->post('customer_name');
        $mobile_number = $this->input->post('mobile_number');
        $amount = $this->input->post('amount');
        $payment_status = $this->input->post('payment_status');
        $entry_date = $this->input->post('entry_date');

        if (!$vehicle_type || !$vehicle_number || !$customer_name || !$mobile_number || !$amount || !$payment_status || !$entry_date) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'All fields are required']);
            return;
        }

        if (!in_array($vehicle_type, ['Car', 'Bike', 'Auto'])) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid vehicle type']);
            return;
        }

        if (!in_array($payment_status, ['Paid', 'Unpaid'])) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid payment status']);
            return;
        }

        if (!is_numeric($amount) || $amount <= 0) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Invalid amount']);
            return;
        }

        $vehicle_data = [
            'vehicle_type' => $vehicle_type,
            'vehicle_number' => $vehicle_number,
            'customer_name' => $customer_name,
            'mobile_number' => $mobile_number,
            'amount' => $amount,
            'payment_status' => $payment_status,
            'entry_date' => $entry_date
        ];

        $updated = $this->vehicle_model->update_vehicle($id, $vehicle_data);
        
        if ($updated) {
            echo json_encode([
                'success' => true,
                'message' => 'Vehicle updated successfully'
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode(['error' => 'Failed to update vehicle']);
        }
    }

    public function delete($id) {
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $vehicle = $this->vehicle_model->get_vehicle($id);
        
        if (!$vehicle) {
            $this->output->set_status_header(404);
            echo json_encode(['error' => 'Vehicle not found']);
            return;
        }

        $deleted = $this->vehicle_model->delete_vehicle($id);
        
        if ($deleted) {
            echo json_encode([
                'success' => true,
                'message' => 'Vehicle deleted successfully'
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode(['error' => 'Failed to delete vehicle']);
        }
    }
} 