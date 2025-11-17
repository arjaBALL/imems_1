<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Status_model extends CI_Model
{

public function totalHandovers()
{
    $user_id = $this->session->userdata('user_id'); // Logged-in user
    $role_id = $this->session->userdata('role_id'); // Logged-in user's role

    $this->db->select('
        SUM(tho.critical) AS total_critical,
        SUM(tho.high) AS total_high,
        SUM(tho.standard) AS total_standard
    ');
    $this->db->from('tbl_shift_report sr');
    $this->db->join('tbl_total_handovers tho', 'tho.id = sr.total_handovers_id', 'left');

    // Only count handovers for this user if role is User or Operator
    if (in_array($role_id, [1, 2])) { // adjust IDs for User and Operator roles
        $this->db->group_start();
        $this->db->where('sr.operator_id_one', $user_id);
        $this->db->or_where('sr.operator_id_two', $user_id);
        $this->db->group_end();
        $this->db->where('sr.status', 'submitted');
    } else {
        // Supervisors/admin: count all submitted handovers
        $this->db->where('sr.status', 'submitted');
    }

    $query = $this->db->get();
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