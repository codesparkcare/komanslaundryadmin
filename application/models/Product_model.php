<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_products($category_id = null, $search = null, $active_only = false) {
        $this->db->select('products.*, categories.title as category_title');
        $this->db->from('products');
        $this->db->join('categories', 'categories.id = products.category_id', 'left');

        if ($active_only) {
            $this->db->where('products.is_active', 1);
        }

        if (!empty($category_id) && $category_id !== 'all') {
            $this->db->where('products.category_id', $category_id);
        }

        if (!empty($search)) {
            $this->db->like('products.title', $search);
        }

        $this->db->order_by('products.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_popular_products() {
        $this->db->where('is_popular', 1);
        $this->db->where('is_active', 1);
        $query = $this->db->get('products');
        return $query->result_array();
    }

    public function get_product($id) {
        $this->db->where('id', $id);
        return $this->db->get('products')->row_array();
    }

    public function add_product($data) {
        if (empty($data['id'])) {
            $data['id'] = 'p_' . time() . '_' . rand(100, 999);
        }
        return $this->db->insert('products', $data);
    }

    public function update_product($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('products', $data);
    }

    public function delete_product($id) {
        $this->db->where('id', $id);
        return $this->db->delete('products');
    }
}
