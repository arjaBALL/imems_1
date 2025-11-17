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


 public function insert_vessel($data) {
        $this->db->insert('tbl_fishing_vessels', $data);
        return $this->db->insert_id();
    }

    // In Vessels_model.php
public function update_vessel($id, $data)
{
    $this->db->where('vesselID', $id);
    return $this->db->update('tbl_fishing_vessels', $data);
}

public function delete_vessel($id)
{
    $this->db->where('vesselID', $id);
    return $this->db->delete('tbl_fishing_vessels');
}

}