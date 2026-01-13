<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Shift_model extends CI_Model
{

public function totalReports()
{
    $this->db->select('COUNT(DISTINCT tsr.id) AS total'); 
    $this->db->from('tbl_shift_report tsr');

    // Join operator 1
    $this->db->join("tbl_users AS u1", "u1.id = tsr.operator_id_one", "left");
    $this->db->join("tbl_role AS r1", "r1.id = u1.role_id", "left");

    // Join operator 2
    $this->db->join("tbl_users AS u2", "u2.id = tsr.operator_id_two", "left");
    $this->db->join("tbl_role AS r2", "r2.id = u2.role_id", "left");

    // Only count reports where at least one operator is User or Operator
    $this->db->group_start();
        $this->db->where_in('r1.role', ['User', 'operator']);
        $this->db->or_where_in('r2.role', ['User', 'operator']);
    $this->db->group_end();

    // Only count submitted reports
    $this->db->where('tsr.status', 'submitted');

    $query = $this->db->get();
    return $query->row()->total;
}



public function insert_total_handovers($data) {
    $this->db->insert('tbl_total_handovers', $data);
    return $this->db->insert_id(); // This is key!
}

public function insert_shift_alert($data) {
    $this->db->insert('tbl_handovers', $data);
    return $this->db->insert_id();
}

public function insert_shift_report($data) {
    $this->db->insert('tbl_shift_report', $data);
    return $this->db->insert_id();
}


public function get_shift_reports($user_id)
{
    $this->db->select([
        "sr.id",
        "CONCAT(
            CONCAT(u1.l_name, ', ', u1.f_name, ' ', u1.m_initial, '.'),
            ' & ',
            CONCAT(u2.l_name, ', ', u2.f_name, ' ', u2.m_initial, '.')
        ) AS operators",
        "sr.operator_id_one",
        "sr.operator_id_two",
        "sr.start_time",
        "sr.end_time",
        "sr.shift_period_id",
        "sr.start_date",
        "sr.end_date",
        "sr.summary",
        "tho.critical AS critical",
        "tho.high AS high",
        "tho.standard AS standard",
        "sr.date",
        "sr.status",
        "sr.total_handovers_id",
    ]);
    $this->db->from("tbl_shift_report AS sr");
    $this->db->join("tbl_total_handovers AS tho", "tho.id = sr.total_handovers_id", "left");
    $this->db->join("tbl_users AS u1", "u1.id = sr.operator_id_one", "left");
    $this->db->join("tbl_users AS u2", "u2.id = sr.operator_id_two", "left");

    $this->db->group_start();
    $this->db->where('sr.operator_id_one', $user_id);
    $this->db->or_where('sr.operator_id_two', $user_id);
    $this->db->group_end();

    $this->db->order_by('sr.date', 'DESC');
    $reports = $this->db->get()->result_array();
    
    // Fetch alerts for each shift report using the new relationship
    foreach ($reports as &$report) {
        $report['alerts'] = [];
        
        // Fetch handovers directly using shift_report_id foreign key
        $this->db->select('id, alert_id, description, level, status');
        $this->db->from('tbl_handovers');
        $this->db->where('shift_report_id', $report['id']);
        $this->db->order_by('id', 'ASC');
        
        $alerts = $this->db->get()->result_array();
        
        // Convert level and status IDs to text
        foreach ($alerts as &$alert) {
            // Map level ID to text
            switch($alert['level']) {
                case '1': $alert['level'] = 'Critical'; break;
                case '2': $alert['level'] = 'High'; break;
                case '3': $alert['level'] = 'Standard'; break;
                default: $alert['level'] = 'Unknown'; break;
            }
            
            // Map status ID to text
            switch($alert['status']) {
                case '1': $alert['status'] = 'Open'; break;
                case '2': $alert['status'] = 'Closed'; break;
                default: $alert['status'] = 'Unknown'; break;
            }
        }
        
        $report['alerts'] = $alerts;
    }
    
    return $reports;
}

