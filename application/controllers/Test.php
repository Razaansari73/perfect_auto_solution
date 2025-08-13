<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->model('User_model');
        
        // Set session data for testing
        $this->session->set_userdata([
            'user_id' => 1,
            'user_name' => 'Test User',
            'user_email' => 'test@example.com',
            'user_role' => 'admin'
        ]);
    }

    public function customers() {
        echo "<h2>Testing Customers Module</h2>";
        
        try {
            // Test database connection
            $customers = $this->Customer_model->get_customers(5, 0, '');
            $total_customers = $this->Customer_model->count_customers('');
            
            echo "<p style='color: green;'>✅ Database connection successful!</p>";
            echo "<p style='color: blue;'>📊 Total customers: $total_customers</p>";
            
            if (!empty($customers)) {
                echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
                echo "<tr><th>ID</th><th>Name</th><th>Mobile</th><th>Email</th><th>Status</th></tr>";
                
                foreach ($customers as $customer) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($customer['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($customer['customer_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($customer['mobile_number']) . "</td>";
                    echo "<td>" . htmlspecialchars($customer['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($customer['status']) . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p style='color: orange;'>⚠️ No customers found</p>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
        }
        
        echo "<h3>Next Steps</h3>";
        echo "<p>If this test works, the issue is with authentication. Try:</p>";
        echo "<ul>";
        echo "<li><a href='http://localhost/perfect_auto_solution/login'>Login Page</a></li>";
        echo "<li><a href='http://localhost/perfect_auto_solution/customers'>Customers Page</a></li>";
        echo "</ul>";
    }
    
    public function auth() {
        echo "<h2>Testing Authentication</h2>";
        
        // Test if admin user exists
        $admin_user = $this->User_model->get_user_by_email('admin@perfectauto.com');
        
        if ($admin_user) {
            echo "<p style='color: green;'>✅ Admin user exists</p>";
            echo "<p style='color: blue;'>📧 Email: " . $admin_user->email . "</p>";
            echo "<p style='color: blue;'>👤 Name: " . $admin_user->name . "</p>";
            echo "<p style='color: blue;'>🔑 Role: " . $admin_user->role . "</p>";
            
            // Test password verification
            $test_password = 'password';
            if ($this->User_model->verify_password($test_password, $admin_user->password)) {
                echo "<p style='color: green;'>✅ Password verification works</p>";
            } else {
                echo "<p style='color: red;'>❌ Password verification failed</p>";
            }
        } else {
            echo "<p style='color: red;'>❌ Admin user does not exist</p>";
            
            // Create admin user
            $admin_data = [
                'name' => 'Admin User',
                'email' => 'admin@perfectauto.com',
                'password' => 'password',
                'role' => 'admin',
                'status' => 'active'
            ];
            
            $user_id = $this->User_model->create_user($admin_data);
            if ($user_id) {
                echo "<p style='color: green;'>✅ Admin user created successfully</p>";
                echo "<p style='color: blue;'>📧 Email: admin@perfectauto.com</p>";
                echo "<p style='color: blue;'>🔑 Password: password</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to create admin user</p>";
            }
        }
        
        echo "<h3>Login Test</h3>";
        echo "<p>Try logging in with:</p>";
        echo "<ul>";
        echo "<li>Email: admin@perfectauto.com</li>";
        echo "<li>Password: password</li>";
        echo "</ul>";
        echo "<p><a href='http://localhost/perfect_auto_solution/login'>Go to Login Page</a></p>";
    }
}
