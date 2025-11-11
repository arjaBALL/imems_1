<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Status_model extends CI_Model
{

        public function totalHandovers()
    {
        $this->db->select_sum('critical', 'total_critical');
        $this->db->select_sum('standard', 'total_standard');
        $this->db->select_sum('high', 'total_high');
        $query = $this->db->get('tbl_total_handovers');
        return $query->row_array();
    }

    public function get_all_status(){
        $query = $this->db->get('tbl_status');
        return $query->result_array();
    }

        public function get_all_activity(){
        $query = $this->db->get('tbl_activity');
        return $query->result_array();
    }

        public function get_all_level(){
        $query = $this->db->get('tbl_level');
        return $query->result_array();
    }
        public function get_all_hstatus(){
        $query = $this->db->get('tbl_hstatus');
        return $query->result_array();
    }
}