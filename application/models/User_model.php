<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{

public function totalUsers()
    {
        $count = $this->db->count_all('tbl_users');
        return $count;
    }
public function get_all_users()
{
    $this->db->select([
        "u.id AS id",
        "u.l_name",
        "u.f_name",
        "u.m_initial",
        "CONCAT(u.l_name, ', ', u.f_name, ' ', IFNULL(CONCAT(u.m_initial, '.'), '')) AS name",
        "u.username",
        "u.c_number",
        "u.role_id",
        "u.office_id",
        "u.status_id",
        "o.office AS office",
        "r.role AS role",
       "s.status AS status",
    ]);
    $this->db->from('tbl_users AS u');
    $this->db->join('tbl_office AS o', 'o.id = u.office_id', 'left');
    $this->db->join('tbl_role AS r', 'r.id = u.role_id', 'left');
    $this->db->join('tbl_status AS s','s.id = u.status_id','left');
    return $this->db->get()->result_array();
}

 public function update_user($id, $data) {
        return $this->db->where('id', $id)->update('tbl_users', $data);
    }

 public function insert_user($data) {
        $this->db->insert('tbl_users', $data);
        return $this->db->insert_id();
    }

    public function validate_user_login($username, $password){
       $query = $this->db->get_where('tbl_users', [
            'username' => $username,
            'status_id' => 1
        ]);
        $user = $query->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        } else {
            return false;
        }
    }

    public function delete_user($id) {
    return $this->db->where('id', $id)->delete('tbl_users');
}

public function get_all_user_daily_report($date = null){
    $this->db->select([
        "dr.id AS id",
        "dr.user_id AS user_id",
        "CONCAT(u.l_name, ', ', u.f_name, ' ', IFNULL(CONCAT(u.m_initial, '.'), '')) AS name",]);
    $this->db->from('tbl_daily_report AS dr');
    $this->db->join('tbl_users AS u', 'u.id = dr.user_id', 'left');
    $this->db->where('dr.status', 'submitted');

     if (!empty($date)) {
        $this->db->where('DATE(dr.date)', $date);
    }

    $this->db->group_by('user_id'); 
    $this->db->order_by('date', 'ASC');
    $query = $this->db->get();
    return $query->result_array();
}

    
}