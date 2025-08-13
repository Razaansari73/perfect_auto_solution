<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index() {
        $user = $this->User_model->get_user($this->session->userdata('user_id'));
        $data['user'] = $user;
        $data['active_page'] = 'profile';
        $data['title'] = 'Profile';
        $this->load->view('templates/header', $data);
        $this->load->view('profile', $data);
        $this->load->view('templates/footer');
    }

    public function update() {
        $user_id = $this->session->userdata('user_id');
        $username = $this->input->post('username');
        $profile_image = null;
        
        if (!empty($_FILES['profile_image']['name'])) {
            $config['upload_path'] = './uploads/profile/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size'] = 2048;
            $config['file_name'] = 'profile_' . $user_id . '_' . time();
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('profile_image')) {
                $upload_data = $this->upload->data();
                $profile_image = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('profile');
            }
        }
        
        $update_data = ['username' => $username];
        if ($profile_image) {
            $update_data['profile_image'] = $profile_image;
        }
        
        $this->User_model->update_user($user_id, $update_data);
        $this->session->set_userdata('user_name', $username);
        $this->session->set_flashdata('success', 'Profile updated successfully.');
        redirect('profile');
    }

    public function change_password() {
        $user_id = $this->session->userdata('user_id');
        $current_password = $this->input->post('current_password');
        $new_password = $this->input->post('new_password');
        $confirm_password = $this->input->post('confirm_password');
        
        $user = $this->User_model->get_user($user_id);
        if (!$user || !password_verify($current_password, $user['password'])) {
            $this->session->set_flashdata('error', 'Current password is incorrect.');
            redirect('profile');
        }
        
        if (strlen($new_password) < 6) {
            $this->session->set_flashdata('error', 'New password must be at least 6 characters.');
            redirect('profile');
        }
        
        if ($new_password !== $confirm_password) {
            $this->session->set_flashdata('error', 'New password and confirm password do not match.');
            redirect('profile');
        }
        
        $this->User_model->update_user($user_id, ['password' => password_hash($new_password, PASSWORD_DEFAULT)]);
        $this->session->set_flashdata('success', 'Password changed successfully.');
        redirect('profile');
    }
} 