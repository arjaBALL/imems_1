<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Vessels_model extends CI_Model
{
 public function get_all_vessels()
{
    $this->db->order_by('vesselName', 'ASC');
    $query = $this->db->get('tbl_fishing_vessels');
    return $query->result_array();
}

}