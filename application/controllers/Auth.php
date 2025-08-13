<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function login() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $email = $this->input->post('email');
                $password = $this->input->post('password');

                $user = $this->User_model->get_user_by_email($email);
                
                if ($user && $this->User_model->verify_password($password, $user->password)) {
                    $this->session->set_userdata([
                        'user_id' => $user->id,
                        'user_name' => $user->name,
                        'user_email' => $user->email,
                        'user_role' => $user->role,
                        'last_activity' => time()
                    ]);
                    
                    $this->session->set_flashdata('success', 'Welcome back, ' . htmlspecialchars($user->name) . '!');
                    redirect('dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Invalid email or password');
                }
            }
        }

        $data['title'] = 'Login';
        $this->load->view('auth/login', $data);
    }

    public function register() {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]|max_length[50]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

            if ($this->form_validation->run()) {
                $user_data = [
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'password' => $this->input->post('password'),
                    'role' => 'user',
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $user_id = $this->User_model->create_user($user_data);
                
                if ($user_id) {
                    $this->session->set_flashdata('success', 'Registration successful! Please login.');
                    redirect('login');
                } else {
                    $this->session->set_flashdata('error', 'Registration failed. Please try again.');
                }
            }
        }

        $data['title'] = 'Register';
        $this->load->view('auth/register', $data);
    }

    public function logout() {
        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'You have been logged out successfully.');
        redirect('login');
    }
} 