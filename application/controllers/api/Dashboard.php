<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('vehicle_model');
        header('Content-Type: application/json');
        
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Unauthorized']);
            return;
        }
    }

    public function daily_summary() {
        if ($this->input->method() !== 'get') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $date = $this->input->get('date') ?: date('Y-m-d');
        $summary = $this->vehicle_model->get_daily_summary($date);
        
        echo json_encode([
            'success' => true,
            'data' => $summary
        ]);
    }

    public function weekly_stats() {
        if ($this->input->method() !== 'get') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $end_date = $this->input->get('end_date') ?: date('Y-m-d');
        $weekly_stats = $this->vehicle_model->get_weekly_stats($end_date);
        
        echo json_encode([
            'success' => true,
            'data' => $weekly_stats
        ]);
    }

    public function monthly_stats() {
        if ($this->input->method() !== 'get') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $year = $this->input->get('year') ?: date('Y');
        $month = $this->input->get('month') ?: date('n');
        $monthly_stats = $this->vehicle_model->get_monthly_stats($year, $month);
        
        echo json_encode([
            'success' => true,
            'data' => $monthly_stats
        ]);
    }
} 