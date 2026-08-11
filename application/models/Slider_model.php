<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_sliders($active_only = false) {
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by('sort_order', 'ASC');
        return $this->db->get('sliders')->result_array();
    }

    public function add_slider($data) {
        return $this->db->insert('sliders', $data);
    }

    public function update_slider($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('sliders', $data);
    }

    public function delete_slider($id) {
        $this->db->where('id', $id);
        return $this->db->delete('sliders');
    }
}
