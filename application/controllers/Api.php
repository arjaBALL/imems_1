<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Office_model');
        $this->load->model('Role_model');
        $this->load->model('User_model');
        $this->load->model('Status_model');
        $this->load->model('Vessels_model');
        $this->load->model('Daily_report_model');
        $this->load->model('Shift_model');
    }

    public function index()
    {
        $this->load->view('office_view');
        $data['scripts'] = ['user'];
    }

    public function get_office()
    {
        header('Content-Type: application/json');
        $office = $this->Office_model->get_all_office();
        echo json_encode($office);
    }

    public function get_role()
    {
        header('Content-Type: application/json');
        $role = $this->Role_model->get_all_role();
        echo json_encode($role);
    }

    public function get_status()
    {
        header('Content-Type: application/json');
        $status = $this->Status_model->get_all_status();
        echo json_encode($status);
    }

       public function get_vessels()
    {
        header('Content-Type: application/json');
        $vessels = $this->Vessels_model->get_all_vessels();
        echo json_encode($vessels);
    }
    
     public function get_activity()
    {
        header('Content-Type: application/json');
        $activity = $this->Status_model->get_all_activity();
        echo json_encode($activity);
    }

         public function get_level()
    {
        header('Content-Type: application/json');
        $level = $this->Status_model->get_all_level();
        echo json_encode($level);
    }

         public function get_sstatus()
    {
        header('Content-Type: application/json');
        $status = $this->Status_model->get_all_hstatus();
        echo json_encode($status);
    }

           public function get_daily_report()
    {
        header('Content-Type: application/json');
        $date = $this->input->get('date');
        $daily_reports = $this->Daily_report_model->get_daily_report($date);
        echo json_encode($daily_reports);
    }

        public function fetch_shift_reports()
    {
        header('Content-Type: application/json');
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role_id'); 

         if ($role === '2'){
            $shift_reports = $this->Shift_model->get_all_shift_reports();
         } else{
            $shift_reports = $this->Shift_model->get_shift_reports($user_id);
         }
        
        echo json_encode($shift_reports);
    }

        public function fetch_daily_report_date()
    {
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role_id');
        
         $daily_reports = $this->Daily_report_model->fetch_daily_report_date($user_id, $role);
        header('Content-Type: application/json');
        echo json_encode($daily_reports);
    }

      public function fetch_shift_report_date()
    {
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role_id');
        
         $daily_reports = $this->Shift_model->fetch_shift_report_date($user_id, $role);
        header('Content-Type: application/json');
        echo json_encode($daily_reports);
    }

    public function fetch_all_user_daily_report(){
        header('Content-Type: application/json');
        $date = $this->input->get('date');
        $users = $this->User_model->get_all_user_daily_report($date);
        echo json_encode($users);
    }

        public function fetch_submitted_daily_report()
    {   
        $date = $this->input->get('date');
         $user_id = $this->session->userdata('user_id'); // get logged-in user
        $role = $this->session->userdata('role_id');
        $report = $this->Daily_report_model->get_all_submitted_report($date, $user_id, $role);
        echo json_encode($report);
    }

           public function fetch_submitted_shift_report()
    {   
        $date = $this->input->get('date');
         $user_id = $this->session->userdata('user_id'); // get logged-in user
        $role = $this->session->userdata('role_id');
        $report = $this->Shift_model->get_all_shift_reports($date, $user_id, $role);
        echo json_encode($report);
    }

    public function fetch_user_submitted_daily_report()
{   
    header('Content-Type: application/json');

    $user_id = $this->input->get('user_id');
    $report = $this->Daily_report_model->get_all_user_submitted_report($user_id);

    echo json_encode($report);
}


    public function fetch_daily_report_today()
    {
        $user_id = $this->session->userdata('user_id'); // get logged-in user
        $role = $this->session->userdata('role_id');
        $today = date('Y-m-d');

        $report = $this->Daily_report_model->get_all_report($user_id, $today, $role);
        echo json_encode($report);
    }


         public function print_submitted_daily_report()
    {   
        $date = $this->input->get('date');
        $report = $this->Daily_report_model->print_all_submitted_report($date);
        echo json_encode($report);
    }

