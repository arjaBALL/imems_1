<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Office_model extends CI_Model
{
    public function get_all_office(){
        $query = $this->db->get('tbl_office');
        return $query->result_array();
    }
}