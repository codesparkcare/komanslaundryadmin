<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_categories($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        $query = $this->db->get('categories');
        $categories = $query->result_array();

        // Calculate item counts for each category
        foreach ($categories as &$cat) {
            $this->db->where('category_id', $cat['id']);
            $this->db->where('is_active', 1);
            $cat['item_count'] = $this->db->count_all_results('products');
        }

        return $categories;
    }

    public function get_category($id) {
        $this->db->where('id', $id);
        return $this->db->get('categories')->row_array();
    }

    public function add_category($data) {
        if (empty($data['id'])) {
            $data['id'] = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['title'])) . '_' . time();
        }
        return $this->db->insert('categories', $data);
    }

    public function update_category($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('categories', $data);
    }

    public function delete_category($id) {
        $this->db->where('id', $id);
        return $this->db->delete('categories');
    }
}