public function save_user()
{
    // Sanitize inputs
    $userName   = trim($this->input->post('userName', true));
    $lastName   = trim($this->input->post('lastName', true));
    $firstName  = trim($this->input->post('firstName', true));
    $middleName = trim($this->input->post('middleName', true));

    // Country code + number
    $countryCode   = $this->input->post('country_code', true) ?? '+63';
    $contactNumber = trim($this->input->post('contact_number', true));

    $role    = $this->input->post('role', true);
    $office  = $this->input->post('office', true);
    $password = $this->input->post('password', true);

    $status = 1;

    // 🔎 Basic validation
    if (
        empty($lastName) || empty($firstName) || empty($middleName) ||
        empty($userName) || empty($contactNumber) ||
        empty($role) || empty($office) || empty($password)
    ) {
        echo json_encode([
            'status' => 'error',
            'message' => 'All fields are required'
        ]);
        return;
    }

    // 📱 Normalize Philippine numbers
    $contactNumber = preg_replace('/\D/', '', $contactNumber); // digits only
    $contactNumber = ltrim($contactNumber, '0'); // remove leading zero
    $fullContact   = $countryCode . $contactNumber;

    // 🔐 Prepare data
    $data = [
        'username'   => $userName,
        'l_name'     => $lastName,
        'f_name'     => $firstName,
        'm_initial'  => $middleName,
        'c_number'   => $fullContact, // VARCHAR column
        'role_id'    => $role,
        'office_id'  => $office,
        'status_id'  => $status,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
    ];

    // 💾 Save
    $insert_id = $this->User_model->insert_user($data);

    if ($insert_id) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to insert user'
        ]);
    }
}

    public function fetch_users()
    {
        $users = $this->User_model->get_all_users();
        echo json_encode($users);
    }

   public function update_user()
{
    $id = $this->input->post('id', true);

    // Sanitize and trim inputs
    $userName   = trim($this->input->post('userName', true));
    $lastName   = trim($this->input->post('lastName', true));
    $firstName  = trim($this->input->post('firstName', true));
    $middleName = trim($this->input->post('middleName', true));

    // Country code + contact number
    $countryCode   = $this->input->post('country_code', true) ?? '+63';
    $contactNumber = trim($this->input->post('contact_number', true));

    $role   = $this->input->post('role', true);
    $office = $this->input->post('office', true);
    $status = $this->input->post('status', true) ?? 1;
    $password = $this->input->post('password', true);

    // Validation
    if (
        empty($id) || empty($userName) || empty($lastName) || empty($firstName) || empty($middleName) ||
        empty($contactNumber) || empty($role) || empty($office)
    ) {
        echo json_encode([
            'status' => 'error',
            'message' => 'All required fields must be filled'
        ]);
        return;
    }

    // Normalize phone number: remove non-digits and leading zero
    $contactNumber = preg_replace('/\D/', '', $contactNumber);
    $contactNumber = ltrim($contactNumber, '0');
    $fullContact   = $countryCode . $contactNumber;

    // Prepare data array
    $data = [
        'username'  => $userName,
        'l_name'    => $lastName,
        'f_name'    => $firstName,
        'm_initial' => $middleName,
        'c_number'  => $fullContact, // store full international number
        'role_id'   => $role,
        'office_id' => $office,
        'status_id' => $status
    ];

    // Only update password if provided
    if (!empty($password)) {
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    // Update in DB
    $result = $this->User_model->update_user($id, $data);

    if ($result) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update user']);
    }
}


    public function delete_user() {
    $id = $this->input->post('id'); // Get user ID from AJAX

    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID is required']);
        return;
    }

    $result = $this->User_model->delete_user($id);

    if ($result) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete user']);
    }
}

