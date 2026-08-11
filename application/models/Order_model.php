<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_orders($status = null, $user_email = null, $user_phone = null) {
        if (!empty($status) && $status !== 'all') {
            $this->db->where('status', $status);
        }

        if (!empty($user_email)) {
            $this->db->where('customer_email', $user_email);
        } elseif (!empty($user_phone)) {
            $this->db->where('customer_phone', $user_phone);
        }

        $this->db->order_by('created_at', 'DESC');
        $orders = $this->db->get('orders')->result_array();

        foreach ($orders as &$order) {
            $this->db->where('order_id', $order['id']);
            $order['items'] = $this->db->get('order_items')->result_array();
            $order['address'] = json_decode($order['address_json'], true);
        }

        return $orders;
    }

    public function get_order($id) {
        $this->db->where('id', $id);
        $order = $this->db->get('orders')->row_array();
        if ($order) {
            $this->db->where('order_id', $id);
            $order['items'] = $this->db->get('order_items')->result_array();
            $order['address'] = json_decode($order['address_json'], true);
        }
        return $order;
    }

    public function create_order($order_data, $items_data) {
        if (empty($order_data['id'])) {
            $order_data['id'] = 'FF' . (100000 + rand(100, 999));
        }

        $this->db->insert('orders', $order_data);

        foreach ($items_data as $item) {
            $item['order_id'] = $order_data['id'];
            $this->db->insert('order_items', $item);
        }

        return $this->get_order($order_data['id']);
    }

    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('orders', array('status' => $status));
    }

    public function update_payment_status($id, $payment_status) {
        $this->db->where('id', $id);
        return $this->db->update('orders', array('payment_status' => $payment_status));
    }
}

