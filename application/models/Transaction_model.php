<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function create_transaction($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('transactions', $data);
        return $this->db->insert_id();
    }

    public function get_transactions($limit = 10, $offset = 0, $filters = []) {
        $this->db->select('t.*, c.customer_name, c.mobile_number, v.vehicle_type');
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');
        $this->db->join('vehicles v', 'v.id = t.vehicle_id', 'left');

        // Apply filters
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', (int)$filters['customer_id']);
        }
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $this->db->escape_str($filters['type']));
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $this->db->escape_str($filters['date_from']));
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $this->db->escape_str($filters['date_to']));
        }
        if (!empty($filters['search'])) {
            $search = $this->db->escape_like_str($filters['search']);
            $this->db->group_start();
            $this->db->like('c.customer_name', $search);
            $this->db->or_like('c.mobile_number', $search);
            $this->db->or_like('t.description', $search);
            $this->db->group_end();
        }

        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit((int)$limit, (int)$offset);
        return $this->db->get()->result_array();
    }

    public function count_transactions($filters = []) {
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');

        // Apply filters
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', (int)$filters['customer_id']);
        }
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $this->db->escape_str($filters['type']));
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $this->db->escape_str($filters['date_from']));
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $this->db->escape_str($filters['date_to']));
        }
        if (!empty($filters['search'])) {
            $search = $this->db->escape_like_str($filters['search']);
            $this->db->group_start();
            $this->db->like('c.customer_name', $search);
            $this->db->or_like('c.mobile_number', $search);
            $this->db->or_like('t.description', $search);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    public function get_transaction($id) {
        $this->db->select('t.*, c.customer_name, c.mobile_number, v.vehicle_type');
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');
        $this->db->join('vehicles v', 'v.id = t.vehicle_id', 'left');
        $this->db->where('t.id', (int)$id);
        return $this->db->get()->row_array();
    }

    public function update_transaction($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', (int)$id)->update('transactions', $data);
    }

    public function delete_transaction($id) {
        return $this->db->where('id', (int)$id)->delete('transactions');
    }

    public function add_payment($customer_id, $amount, $description = '', $vehicle_id = null) {
        $data = [
            'customer_id' => $customer_id,
            'vehicle_id' => $vehicle_id,
            'type' => 'credit',
            'amount' => $amount,
            'description' => $description ?: 'Payment received',
            'payment_method' => 'cash'
        ];
        return $this->create_transaction($data);
    }

    public function add_charge($customer_id, $amount, $description = '', $vehicle_id = null) {
        $data = [
            'customer_id' => $customer_id,
            'vehicle_id' => $vehicle_id,
            'type' => 'debit',
            'amount' => $amount,
            'description' => $description ?: 'Service charge',
            'payment_method' => 'service'
        ];
        return $this->create_transaction($data);
    }

    public function get_customer_balance($customer_id) {
        $this->db->select('SUM(CASE WHEN type = "credit" THEN amount ELSE -amount END) as balance');
        $this->db->where('customer_id', $customer_id);
        $result = $this->db->get('transactions')->row();
        return $result ? $result->balance : 0;
    }

    public function get_transaction_summary($filters = []) {
        $this->db->select('
            COUNT(*) as total_transactions,
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
            SUM(CASE WHEN type = "credit" THEN amount ELSE -amount END) as net_amount
        ');
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');

        // Apply filters
        if (!empty($filters['customer_id'])) {
            $this->db->where('t.customer_id', $filters['customer_id']);
        }
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $filters['date_to']);
        }

        return $this->db->get()->row();
    }

    // Methods for all transactions (not filtered by customer)
    public function get_all_transactions($limit = 10, $offset = 0, $filters = []) {
        $this->db->select('t.*, c.customer_name, c.mobile_number, v.vehicle_type');
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');
        $this->db->join('vehicles v', 'v.id = t.vehicle_id', 'left');

        // Apply filters (excluding customer_id filter for all transactions)
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('c.customer_name', $filters['search']);
            $this->db->or_like('c.mobile_number', $filters['search']);
            $this->db->or_like('t.description', $filters['search']);
            $this->db->group_end();
        }

        $this->db->order_by('t.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function count_all_transactions($filters = []) {
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');

        // Apply filters (excluding customer_id filter for all transactions)
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $filters['date_to']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('c.customer_name', $filters['search']);
            $this->db->or_like('c.mobile_number', $filters['search']);
            $this->db->or_like('t.description', $filters['search']);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    public function get_all_transaction_summary($filters = []) {
        $this->db->select('
            COUNT(*) as total_transactions,
            SUM(CASE WHEN type = "credit" THEN amount ELSE 0 END) as total_credit,
            SUM(CASE WHEN type = "debit" THEN amount ELSE 0 END) as total_debit,
            SUM(CASE WHEN type = "credit" THEN amount ELSE -amount END) as net_amount
        ');
        $this->db->from('transactions t');
        $this->db->join('customers c', 'c.id = t.customer_id', 'left');

        // Apply filters (excluding customer_id filter for all transactions)
        if (!empty($filters['type'])) {
            $this->db->where('t.type', $filters['type']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(t.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(t.created_at) <=', $filters['date_to']);
        }

        return $this->db->get()->row();
    }

    public function get_transactions_by_customer($customer_id) {
        return $this->db->where('customer_id', $customer_id)->get('transactions')->result_array();
    }
} 