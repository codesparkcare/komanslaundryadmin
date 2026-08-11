<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_smtp_settings() {
        $query = $this->db->get_where('smtp_settings', array('id' => 1));
        $result = $query->row_array();
        if (!$result) {
            $result = array(
                'host' => 'smtp.gmail.com',
                'port' => 587,
                'username' => 'notifications@komanslaundry.com',
                'password' => 'password123',
                'sender_email' => 'notifications@komanslaundry.com',
                'sender_name' => 'Komans Laundry Services',
                'enable_email' => 1
            );
        }
        return $result;
    }

    public function update_smtp_settings($data) {
        $data['id'] = 1;
        $this->db->replace('smtp_settings', $data);
        return true;
    }

    public function get_app_settings() {
        $query = $this->db->get_where('app_settings', array('id' => 1));
        $result = $query->row_array();
        if (!$result) {
            $result = array(
                'app_name' => 'Komans Laundry',
                'currency_symbol' => '$',
                'tax_rate' => 0.05,
                'standard_delivery_fee' => 3.99,
                'express_delivery_fee' => 7.99,
                'min_order_free_delivery' => 35.00,
                'enable_cod' => 1,
                'enable_online_payment' => 1,
                'enable_razorpay' => 1,
                'razorpay_key_id' => 'rzp_test_laundry123',
                'razorpay_key_secret' => 'secret_key_123',
                'time_slots' => json_encode([
                    '08:00 AM - 10:00 AM',
                    '10:00 AM - 12:00 PM',
                    '02:00 PM - 04:00 PM',
                    '04:00 PM - 06:00 PM',
                    '06:00 PM - 08:00 PM'
                ])
            );
        } else {
            $result['time_slots_array'] = json_decode($result['time_slots'], true);
        }
        return $result;
    }


    public function update_app_settings($data) {
        $data['id'] = 1;
        $this->db->replace('app_settings', $data);
        return true;
    }
}
