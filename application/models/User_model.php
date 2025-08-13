<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function create_user($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function get_user_by_email($email) {
        return $this->db->where('email', $this->db->escape_str($email))->get('users')->row();
    }

    public function get_user_by_id($id) {
        return $this->db->where('id', (int)$id)->get('users')->row();
    }

    public function update_user($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', (int)$id)->update('users', $data);
    }

    public function verify_password($password, $hash) {
        return password_verify($password, $hash);
    }

    public function get_all_users() {
        return $this->db->select('id, name, email, role, created_at')->get('users')->result();
    }

    public function get_user($id) {
        return $this->db->where('id', (int)$id)->get('users')->row();
    }
} 