public function save_daily_report()
{
    $vessels = $this->input->post('vessels');
    $inputmmsi = $this->input->post('inputmmsi');
    $inputdate = $this->input->post('inputdate');
    $latDegrees = $this->input->post('latDegrees');
    $latMinutes = $this->input->post('latMinutes');
    $latSeconds = $this->input->post('latSeconds');
    $longDegrees = $this->input->post('longDegrees');
    $longMinutes = $this->input->post('longMinutes');
    $longSeconds = $this->input->post('longSeconds');
    $portRegistration = $this->input->post('portRegistration');
    $activity = $this->input->post('activity');
    $remarks = $this->input->post('remarks');

    if (empty($vessels) || 
        empty($inputdate) ||  
        empty($latDegrees) || 
        empty($longDegrees) ||         
        empty($latMinutes) || 
        empty($longMinutes) || 
        empty($latSeconds) || 
        empty($longSeconds) || 
        empty($activity) || 
        empty($portRegistration)) {
        echo json_encode(['status' => 'error', 'message' => 'Required fields missing']);
        return;
    }

    $user_id = $this->session->userdata('user_id');

   $data = [
        'user_id' => $user_id,
        'vessel_id' => $vessels,
        'mmsi' => $inputmmsi,
        'date' => $inputdate,
        'latitude' => "{$latDegrees} {$latMinutes} {$latSeconds}",
        'longitude' => "{$longDegrees} {$longMinutes} {$longSeconds}",
        'activity_id' => $activity,
        'port_of_registration' => $portRegistration,
        'remarks' => $remarks,
    ];

    $this->db->insert('tbl_daily_report', $data);
    $insert_id = $this->db->insert_id();

    if ($insert_id) {
        echo json_encode(['status' => 'success', 'message' => 'Report saved successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to save report']);
    }
}

    public function fetch_daily_report()
    {   
        $date = $this->input->get('date');
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role_id');
        $report = $this->Daily_report_model->get_all_report($user_id, $date, $role);
        echo json_encode($report);
    }
public function update_report()
{
    $id = $this->input->post('id'); // report ID from hidden input

    $data = [
        'vessel_id' => $this->input->post('vessels'),
        'mmsi' => $this->input->post('inputmmsi'),
        'date' => $this->input->post('inputdate'),
        'latitude' => $this->input->post('latDegrees') . ' ' . 
                      $this->input->post('latMinutes') . ' ' . 
                      $this->input->post('latSeconds'),
        'longitude' => $this->input->post('longDegrees') . ' ' . 
                       $this->input->post('longMinutes') . ' ' . 
                       $this->input->post('longSeconds'),
        'activity_id' => $this->input->post('activity'),
        'port_of_registration' => $this->input->post('portRegistration'),
        'remarks' => $this->input->post('remarks'),
    ];

    // Call model function to update report
    $result = $this->Daily_report_model->update_report($id, $data);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Report updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update report']);
    }
}

public function delete_report() {
    $id = $this->input->post('id'); // Get report ID from AJAX

    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'ID is required']);
        return;
    }

    $result = $this->Daily_report_model->delete_report($id);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Report deleted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete report']);
    }
}

//shift report 

