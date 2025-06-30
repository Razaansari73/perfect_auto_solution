<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user_model');
        header('Content-Type: application/json');
    }

    public function login() {
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        if (!$email || !$password) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Email and password are required']);
            return;
        }

        $user = $this->user_model->get_user_by_email($email);
        
        if ($user && $this->user_model->verify_password($password, $user->password)) {
            $this->session->set_userdata([
                'user_id' => $user->id,
                'user_name' => $user->name,
                'user_email' => $user->email,
                'user_role' => $user->role
            ]);
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role
                    ]
                ]
            ]);
        } else {
            $this->output->set_status_header(401);
            echo json_encode(['error' => 'Invalid email or password']);
        }
    }

    public function register() {
        if ($this->input->method() !== 'post') {
            $this->output->set_status_header(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        if (!$name || !$email || !$password) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Name, email and password are required']);
            return;
        }

        if (strlen($password) < 6) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Password must be at least 6 characters']);
            return;
        }

        $existing_user = $this->user_model->get_user_by_email($email);
        if ($existing_user) {
            $this->output->set_status_header(400);
            echo json_encode(['error' => 'Email already exists']);
            return;
        }

        $user_data = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'user'
        ];

        $user_id = $this->user_model->create_user($user_data);
        
        if ($user_id) {
            echo json_encode([
                'success' => true,
                'message' => 'Registration successful',
                'data' => ['user_id' => $user_id]
            ]);
        } else {
            $this->output->set_status_header(500);
            echo json_encode(['error' => 'Registration failed']);
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        echo json_encode([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }
} 