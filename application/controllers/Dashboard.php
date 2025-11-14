<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('Data_loader');
       
    }

        // Session data helper
    private function get_session_data() {
        return [
            'username' => $this->session->userdata('username'),
            'user_id'  => $this->session->userdata('user_id'),
            'role_id'  => $this->session->userdata('role_id')
        ];
    }

    // Default dashboard page
    public function index() {
        $data = $this->get_session_data();
        $data['content'] = 'home';
        $this->load->view('main', $data);
    }

    // User management page
    public function user() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'user',
                'scripts' => ['user', 'sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

    // Daily report page
    public function daily_report() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'daily_report',
                'scripts' => ['daily_report', 'vessels','sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

    // Shifts page
    public function shifts() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'shifts',
                'scripts' => ['shifts', 'vessels','sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

        public function dashboard() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'dashboard',
                'scripts' => [ 'vessels','shifts','daily_report','sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

    public function admin_dashboard() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'admin_dashboard',
                'scripts' => [ 'vessels','shifts','admin','sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

    // Vessels page
    public function vessels() {
        $data = array_merge(
    $this->get_session_data(),
            $this->data_loader->dropdowns(),
            ['content' => 'vessels',
                'scripts' => [ 'vessels','sweetalert_custom']],
            
        );
        $this->load->view('main', $data);
    }

    public function login(){
        $data = array_merge(
    $this->get_session_data(),
            ['content' => 'login',
                'scripts' => [ 'login']],
            
        );
        $this->load->view('main', $data);
    }
}
