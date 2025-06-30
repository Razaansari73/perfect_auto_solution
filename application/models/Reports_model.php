<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function get_filtered($filters = []) {
        // Query for filtered results
        $this->db->from('vehicles');
        if (!empty($filters['start_date'])) {
            $this->db->where('entry_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('entry_date <=', $filters['end_date']);
        }
        if (!empty($filters['vehicle_type']) && $filters['vehicle_type'] !== 'All Types') {
            $this->db->where('vehicle_type', $filters['vehicle_type']);
        }
        if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'All Status') {
            $this->db->where('payment_status', $filters['payment_status']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('vehicle_number', $filters['search']);
            $this->db->or_like('customer_name', $filters['search']);
            $this->db->or_like('mobile_number', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['limit'])) {
            $this->db->limit($filters['limit'], !empty($filters['offset']) ? $filters['offset'] : 0);
        }
        $this->db->order_by('entry_date', 'DESC');
        $results = $this->db->get()->result_array();

        // Query for summary
        $this->db->from('vehicles');
        if (!empty($filters['start_date'])) {
            $this->db->where('entry_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('entry_date <=', $filters['end_date']);
        }
        if (!empty($filters['vehicle_type']) && $filters['vehicle_type'] !== 'All Types') {
            $this->db->where('vehicle_type', $filters['vehicle_type']);
        }
        if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'All Status') {
            $this->db->where('payment_status', $filters['payment_status']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('vehicle_number', $filters['search']);
            $this->db->or_like('customer_name', $filters['search']);
            $this->db->or_like('mobile_number', $filters['search']);
            $this->db->group_end();
        }
        $summary = [
            'total_records' => $this->db->count_all_results(),
            'total_amount' => 0,
            'paid_amount' => 0,
            'unpaid_amount' => 0
        ];
        // For amounts, need to sum
        $this->db->select('SUM(amount) as total_amount, SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount, SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount', false);
        $this->db->from('vehicles');
        if (!empty($filters['start_date'])) {
            $this->db->where('entry_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $this->db->where('entry_date <=', $filters['end_date']);
        }
        if (!empty($filters['vehicle_type']) && $filters['vehicle_type'] !== 'All Types') {
            $this->db->where('vehicle_type', $filters['vehicle_type']);
        }
        if (!empty($filters['payment_status']) && $filters['payment_status'] !== 'All Status') {
            $this->db->where('payment_status', $filters['payment_status']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('vehicle_number', $filters['search']);
            $this->db->or_like('customer_name', $filters['search']);
            $this->db->or_like('mobile_number', $filters['search']);
            $this->db->group_end();
        }
        $row = $this->db->get()->row_array();
        if ($row) {
            $summary['total_amount'] = $row['total_amount'] ?? 0;
            $summary['paid_amount'] = $row['paid_amount'] ?? 0;
            $summary['unpaid_amount'] = $row['unpaid_amount'] ?? 0;
        }
        return ['results' => $results, 'summary' => $summary];
    }
} 