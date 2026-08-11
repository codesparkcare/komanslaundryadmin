<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_customers() {
        $this->db->order_by('created_at', 'DESC');
        $customers = $this->db->get('customers')->result_array();

        foreach ($customers as &$cust) {
            $this->db->where('customer_phone', $cust['phone']);
            $this->db->or_where('customer_email', $cust['email']);
            $cust['total_orders'] = $this->db->count_all_results('orders');
        }

        return $customers;
    }

    public function get_or_create_customer($phone, $name = '', $email = '') {
        $this->db->where('phone', $phone);
        $query = $this->db->get('customers');

        if ($query->num_rows() > 0) {
            $customer = $query->row_array();
            // Update name / email if provided
            if (!empty($name) || !empty($email)) {
                $update_data = array();
                if (!empty($name)) $update_data['name'] = $name;
                if (!empty($email)) $update_data['email'] = $email;
                $this->db->where('id', $customer['id']);
                $this->db->update('customers', $update_data);
                $customer = array_merge($customer, $update_data);
            }
            return $customer;
        } else {
            $data = array(
                'name' => !empty($name) ? $name : 'Laundry Customer',
                'email' => $email,
                'phone' => $phone,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->db->insert('customers', $data);
            $data['id'] = $this->db->insert_id();
            return $data;
        }
    }

    public function toggle_status($id) {
        $this->db->where('id', $id);
        $customer = $this->db->get('customers')->row_array();
        if ($customer) {
            $new_status = $customer['is_active'] == 1 ? 0 : 1;
            $this->db->where('id', $id);
            return $this->db->update('customers', array('is_active' => $new_status));
        }
        return false;
    }
}
