<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_customers($limit = 10, $offset = 0, $search = '') {
        if (!empty($search)) {
            $search = $this->db->escape_like_str($search);
            $this->db->group_start();
            $this->db->like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        $this->db->order_by('id', 'DESC');
        return $this->db->limit((int)$limit, (int)$offset)->get('customers')->result_array();
    }

    public function count_customers($search = '') {
        if (!empty($search)) {
            $search = $this->db->escape_like_str($search);
            $this->db->group_start();
            $this->db->like('customer_name', $search);
            $this->db->or_like('mobile_number', $search);
            $this->db->or_like('email', $search);
            $this->db->group_end();
        }
        return $this->db->count_all_results('customers');
    }

    public function get_customer($id) {
        return $this->db->where('id', (int)$id)->get('customers')->row_array();
    }

    public function get_customer_by_mobile($mobile_number) {
        return $this->db->where('mobile_number', $this->db->escape_str($mobile_number))->get('customers')->row_array();
    }

    public function create_customer($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('customers', $data);
        return $this->db->insert_id();
    }

    public function update_customer($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', (int)$id)->update('customers', $data);
    }

    public function delete_customer($id) {
        return $this->db->where('id', (int)$id)->delete('customers');
    }

    public function add_materials($customer_id, $materials) {
        // Load Transaction model if not already loaded
        if (!isset($this->Transaction_model)) {
            $this->load->model('Transaction_model');
        }
        
        foreach ($materials as $mat) {
            // Store material details in customer_materials table
            $material_data = [
                'customer_id' => $customer_id,
                'material_name' => $mat['material_name'],
                'rate' => $mat['rate'],
                'quantity' => $mat['quantity'],
                'total_amount' => $mat['total_amount'],
                'date' => $mat['date']
            ];
            
            $this->db->insert('customer_materials', $material_data);
            
            // Also create a transaction record for the material purchase
            $transaction_data = [
                'customer_id' => $customer_id,
                'type' => 'debit', // Material purchase is a debit (charge)
                'amount' => $mat['total_amount'],
                'description' => "Material: {$mat['material_name']} - Rate: ₹{$mat['rate']} x Qty: {$mat['quantity']}",
                'payment_method' => 'material',
                'created_at' => $mat['date'] . ' 00:00:00'
            ];
            
            $this->Transaction_model->create_transaction($transaction_data);
        }
    }

    public function update_materials($customer_id, $materials) {
        // Delete existing material transactions for this customer
        $this->delete_materials($customer_id);
        // Add new material transactions
        $this->add_materials($customer_id, $materials);
    }

    public function get_materials($customer_id) {
        // Get material data from customer_materials table
        return $this->db->where('customer_id', $customer_id)
                        ->order_by('date', 'DESC')
                        ->get('customer_materials')
                        ->result_array();
    }

    public function delete_materials($customer_id) {
        // Delete material records from customer_materials table
        $this->db->where('customer_id', $customer_id)->delete('customer_materials');
        
        // Also delete corresponding material transactions from transactions table
        $this->db->where('customer_id', $customer_id);
        $this->db->where('payment_method', 'material');
        $this->db->delete('transactions');
    }

    public function get_customer_balance($customer_id) {
        // Get total material charges (debit transactions with payment_method = 'material')
        $this->db->select('SUM(amount) as material_balance');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('type', 'debit');
        $this->db->where('payment_method', 'material');
        $material_result = $this->db->get('transactions')->row();
        $material_balance = $material_result ? (float)$material_result->material_balance : 0.0;

        // Sum of all payments (type = credit)
        $this->db->select('SUM(amount) as total_payments');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('type', 'credit');
        $payment_result = $this->db->get('transactions')->row();
        $total_payments = $payment_result ? (float)$payment_result->total_payments : 0.0;

        // Sum of all charges (type = debit, excluding materials)
        $this->db->select('SUM(amount) as total_charges');
        $this->db->where('customer_id', $customer_id);
        $this->db->where('type', 'debit');
        $this->db->where('payment_method !=', 'material');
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

    public function get_daily_customer_summary($date) {
        // Get total customers for the date
        $this->db->select('COUNT(*) as total_customers');
        $this->db->where('DATE(created_at)', $date);
        $total_customers = $this->db->get('customers')->row()->total_customers;

        // Get total transactions for the date
        $this->db->select('COUNT(*) as total_transactions');
        $this->db->where('DATE(created_at)', $date);
        $total_transactions = $this->db->get('transactions')->row()->total_transactions;

        // Get total credit and debit for the date
        $this->db->select('
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit
        ');
        $this->db->where('DATE(created_at)', $date);
        $amounts = $this->db->get('transactions')->row();

        // Get customer balance distribution - simplified query
        $this->db->select('
            COUNT(*) as total_customers_with_balance,
            SUM(CASE WHEN balance > 0 THEN 1 ELSE 0 END) as positive_balance,
            SUM(CASE WHEN balance < 0 THEN 1 ELSE 0 END) as negative_balance,
            SUM(CASE WHEN balance = 0 OR balance IS NULL THEN 1 ELSE 0 END) as zero_balance
        ');
        $this->db->from('customers c');
        $this->db->join('(
            SELECT customer_id, 
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) - 
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as balance 
            FROM transactions 
            GROUP BY customer_id
        ) t', 'c.id = t.customer_id', 'left');
        $balance_stats = $this->db->get()->row();

        return [
            'total_customers' => $total_customers,
            'total_transactions' => $total_transactions,
            'total_credit' => $amounts->total_credit ?: 0,
            'total_debit' => $amounts->total_debit ?: 0,
            'net_amount' => ($amounts->total_credit ?: 0) - ($amounts->total_debit ?: 0),
            'balance_stats' => [
                'positive_balance' => $balance_stats->positive_balance ?: 0,
                'negative_balance' => $balance_stats->negative_balance ?: 0,
                'zero_balance' => $balance_stats->zero_balance ?: 0
            ]
        ];
    }

    public function get_overall_customer_summary() {
        // Get total customers
        $this->db->select('COUNT(*) as total_customers');
        $total_customers = $this->db->get('customers')->row()->total_customers;

        // Get total transactions
        $this->db->select('COUNT(*) as total_transactions');
        $total_transactions = $this->db->get('transactions')->row()->total_transactions;

        // Get total credit and debit
        $this->db->select('
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit
        ');
        $amounts = $this->db->get('transactions')->row();

        // Get customer balance distribution
        $this->db->select('
            COUNT(*) as total_customers_with_balance,
            SUM(CASE WHEN balance > 0 THEN 1 ELSE 0 END) as positive_balance,
            SUM(CASE WHEN balance < 0 THEN 1 ELSE 0 END) as negative_balance,
            SUM(CASE WHEN balance = 0 OR balance IS NULL THEN 1 ELSE 0 END) as zero_balance
        ');
        $this->db->from('customers c');
        $this->db->join('(
            SELECT customer_id, 
                SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) - 
                SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as balance 
            FROM transactions 
            GROUP BY customer_id
        ) t', 'c.id = t.customer_id', 'left');
        $balance_stats = $this->db->get()->row();

        return [
            'total_customers' => $total_customers,
            'total_transactions' => $total_transactions,
            'total_credit' => $amounts->total_credit ?: 0,
            'total_debit' => $amounts->total_debit ?: 0,
            'net_amount' => ($amounts->total_credit ?: 0) - ($amounts->total_debit ?: 0),
            'balance_stats' => [
                'positive_balance' => $balance_stats->positive_balance ?: 0,
                'negative_balance' => $balance_stats->negative_balance ?: 0,
                'zero_balance' => $balance_stats->zero_balance ?: 0
            ]
        ];
    }

    public function get_weekly_customer_stats($end_date) {
        $start_date = date('Y-m-d', strtotime($end_date . ' -6 days'));
        
        $this->db->select('
            DATE(created_at) as date,
            COUNT(DISTINCT customer_id) as total_customers,
            COUNT(*) as total_transactions,
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit
        ');
        $this->db->from('transactions');
        $this->db->where('DATE(created_at) >=', $start_date);
        $this->db->where('DATE(created_at) <=', $end_date);
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('date', 'ASC');
        
        return $this->db->get()->result_array();
    }

    public function get_monthly_customer_stats($year, $month) {
        // Get customer counts by month
        $this->db->select('
            COUNT(*) as total_customers,
            COUNT(CASE WHEN DAY(created_at) <= 15 THEN 1 END) as first_half,
            COUNT(CASE WHEN DAY(created_at) > 15 THEN 1 END) as second_half
        ');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $customer_counts = $this->db->get('customers')->row();

        // Get transaction summary for the month
        $this->db->select('
            COUNT(*) as total_transactions,
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit
        ');
        $this->db->where('YEAR(created_at)', $year);
        $this->db->where('MONTH(created_at)', $month);
        $transaction_summary = $this->db->get('transactions')->row();

        return [
            'customer_counts' => $customer_counts,
            'transaction_summary' => $transaction_summary
        ];
    }
} 