public function get_all_shift_reports($date = null, $user_id = null, $role = '1')
{
    $this->db->select([
        "sr.id",
        "CONCAT(
            CONCAT(u1.l_name, ', ', u1.f_name, ' ', u1.m_initial, '.'),
            ' & ',
            CONCAT(u2.l_name, ', ', u2.f_name, ' ', u2.m_initial, '.')
        ) AS operators",
        "sr.operator_id_one",
        "sr.operator_id_two",
        "sr.start_time",
        "sr.end_time",
        "sr.shift_period_id",
        "sr.start_date",
        "sr.end_date",
        "sr.summary",
        "tho.critical AS critical",
        "tho.high AS high",
        "tho.standard AS standard",
        "sr.date",
        "sr.status",
        "sr.total_handovers_id",
    ]);
    $this->db->from("tbl_shift_report AS sr");
    $this->db->join("tbl_total_handovers AS tho", "tho.id = sr.total_handovers_id", "left");
    $this->db->join("tbl_users AS u1", "u1.id = sr.operator_id_one", "left");
    $this->db->join("tbl_users AS u2", "u2.id = sr.operator_id_two", "left");

    if ($role === '2') {
        // Supervisor: all submitted reports
        $this->db->where('sr.status', 'submitted');
    } else {
        // Regular user: only their own reports
        if ($user_id) {
            $this->db->group_start();
            $this->db->where('sr.operator_id_one', $user_id);
            $this->db->or_where('sr.operator_id_two', $user_id);
            $this->db->group_end();
        }
    }
    
    // Add date filtering
    if (!empty($date)) {
        if (is_array($date)) {
            $this->db->where_in('sr.date', $date);
        } else {
            $this->db->where('sr.date', $date);
        }
    }
    
    $this->db->order_by('sr.date', 'DESC');
    $reports = $this->db->get()->result_array();
    
    // Fetch alerts for each shift report using the new relationship
    foreach ($reports as &$report) {
        $report['alerts'] = [];
        
        // Fetch handovers directly using shift_report_id foreign key
        $this->db->select('id, alert_id, description, level, status');
        $this->db->from('tbl_handovers');
        $this->db->where('shift_report_id', $report['id']);
        $this->db->order_by('id', 'ASC');
        
        $alerts = $this->db->get()->result_array();
        
        // Convert level and status IDs to text
        foreach ($alerts as &$alert) {
            // Map level ID to text
            switch($alert['level']) {
                case '1': $alert['level'] = 'Critical'; break;
                case '2': $alert['level'] = 'High'; break;
                case '3': $alert['level'] = 'Standard'; break;
                default: $alert['level'] = 'Unknown'; break;
            }
            
            // Map status ID to text
            switch($alert['status']) {
                case '1': $alert['status'] = 'Open'; break;
                case '2': $alert['status'] = 'Closed'; break;
                default: $alert['status'] = 'Unknown'; break;
            }
        }
        
        $report['alerts'] = $alerts;
    }
    
    return $reports;
}
public function update_shift_report($id, $data, $alerts = [])
{
    if (empty($id)) {
        return false;
    }

    $this->db->trans_start();

    // ✅ 1. Update tbl_shift_report
    $report_update = [
        'operator_id_one' => $data['operator_id_one'],
        'operator_id_two' => $data['operator_id_two'],
        'start_time'      => $data['start_time'],
        'end_time'        => $data['end_time'],
        'shift_period_id' => $data['shift_period_id'],
        'start_date'      => $data['start_date'],
        'end_date'        => $data['end_date'],
        'summary'         => $data['summary'],
        'date'            => $data['date'],
        'status'          => isset($data['status']) ? $data['status'] : 'Draft'
    ];

    $this->db->where('id', $id);
    $this->db->update('tbl_shift_report', $report_update);

    // ✅ 2. Get linked total_handovers_id
    $report = $this->db->get_where('tbl_shift_report', ['id' => $id])->row();

    if ($report) {
        // ✅ 3. Update tbl_total_handovers
        $this->db->where('id', $report->total_handovers_id);
        $this->db->update('tbl_total_handovers', [
            'critical' => isset($data['critical']) ? $data['critical'] : 0,
            'high'     => isset($data['high']) ? $data['high'] : 0,
            'standard' => isset($data['standard']) ? $data['standard'] : 0
        ]);

        // ✅ 4. Fetch existing handovers
        $existing = $this->db->get_where('tbl_handovers', ['shift_report_id' => $id])->result_array();
        $existing_ids = array_column($existing, 'id');
        $incoming_ids = [];

        // ✅ 5. Process incoming alerts
        if (!empty($alerts)) {
            foreach ($alerts as $alert) {
                $alertData = [
                    'shift_report_id' => $id,
                    'alert_id'        => isset($alert['alert_id']) ? $alert['alert_id'] : 0,
                    'description'     => isset($alert['description']) ? $alert['description'] : '',
                    'level'           => isset($alert['level']) ? $alert['level'] : '',
                    'status'          => isset($alert['status']) ? $alert['status'] : ''
                ];

                if (!empty($alert['id']) && in_array($alert['id'], $existing_ids)) {
                    // Update existing handover
                    $this->db->where('id', $alert['id']);
                    $this->db->update('tbl_handovers', $alertData);
                    $incoming_ids[] = $alert['id'];
                } else {
                    // Insert new handover
                    $this->db->insert('tbl_handovers', $alertData);
                    $incoming_ids[] = $this->db->insert_id();
                }
            }

            // ✅ 6. Delete only if we got alerts data
            $ids_to_delete = array_diff($existing_ids, $incoming_ids);
            if (!empty($ids_to_delete)) {
                $this->db->where_in('id', $ids_to_delete);
                $this->db->where('shift_report_id', $id);
                $this->db->delete('tbl_handovers');
            }
        }
    }

    $this->db->trans_complete();

    return $this->db->trans_status();
}

