<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vehicle_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_vehicles($limit = 10, $offset = 0, $search = '') {
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('vehicle_type', $search);
            $this->db->or_like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->limit($limit, $offset)->get('vehicles')->result_array();
    }

    public function count_vehicles($search = '') {
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('vehicle_type', $search);
            $this->db->or_like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results('vehicles');
    }

    public function get_vehicle($id) {
        return $this->db->where('id', $id)->get('vehicles')->row_array();
    }

    public function create_vehicle($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('vehicles', $data);
        return $this->db->insert_id();
    }

    public function update_vehicle($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update('vehicles', $data);
    }

    public function delete_vehicle($id) {
        return $this->db->where('id', $id)->delete('vehicles');
    }

    public function get_daily_summary($date) {
        $this->db->select('
            vehicle_type,
            COUNT(*) as count,
            SUM(amount) as total_amount,
            SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount,
            SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount,
            COUNT(CASE WHEN payment_status = "Paid" THEN 1 END) as paid_count,
            COUNT(CASE WHEN payment_status = "Unpaid" THEN 1 END) as unpaid_count
        ');
        $this->db->where('DATE(entry_date)', $date);
        $this->db->group_by('vehicle_type');
        
        $vehicle_stats = $this->db->get('vehicles')->result();
        
        // Get overall stats
        $this->db->select('
            COUNT(*) as total_vehicles,
            SUM(amount) as total_amount,
            SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount,
            SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount
        ');
        $this->db->where('DATE(entry_date)', $date);
        $overall_stats = $this->db->get('vehicles')->row();
        
        // Format vehicle counts
        $vehicle_counts = array('Car' => 0, 'Bike' => 0, 'Auto' => 0);
        foreach ($vehicle_stats as $stat) {
            $vehicle_counts[$stat->vehicle_type] = $stat->count;
        }
        
        // Format payment stats
        $payment_stats = array(
            'Paid' => array('count' => 0, 'amount' => 0),
            'Unpaid' => array('count' => 0, 'amount' => 0)
        );
        
        foreach ($vehicle_stats as $stat) {
            $payment_stats['Paid']['count'] += $stat->paid_count;
            $payment_stats['Paid']['amount'] += $stat->paid_amount;
            $payment_stats['Unpaid']['count'] += $stat->unpaid_count;
            $payment_stats['Unpaid']['amount'] += $stat->unpaid_amount;
        }
        
        return array(
            'date' => $date,
            'vehicleCounts' => $vehicle_counts,
            'totalVehicles' => $overall_stats->total_vehicles,
            'totalAmount' => $overall_stats->total_amount,
            'paidAmount' => $overall_stats->paid_amount,
            'unpaidAmount' => $overall_stats->unpaid_amount,
            'profit' => $overall_stats->paid_amount,
            'paymentStats' => $payment_stats
        );
    }

    public function get_weekly_stats($end_date) {
        $start_date = date('Y-m-d', strtotime($end_date . ' -6 days'));
        
        $this->db->select('
            DATE(entry_date) as date,
            COUNT(*) as total_vehicles,
            SUM(amount) as total_amount,
            SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount,
            SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount
        ');
        $this->db->where('entry_date >=', $start_date);
        $this->db->where('entry_date <=', $end_date);
        $this->db->group_by('DATE(entry_date)');
        $this->db->order_by('date', 'ASC');
        
        return $this->db->get('vehicles')->result();
    }

    public function get_monthly_stats($year, $month) {
        // Get daily stats (not used for vehicle_counts)
        $this->db->select('DATE(entry_date) as date,
            COUNT(*) as total_vehicles,
            SUM(amount) as total_amount,
            SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount,
            SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount
        ');
        $this->db->where('YEAR(entry_date)', $year);
        $this->db->where('MONTH(entry_date)', $month);
        $this->db->group_by('DATE(entry_date)');
        $this->db->order_by('date', 'ASC');
        $daily_stats = $this->db->get('vehicles')->result();

        // Calculate monthly totals
        $this->db->select('COUNT(*) as total_vehicles,
            SUM(amount) as total_amount,
            SUM(CASE WHEN payment_status = "Paid" THEN amount ELSE 0 END) as paid_amount,
            SUM(CASE WHEN payment_status = "Unpaid" THEN amount ELSE 0 END) as unpaid_amount
        ');
        $this->db->where('YEAR(entry_date)', $year);
        $this->db->where('MONTH(entry_date)', $month);
        $monthly_totals = $this->db->get('vehicles')->row();

        // Vehicle counts by type
        $this->db->select('vehicle_type, COUNT(*) as count');
        $this->db->where('YEAR(entry_date)', $year);
        $this->db->where('MONTH(entry_date)', $month);
        $this->db->group_by('vehicle_type');
        $vehicle_counts = $this->db->get('vehicles')->result_array();

        return array(
            'daily_stats' => $daily_stats,
            'monthly_totals' => $monthly_totals,
            'vehicle_counts' => $vehicle_counts
        );
    }

    public function get_all_vehicles() {
        return $this->db->order_by('id', 'DESC')->get('vehicles')->result_array();
    }
} 