<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_loader {
    protected $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->model([
            'User_model',
            'Role_model',
            'Office_model',
            'Status_model',
            'Vessels_model',
            'Daily_report_model',
            'Shift_model'
        ]);
    }

    public function dropdowns() {
        $user_id = $this->CI->session->userdata('user_id');
        return [
            'roles'                 => $this->CI->Role_model->get_all_role(),
            'users'                 => $this->CI->User_model->get_all_users(),
            'total_users'           => $this->CI->User_model->totalUsers(),
            'offices'               => $this->CI->Office_model->get_all_office(),
            'vessels'               => $this->CI->Vessels_model->get_all_vessels(),
            'activities'            => $this->CI->Status_model->get_all_activity(),
            'levels'                => $this->CI->Status_model->get_all_level(),  
            'hstatus'               => $this->CI->Status_model->get_all_hstatus(),
            'daily_reports'         => $this->CI->Daily_report_model->get_daily_report(),
            'daily_reports_date'    => $this->CI->Daily_report_model->fetch_daily_report_date($user_id),
            'total_daily_reports'   => $this->CI->Daily_report_model->totalReports(),
            'shift_reports'         => $this->CI->Shift_model->get_shift_reports($user_id),
            'total_shift_reports'   => $this->CI->Shift_model->totalReports(),
            'total_handovers'       => $this->CI->Status_model->totalHandovers(),               
            'statuses'              => $this->CI->Status_model->get_all_status()
        ];
    }
}
