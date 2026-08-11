<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Coupon_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_coupons($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
            $this->db->where('expiry_date >=', date('Y-m-d'));
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('coupons')->result_array();
    }

    public function get_coupon_by_code($code) {
        $this->db->where('code', strtoupper(trim($code)));
        $this->db->where('is_active', 1);
        return $this->db->get('coupons')->row_array();
    }

    public function add_coupon($data) {
        if (empty($data['id'])) {
            $data['id'] = 'cp_' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['code']));
        }
        $data['code'] = strtoupper(trim($data['code']));
        return $this->db->insert('coupons', $data);
    }

    public function update_coupon($id, $data) {
        if (isset($data['code'])) {
            $data['code'] = strtoupper(trim($data['code']));
        }
        $this->db->where('id', $id);
        return $this->db->update('coupons', $data);
    }

    public function delete_coupon($id) {
        $this->db->where('id', $id);
        return $this->db->delete('coupons');
    }
}
