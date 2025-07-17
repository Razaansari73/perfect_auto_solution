<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_customers($limit = 10, $offset = 0, $search = '') {
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->limit($limit, $offset)->get('customers')->result_array();
    }

    public function count_customers($search = '') {
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results('customers');
    }

    public function get_customer($id) {
        return $this->db->where('id', $id)->get('customers')->row_array();
    }

    public function get_customer_by_mobile($mobile_number) {
        return $this->db->where('mobile_number', $mobile_number)->get('customers')->row_array();
    }

    public function create_customer($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('customers', $data);
        return $this->db->insert_id();
    }

    public function update_customer($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update('customers', $data);
    }

    public function delete_customer($id) {
        return $this->db->where('id', $id)->delete('customers');
    }

    public function add_materials($customer_id, $materials) {
        foreach ($materials as $mat) {
            $this->db->insert('customer_materials', [
                'customer_id' => $customer_id,
                'material_name' => $mat['material_name'],
                'rate' => $mat['rate'],
                'quantity' => $mat['quantity'],
                'total_amount' => $mat['total_amount'],
                'date' => $mat['date'],
            ]);
        }
    }

    public function update_materials($customer_id, $materials) {
        $this->delete_materials($customer_id);
        $this->add_materials($customer_id, $materials);
    }

    public function get_materials($customer_id) {
        return $this->db->where('customer_id', $customer_id)->get('customer_materials')->result_array();
    }

    public function delete_materials($customer_id) {
        $this->db->where('customer_id', $customer_id)->delete('customer_materials');
    }

    public function get_customer_balance($customer_id) {
        // Sum of all materials
        $this->db->select('SUM(total_amount) as material_balance');
        $this->db->where('customer_id', $customer_id);
        $material_result = $this->db->get('customer_materials')->row();
        $material_balance = $material_result ? (float)$material_result->material_balance : 0.0;

        // Sum of all payments (type = credit)
        $this->db->select('SUM(amount) as total_payments');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('type', 'credit');
        $payment_result = $this->db->get('transactions')->row();
        $total_payments = $payment_result ? (float)$payment_result->total_payments : 0.0;

        // Sum of all charges (type = debit)
        $this->db->select('SUM(amount) as total_charges');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('type', 'debit');
        $charge_result = $this->db->get('transactions')->row();
        $total_charges = $charge_result ? (float)$charge_result->total_charges : 0.0;

        // Balance = materials - payments + charges
        return $material_balance - $total_payments + $total_charges;
    }

    public function get_customer_transactions($customer_id, $limit = 10, $offset = 0) {
        $this->db->select('t.*, v.vehicle_type, v.amount as vehicle_amount');
        $this->db->from('transactions t');
        $this->db->join('vehicles v', 'v.id = t.vehicle_id', 'left');
        $this->db->where('t.customer_id', $customer_id);
        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function count_customer_transactions($customer_id) {
        return $this->db->where('customer_id', $customer_id)->count_all_results('transactions');
    }

    public function get_customer_summary($customer_id) {
        // Get total transactions
        $this->db->select('COUNT(*) as total_transactions');
        $this->db->where('customer_id', $customer_id);
        $total_transactions = $this->db->get('transactions')->row()->total_transactions;

        // Get total credit and debit
        $this->db->select('
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit
        ');
        $this->db->where('customer_id', $customer_id);
        $amounts = $this->db->get('transactions')->row();

        // Get vehicle count
        $this->db->select('COUNT(*) as total_vehicles');
        $this->db->where('customer_id', $customer_id);
        $total_vehicles = $this->db->get('vehicles')->row()->total_vehicles;

        return [
            'total_transactions' => $total_transactions,
            'total_credit' => $amounts->total_credit ?: 0,
            'total_debit' => $amounts->total_debit ?: 0,
            'balance' => ($amounts->total_credit ?: 0) - ($amounts->total_debit ?: 0),
            'total_vehicles' => $total_vehicles
        ];
    }
} 