public function save_daily_shift()
{
    // Collect form data
    $operator1 = $this->input->post('operator1');
    $operator2 = $this->input->post('operator2');
    $date      = $this->input->post('date');
    $start     = $this->input->post('start');
    $end       = $this->input->post('end');
    $shiftType = $this->input->post('shiftType');
    $startDate = $this->input->post('startDate');
    $endDate   = $this->input->post('endDate');
    $summary   = $this->input->post('summary');
    $critical  = $this->input->post('critical');
    $high      = $this->input->post('high');
    $standard  = $this->input->post('standard');

    // Decode alerts (JSON from JS)
    $alerts_json = $this->input->post('alerts');
    $alerts = !empty($alerts_json) ? json_decode($alerts_json, true) : [];

    log_message('error', 'SHIFT DEBUG: ' . json_encode($_POST));

    // Start transaction for data integrity
    $this->db->trans_start();

    // ✅ 1. Insert total handovers summary first
    $total_handovers_id = $this->Shift_model->insert_total_handovers([
        'critical' => $critical ?: 0,
        'high'     => $high ?: 0,
        'standard' => $standard ?: 0,
    ]);

    // ✅ 2. Insert shift report (without handovers_id - removed from structure)
    $shift_id = $this->Shift_model->insert_shift_report([
        'operator_id_one'    => $operator1,
        'operator_id_two'    => $operator2,
        'shift_duration'     => 0,
        'start_time'         => $start,
        'end_time'           => $end,
        'shift_period_id'    => $shiftType,
        'start_date'         => $startDate,
        'end_date'           => $endDate,
        'summary'            => $summary,
        'total_handovers_id' => $total_handovers_id,
        'date'               => $date,
        'status'             => 'Draft'
    ]);

    if (!$shift_id) {
        $this->db->trans_rollback();
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert shift report']);
        return;
    }

    // ✅ 3. Insert each alert with shift_report_id relationship
    if (!empty($alerts)) {
        foreach ($alerts as $alert) {
            $this->Shift_model->insert_shift_alert([
                'shift_report_id' => $shift_id,  // NEW: Link to shift report
                'alert_id'        => isset($alert['alert_id']) ? $alert['alert_id'] : 0,
                'description'     => isset($alert['description']) ? $alert['description'] : '',
                'level'           => isset($alert['level']) ? $alert['level'] : '',
                'status'          => isset($alert['status']) ? $alert['status'] : '',
            ]);
        }
    }

    // Complete transaction
    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode(['status' => 'error', 'message' => 'Transaction failed']);
        return;
    }

    echo json_encode(['status' => 'success', 'shift_id' => $shift_id]);
}

public function update_shift_report()
{
    $id = $this->input->post('id');

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing report ID.']);
        return;
    }

    $data = [
        'operator_id_one' => $this->input->post('operator1'),
        'operator_id_two' => $this->input->post('operator2'),
        'start_time'      => $this->input->post('start'),
        'end_time'        => $this->input->post('end'),
        'shift_period_id' => $this->input->post('shiftType'),
        'start_date'      => $this->input->post('startDate'),
        'end_date'        => $this->input->post('endDate'),
        'summary'         => $this->input->post('summary'),
        'date'            => $this->input->post('inputdate'),
        'critical'        => isset($_POST['critical']) ? $this->input->post('critical') : 0,
        'high'            => isset($_POST['high']) ? $this->input->post('high') : 0,
        'standard'        => isset($_POST['standard']) ? $this->input->post('standard') : 0,
    ];

    // Build alerts array
    $alerts = [];
    $handover_ids = $this->input->post('handover_id');
    $alert_ids    = $this->input->post('alert_id');
    $descriptions = $this->input->post('description');
    $levels       = $this->input->post('level');
    $statuses     = $this->input->post('status');

    if (!empty($alert_ids)) {
        for ($i = 0; $i < count($alert_ids); $i++) {
            $alerts[] = [
                'id'          => isset($handover_ids[$i]) ? $handover_ids[$i] : null,
                'alert_id'    => isset($alert_ids[$i]) ? $alert_ids[$i] : '',
                'description' => isset($descriptions[$i]) ? $descriptions[$i] : '',
                'level'       => isset($levels[$i]) ? $levels[$i] : '',
                'status'      => isset($statuses[$i]) ? $statuses[$i] : ''
            ];
        }
    }

    $result = $this->Shift_model->update_shift_report($id, $data, $alerts);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Shift report updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update report.']);
    }
}


public function update_shift_status()
{
    $id = $this->input->post('id');
    $status = $this->input->post('status');

    if (empty($id) || empty($status)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing report ID.']);
        return;
    }if (empty($id) || empty($status)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Missing required data.'
        ]);
        return;
    }


    $this->load->model('Shift_model');
      $data = [
        'status' => 'submitted',
        'date_submitted' => date('Y-m-d H:i:s') // current date and time
    ];
    $update = $this->Shift_model->update_status($id, $data);

    if ($update) {
        echo json_encode(['status' => 'success', 'message' => 'Report successfully submitted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update report status.']);
    }
}

