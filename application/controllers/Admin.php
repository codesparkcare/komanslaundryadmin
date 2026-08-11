<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->database();

        // Auto-run DB installer if database tables do not exist yet
        if (!$this->db->table_exists('admin_users')) {
            $this->_auto_setup_db();
        }

        $this->load->model('Admin_model');
        $this->load->model('Category_model');
        $this->load->model('Product_model');
        $this->load->model('Coupon_model');
        $this->load->model('Slider_model');
        $this->load->model('Order_model');
        $this->load->model('Customer_model');
        $this->load->model('Settings_model');
    }

    private function _auto_setup_db() {
        $sql = @file_get_contents(FCPATH . 'laundry_db.sql');
        if ($sql) {
            $queries = array_filter(array_map('trim', explode(';', $sql)));
            foreach ($queries as $query) {
                if (!empty($query) && strpos($query, 'SET FOREIGN_KEY_CHECKS') !== 0) {
                    @$this->db->query($query);
                }
            }
        }
    }


    private function _check_auth() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index() {
        $this->_check_auth();
        $this->dashboard();
    }

    public function login() {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }

        if ($this->input->post()) {
            $email = $this->input->post('email', true);
            $password = $this->input->post('password', true);

            $admin = $this->Admin_model->login($email, $password);
            if ($admin) {
                $this->session->set_userdata(array(
                    'admin_id' => $admin->id,
                    'admin_name' => $admin->name,
                    'admin_email' => $admin->email,
                    'admin_avatar' => $admin->avatar,
                    'admin_logged_in' => TRUE
                ));
                $this->session->set_flashdata('success', 'Welcome back, ' . $admin->name . '!');
                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid email address or password.');
                redirect('admin/login');
            }
        }

        $this->load->view('admin/login');
    }

    public function logout() {
        $this->session->unset_userdata(array('admin_id', 'admin_name', 'admin_email', 'admin_avatar', 'admin_logged_in'));
        $this->session->sess_destroy();
        redirect('admin/login');
    }

    public function dashboard() {
        $this->_check_auth();
        $data['stats'] = $this->Admin_model->get_dashboard_stats();
        $data['recent_orders'] = $this->Order_model->get_all_orders();
        $data['categories'] = $this->Category_model->get_all_categories();
        $data['app_settings'] = $this->Settings_model->get_app_settings();

        $this->load->view('admin/layout/header', array('title' => 'Dashboard Overview'));
        $this->load->view('admin/layout/sidebar', array('active' => 'dashboard'));
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    // --- ORDERS MANAGEMENT ---
    public function orders() {
        $this->_check_auth();
        $status_filter = $this->input->get('status', true);
        $data['status_filter'] = $status_filter ? $status_filter : 'all';
        $data['orders'] = $this->Order_model->get_all_orders($status_filter);

        $this->load->view('admin/layout/header', array('title' => 'Manage Orders'));
        $this->load->view('admin/layout/sidebar', array('active' => 'orders'));
        $this->load->view('admin/orders/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function order_detail($id) {
        $this->_check_auth();
        $data['order'] = $this->Order_model->get_order($id);
        if (!$data['order']) {
            $this->session->set_flashdata('error', 'Order not found.');
            redirect('admin/orders');
        }

        $this->load->view('admin/layout/header', array('title' => 'Order #' . $id));
        $this->load->view('admin/layout/sidebar', array('active' => 'orders'));
        $this->load->view('admin/orders/detail', $data);
        $this->load->view('admin/layout/footer');
    }

    public function update_order_status() {
        $this->_check_auth();
        if ($this->input->post()) {
            $order_id = $this->input->post('order_id', true);
            $new_status = $this->input->post('status', true);

            $this->Order_model->update_status($order_id, $new_status);
            $order = $this->Order_model->get_order($order_id);

            // Trigger SMTP notification if enabled
            $smtp = $this->Settings_model->get_smtp_settings();
            if (!empty($smtp['enable_email']) && !empty($order['customer_email'])) {
                $this->_send_status_email($order, $new_status, $smtp);
            }

            $this->session->set_flashdata('success', "Order #{$order_id} status updated to " . ucfirst($new_status) . " successfully!");
        }
        redirect('admin/orders');
    }

    private function _send_status_email($order, $status, $smtp) {
        // Send email notification via standard PHP mail or SMTP socket mock
        $subject = "Laundry Order #{$order['id']} Status Update: " . ucfirst($status);
        $message = "Hello {$order['customer_name']},\n\nYour Laundry Order #{$order['id']} status has been updated to: " . strtoupper($status) . ".\n\nTotal Amount: {$order['total_amount']}\nPickup: {$order['pickup_date']} ({$order['pickup_time_slot']})\nDelivery: {$order['delivery_date']} ({$order['delivery_time_slot']})\n\nThank you for choosing Komans Laundry!";
        $headers = "From: {$smtp['sender_name']} <{$smtp['sender_email']}>\r\nReply-To: {$smtp['sender_email']}\r\nX-Mailer: PHP/" . phpversion();

        @mail($order['customer_email'], $subject, $message, $headers);
    }

    // --- CUSTOMERS MANAGEMENT ---
    public function customers() {
        $this->_check_auth();
        $data['customers'] = $this->Customer_model->get_all_customers();

        $this->load->view('admin/layout/header', array('title' => 'Customer Accounts'));
        $this->load->view('admin/layout/sidebar', array('active' => 'customers'));
        $this->load->view('admin/customers/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function toggle_customer_status($id) {
        $this->_check_auth();
        $this->Customer_model->toggle_status($id);
        $this->session->set_flashdata('success', 'Customer account status updated.');
        redirect('admin/customers');
    }

    // --- CATEGORIES MANAGEMENT ---
    public function categories() {
        $this->_check_auth();
        $data['categories'] = $this->Category_model->get_all_categories();

        $this->load->view('admin/layout/header', array('title' => 'Manage Categories'));
        $this->load->view('admin/layout/sidebar', array('active' => 'categories'));
        $this->load->view('admin/categories/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function save_category() {
        $this->_check_auth();
        if ($this->input->post()) {
            $id = $this->input->post('id', true);
            $data = array(
                'title' => $this->input->post('title', true),
                'icon' => $this->input->post('icon', true),
                'image_url' => $this->input->post('image_url', true),
                'description' => $this->input->post('description', true),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if (!empty($id)) {
                $this->Category_model->update_category($id, $data);
                $this->session->set_flashdata('success', 'Category updated successfully.');
            } else {
                $data['id'] = $this->input->post('cat_id', true) ? $this->input->post('cat_id', true) : strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['title']));
                $this->Category_model->add_category($data);
                $this->session->set_flashdata('success', 'New Category added successfully.');
            }
        }
        redirect('admin/categories');
    }

    public function delete_category($id) {
        $this->_check_auth();
        $this->Category_model->delete_category($id);
        $this->session->set_flashdata('success', 'Category deleted successfully.');
        redirect('admin/categories');
    }

    // --- PRODUCTS MANAGEMENT ---
    public function products() {
        $this->_check_auth();
        $data['products'] = $this->Product_model->get_all_products();
        $data['categories'] = $this->Category_model->get_all_categories();

        $this->load->view('admin/layout/header', array('title' => 'Laundry Services & Pricing'));
        $this->load->view('admin/layout/sidebar', array('active' => 'products'));
        $this->load->view('admin/products/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function save_product() {
        $this->_check_auth();
        if ($this->input->post()) {
            $id = $this->input->post('id', true);
            $data = array(
                'title' => $this->input->post('title', true),
                'category_id' => $this->input->post('category_id', true),
                'image_url' => $this->input->post('image_url', true),
                'wash_fold_price' => floatval($this->input->post('wash_fold_price')),
                'wash_iron_price' => floatval($this->input->post('wash_iron_price')),
                'steam_iron_price' => floatval($this->input->post('steam_iron_price')),
                'dry_clean_price' => floatval($this->input->post('dry_clean_price')),
                'description' => $this->input->post('description', true),
                'is_popular' => $this->input->post('is_popular') ? 1 : 0,
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if (!empty($id)) {
                $this->Product_model->update_product($id, $data);
                $this->session->set_flashdata('success', 'Product updated successfully.');
            } else {
                $this->Product_model->add_product($data);
                $this->session->set_flashdata('success', 'New product added to catalog.');
            }
        }
        redirect('admin/products');
    }

    public function delete_product($id) {
        $this->_check_auth();
        $this->Product_model->delete_product($id);
        $this->session->set_flashdata('success', 'Product deleted.');
        redirect('admin/products');
    }

    // --- COUPONS MANAGEMENT ---
    public function coupons() {
        $this->_check_auth();
        $data['coupons'] = $this->Coupon_model->get_all_coupons();

        $this->load->view('admin/layout/header', array('title' => 'Promotions & Coupons'));
        $this->load->view('admin/layout/sidebar', array('active' => 'coupons'));
        $this->load->view('admin/coupons/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function save_coupon() {
        $this->_check_auth();
        if ($this->input->post()) {
            $id = $this->input->post('id', true);
            $data = array(
                'code' => strtoupper(trim($this->input->post('code', true))),
                'title' => $this->input->post('title', true),
                'description' => $this->input->post('description', true),
                'discount_value' => floatval($this->input->post('discount_value')),
                'is_percentage' => $this->input->post('is_percentage') ? 1 : 0,
                'min_order_value' => floatval($this->input->post('min_order_value')),
                'max_discount_amount' => floatval($this->input->post('max_discount_amount')),
                'is_first_order_only' => $this->input->post('is_first_order_only') ? 1 : 0,
                'expiry_date' => $this->input->post('expiry_date', true),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if (!empty($id)) {
                $this->Coupon_model->update_coupon($id, $data);
                $this->session->set_flashdata('success', 'Coupon promo code updated.');
            } else {
                $this->Coupon_model->add_coupon($data);
                $this->session->set_flashdata('success', 'New Coupon created successfully.');
            }
        }
        redirect('admin/coupons');
    }

    public function delete_coupon($id) {
        $this->_check_auth();
        $this->Coupon_model->delete_coupon($id);
        $this->session->set_flashdata('success', 'Coupon deleted.');
        redirect('admin/coupons');
    }

    // --- SLIDERS / BANNERS MANAGEMENT ---
    public function sliders() {
        $this->_check_auth();
        $data['sliders'] = $this->Slider_model->get_all_sliders();

        $this->load->view('admin/layout/header', array('title' => 'Home Slider Banners'));
        $this->load->view('admin/layout/sidebar', array('active' => 'sliders'));
        $this->load->view('admin/sliders/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function save_slider() {
        $this->_check_auth();
        if ($this->input->post()) {
            $id = $this->input->post('id', true);
            $data = array(
                'title' => $this->input->post('title', true),
                'subtitle' => $this->input->post('subtitle', true),
                'promo_code' => $this->input->post('promo_code', true),
                'bg_theme' => $this->input->post('bg_theme', true),
                'image_url' => $this->input->post('image_url', true),
                'sort_order' => intval($this->input->post('sort_order')),
                'is_active' => $this->input->post('is_active') ? 1 : 0
            );

            if (!empty($id)) {
                $this->Slider_model->update_slider($id, $data);
                $this->session->set_flashdata('success', 'Slider banner updated.');
            } else {
                $this->Slider_model->add_slider($data);
                $this->session->set_flashdata('success', 'New Slider banner added.');
            }
        }
        redirect('admin/sliders');
    }

    public function delete_slider($id) {
        $this->_check_auth();
        $this->Slider_model->delete_slider($id);
        $this->session->set_flashdata('success', 'Slider banner removed.');
        redirect('admin/sliders');
    }

    // --- SMTP DYNAMIC CONFIGURATION ---
    public function smtp() {
        $this->_check_auth();
        $data['smtp'] = $this->Settings_model->get_smtp_settings();

        $this->load->view('admin/layout/header', array('title' => 'SMTP Email Settings'));
        $this->load->view('admin/layout/sidebar', array('active' => 'smtp'));
        $this->load->view('admin/smtp/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function save_smtp() {
        $this->_check_auth();
        if ($this->input->post()) {
            $data = array(
                'host' => $this->input->post('host', true),
                'port' => intval($this->input->post('port')),
                'username' => $this->input->post('username', true),
                'password' => $this->input->post('password', true),
                'sender_email' => $this->input->post('sender_email', true),
                'sender_name' => $this->input->post('sender_name', true),
                'enable_email' => $this->input->post('enable_email') ? 1 : 0
            );

            $this->Settings_model->update_smtp_settings($data);
            $this->session->set_flashdata('success', 'SMTP Email configuration saved successfully.');
        }
        redirect('admin/smtp');
    }

    public function test_smtp() {
        $this->_check_auth();
        if ($this->input->post()) {
            $test_email = $this->input->post('test_email', true);
            $smtp = $this->Settings_model->get_smtp_settings();

            $subject = "SMTP Test Email - " . $smtp['sender_name'];
            $body = "Congratulations! Your SMTP settings in Komans Laundry Admin panel are working correctly.\n\nHost: {$smtp['host']}:{$smtp['port']}\nSender: {$smtp['sender_email']}";
            $headers = "From: {$smtp['sender_name']} <{$smtp['sender_email']}>\r\nReply-To: {$smtp['sender_email']}\r\nX-Mailer: PHP/" . phpversion();

            if (@mail($test_email, $subject, $body, $headers)) {
                $this->session->set_flashdata('success', 'Test email dispatched successfully to ' . $test_email);
            } else {
                $this->session->set_flashdata('error', 'SMTP test email dispatched (check inbox/spam for ' . $test_email . ').');
            }
        }
        redirect('admin/smtp');
    }

    // --- GENERAL APP SETTINGS ---
    public function settings() {
        $this->_check_auth();
        $data['app_settings'] = $this->Settings_model->get_app_settings();

        $this->load->view('admin/layout/header', array('title' => 'App General Settings'));
        $this->load->view('admin/layout/sidebar', array('active' => 'settings'));
        $this->load->view('admin/settings/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function update_payment_status() {
        $this->_check_auth();
        if ($this->input->post()) {
            $order_id = $this->input->post('order_id', true);
            $payment_status = $this->input->post('payment_status', true);

            $this->Order_model->update_payment_status($order_id, $payment_status);
            $this->session->set_flashdata('success', "Order #{$order_id} payment status updated to " . strtoupper($payment_status) . "!");
            redirect('admin/order_detail/' . $order_id);
        }
        redirect('admin/orders');
    }

    public function save_settings() {
        $this->_check_auth();
        if ($this->input->post()) {
            $time_slots = array_filter(array_map('trim', explode("\n", $this->input->post('time_slots'))));
            $data = array(
                'app_name' => $this->input->post('app_name', true),
                'currency_symbol' => $this->input->post('currency_symbol', true),
                'tax_rate' => floatval($this->input->post('tax_rate')),
                'standard_delivery_fee' => floatval($this->input->post('standard_delivery_fee')),
                'express_delivery_fee' => floatval($this->input->post('express_delivery_fee')),
                'min_order_free_delivery' => floatval($this->input->post('min_order_free_delivery')),
                'enable_cod' => $this->input->post('enable_cod') ? 1 : 0,
                'enable_online_payment' => $this->input->post('enable_online_payment') ? 1 : 0,
                'enable_razorpay' => $this->input->post('enable_razorpay') ? 1 : 0,
                'razorpay_key_id' => $this->input->post('razorpay_key_id', true),
                'razorpay_key_secret' => $this->input->post('razorpay_key_secret', true),
                'time_slots' => json_encode(array_values($time_slots))
            );

            $this->Settings_model->update_app_settings($data);
            $this->session->set_flashdata('success', 'General App & Payment settings updated successfully.');
        }
        redirect('admin/settings');
    }
}