public function update_status($id, $data)
{
    $this->db->where('id', $id);
    return $this->db->update('tbl_shift_report', $data);
}

public function get_shift_report($id)
{
    $this->db->select([
        "sr.id",
        "CONCAT(
            CONCAT(u1.l_name, ', ', u1.f_name, ' ', u1.m_initial, '.'),
            ' / ',
            CONCAT(u2.l_name, ', ', u2.f_name, ' ', u2.m_initial, '.')
        ) AS operators",
        "sr.operator_id_one",
        "sr.operator_id_two",
        "sr.start_time",
        "sr.end_time",
        "sr.shift_period_id",
        "sr.date_submitted",
        "sr.start_date",
        "sr.end_date",
        "sr.summary",
        "tho.critical AS critical",
        "tho.high AS high",
        "tho.standard AS standard",
        "sr.date",
        "sr.status",
        "sr.total_handovers_id"
    ]);
    $this->db->from("tbl_shift_report AS sr");
    $this->db->join("tbl_total_handovers AS tho", "tho.id = sr.total_handovers_id", "left");
    $this->db->join("tbl_users AS u1", "u1.id = sr.operator_id_one", "left");
    $this->db->join("tbl_users AS u2", "u2.id = sr.operator_id_two", "left");
    $this->db->where("sr.id", $id);

    $report = $this->db->get()->row_array();

    if (!$report) {
        return null;
    }

    // ✅ Fetch alerts linked to this report
    $this->db->select('id, alert_id, description, level, status');
    $this->db->from('tbl_handovers');
    $this->db->where('shift_report_id', $id);
    $this->db->order_by('id', 'ASC');

    $alerts = $this->db->get()->result_array();

    // Convert level/status IDs to readable text
    foreach ($alerts as &$alert) {
        switch ($alert['level']) {
            case '1': $alert['level'] = 'Critical'; break;
            case '2': $alert['level'] = 'High'; break;
            case '3': $alert['level'] = 'Standard'; break;
            default: $alert['level'] = 'Unknown'; break;
        }

        switch ($alert['status']) {
            case '1': $alert['status'] = 'Open'; break;
            case '2': $alert['status'] = 'Closed'; break;
            default: $alert['status'] = 'Unknown'; break;
        }
    }

    $report['alerts'] = $alerts;

    return $report;
}

public function delete_shift_report($id)
{
    // Step 1: Get total_handovers_id before deleting
    $this->db->select('total_handovers_id');
    $this->db->from('tbl_shift_report');
    $this->db->where('id', $id);
    $report = $this->db->get()->row();

    if (!$report) {
        return false; // not found
    }

    $total_handovers_id = $report->total_handovers_id;

    // Step 2: Delete from tbl_handovers
    $this->db->where('shift_report_id', $id);
    $this->db->delete('tbl_handovers');

    // Step 3: Delete from tbl_total_handovers
    $this->db->where('id', $total_handovers_id);
    $this->db->delete('tbl_total_handovers');

    // Step 4: Delete from tbl_shift_report
    $this->db->where('id', $id);
    return $this->db->delete('tbl_shift_report');
}

       public function fetch_shift_report_date($user_id = null, $role = '1')
        {
            $this->db->select([
                "sr.id",
                "sr.date"
            ]);
            $this->db->from('tbl_shift_report AS sr');
            $this->db->join('tbl_users AS u1', 'u1.id = sr.operator_id_one', 'left');
            $this->db->join('tbl_users AS u2', 'u2.id = sr.operator_id_two', 'left');

            // Role-based filtering
            if ($role === '2') {
                // Supervisor: all submitted reports
                $this->db->where('sr.status', 'submitted');
            } else {
                // Regular user: only their own reports
                if ($user_id) {
                    $this->db->group_start();
                    $this->db->where('sr.operator_id_one', $user_id);
                    $this->db->or_where('sr.operator_id_two', $user_id);
                    $this->db->group_end();
                }
            }

            $this->db->group_by('date'); // distinct dates
            $this->db->order_by('date', 'DESC');

            $query = $this->db->get();
            return $query->result_array(); // Returns array of objects with id & date
        }

}