public function update_daily_status()
{
    $id = $this->input->post('id');

    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing report ID.']);
        return;
    }

    $this->load->model('Daily_report_model');
      $data = [
        'status' => 'submitted',
        'date_submitted' => date('Y-m-d H:i:s') // current date and time
    ];
    $update = $this->Daily_report_model->update_status($id, $data);

    if ($update) {
        echo json_encode(['status' => 'success', 'message' => 'Report successfully submitted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update report status.']);
    }
}

 public function submit_reports() {
        $report_ids = $this->input->post('report_ids'); // array of IDs

        if(!is_array($report_ids) || empty($report_ids)) {
            echo json_encode(['success' => false, 'message' => 'No reports selected']);
            return;
        }

        $result = $this->Daily_report_model->submit_reports($report_ids);

        if($result) {
            echo json_encode(['success' => true, 'message' => 'Reports submitted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to submit reports']);
        }
    }

public function submit_all_reports() {
    $ids = $this->input->post('ids'); // get POSTed array of IDs

    if (empty($ids) || !is_array($ids)) {
        echo json_encode([
            'success' => false,
            'message' => 'No IDs received'
        ]);
        return;
    }

    // Call model to update reports
    $updatedCount = $this->Daily_report_model->submit_all_reports($ids);

    if ($updatedCount > 0) {
        echo json_encode([
            'success' => true,
            'updated' => $updatedCount
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update reports'
        ]);
    }
}

public function delete_shift_report($id)
{
    $this->load->model('Shift_model');

    if ($this->Shift_model->delete_shift_report($id)) {
        echo json_encode(['status' => 'success', 'message' => 'Report deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Report not found or could not be deleted.']);
    }
}

public function save_vessels()
{
    $vesselname   = $this->input->post('vesselname');
    $mmsi         = $this->input->post('mmsi');
    $vesselowner  = $this->input->post('vesselowner');
    $address      = $this->input->post('address');
    $callsign     = $this->input->post('callsign');
    $regnumber    = $this->input->post('regnumber');

    // Default Status = Active
        $status = "ACTIVE";

    if (
        empty($vesselname) || 
        empty($mmsi) || 
        empty($vesselowner) || 
        empty($address) || 
        empty($callsign) || 
        empty($regnumber)
    ) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
        return;
    }

    // Correct vessel fields (example)
    $data = [
           'VesselName' => $vesselname,
            'mmsi_no' => $mmsi,
            'Owner' => $vesselowner,
            'ownerAddress' => $address,
            'radio_callsign' => $callsign,
            'RegistryNo' => $regnumber,
            'vesselStatus' => $status,   // default Active
    ];

    $insert_id = $this->Vessels_model->insert_vessel($data);

    if ($insert_id) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to insert vessel']);
    }
}

public function update_vessels()
{
    // Get vessel ID from hidden input
    $id = $this->input->post('vesselID');

    // Prepare data array to update
    $data = [
        'VesselName'    => $this->input->post('editvesselname'),
        'mmsi_no'       => $this->input->post('editmmsi'),
        'Owner'         => $this->input->post('editvesselowner'),
        'ownerAddress'  => $this->input->post('editaddress'),
        'radio_callsign'=> $this->input->post('editcallsign'),
        'RegistryNo'    => $this->input->post('editregnumber'),
        'vesselStatus'  => $this->input->post('editStatus'),
    ];

    // Call model function to update vessel
    $result = $this->Vessels_model->update_vessel($id, $data);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Vessel updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update vessel']);
    }
}

public function delete_vessel()
{
    $id = $this->input->post('vesselID');
    $result = $this->Vessels_model->delete_vessel($id);

    if ($result) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete vessel']);
    }
}



}