<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Daily_report_model extends CI_Model
{
public function totalReports()
{
    $user_id = $this->session->userdata('user_id');
    $role = $this->session->userdata('role_id');

    $this->db->select('COUNT(DISTINCT dr.id) AS total');
    $this->db->from('tbl_daily_report dr');
    $this->db->join("tbl_users u", "u.id = dr.user_id", "left");
    $this->db->join("tbl_role r", "r.id = u.role_id", "left");
    $this->db->where('dr.status', 'submitted');

    if (in_array($role, [1])) {
        $this->db->where('dr.user_id', $user_id);
    } else {
        $this->db->where_in('r.role', ['User', 'Operator']);
    }

    $query = $this->db->get();
    return $query->row()->total;
}


        public function insert_daily_report($data) {
            $this->db->insert('tbl_daily_report', $data);
            return $this->db->insert_id();
        }

        public function update_status($id, $data)
            {
                $this->db->where('id', $id);
                return $this->db->update('tbl_daily_report', $data);
            }

        public function submit_all_reports($ids) {
            if (!empty($ids)) {
                $data = [
                    'status' => "submitted",
                    'date_submitted' => date('Y-m-d H:i:s') // current timestamp
                ];

                $this->db->where_in('id', $ids);
                $this->db->update('tbl_daily_report', $data);

                return $this->db->affected_rows(); // number of rows updated
            }
            return 0;
}


        public function get_daily_report()
        {
            $this->db->distinct();
            $this->db->select('port_of_registration');
            $query = $this->db->get('tbl_daily_report');
            return array_column($query->result_array(), 'port_of_registration');
        }

        public function get_all_report($user_id = null , $date = null, $role = '1')
        {
            $this->db->select([
                "dr.id AS id",
                "dr.vessel_id",
                "dr.mmsi",
                "dr.latitude",
                "dr.longitude",
                "dr.port_of_registration",
                "dr.remarks",
                "dr.date",
                "dr.status",
                "dr.date_submitted",
                "v.vesselName",
                "a.activity",
                "a.id AS activity_id"
            ]);
            $this->db->from('tbl_daily_report AS dr');
            $this->db->join('tbl_fishing_vessels AS v', 'v.vesselID = dr.vessel_id', 'left');
            $this->db->join('tbl_activity AS a', 'a.id = dr.activity_id', 'left');
            $this->db->join('tbl_users AS u', 'u.id = dr.user_id', 'left');
             if ($role === '2') {
                $this->db->where('dr.status', 'submitted');
            } else {
                if ($user_id) {
                    $this->db->where('dr.user_id', $user_id);
                }
            }

            // ✅ Filter by date if provided
            if (!empty($date)) {
            $this->db->where('DATE(dr.date)', $date);
            }

            $results = $this->db->get()->result_array();

            // Format coordinates
            foreach ($results as &$row) {
                if (!empty($row['latitude'])) {
                    list($deg, $min, $sec) = explode(' ', $row['latitude']);
                    $row['latDegrees'] = $deg;
                    $row['latMinutes'] = $min;
                    $row['latSeconds'] = $sec;
                    $row['latFormatted'] = "{$deg}° {$min}′ {$sec}″";
                } else {
                    $row['latFormatted'] = '';
                }

                if (!empty($row['longitude'])) {
                    list($deg, $min, $sec) = explode(' ', $row['longitude']);
                    $row['longDegrees'] = $deg;
                    $row['longMinutes'] = $min;
                    $row['longSeconds'] = $sec;
                    $row['longFormatted'] = "{$deg}° {$min}′ {$sec}″";
                } else {
                    $row['longFormatted'] = '';
                }
            }

            return $results;
        }


        public function update_report($id, $data)
            {
                $this->db->where('id', $id);
                return $this->db->update('tbl_daily_report', $data);
            }
        public function delete_report($id)
            {
                return $this->db->where('id', $id)->delete('tbl_daily_report');
            }

            public function get_all_report_grouped($user_id, $dates = [])
        {
            $this->db->select([
                "dr.id AS id",
                "dr.vessel_id",
                "dr.mmsi",
                "dr.latitude",
                "dr.longitude",
                "dr.port_of_registration",
                "dr.remarks",
                "dr.date",
                "DATE_FORMAT(dr.date, '%M %Y') AS month_year",
                "v.vesselName",
                "a.activity",
                "a.id AS activity_id"
            ]);
            $this->db->from('tbl_daily_report AS dr');
            $this->db->join('tbl_fishing_vessels AS v', 'v.vesselID = dr.vessel_id', 'left');
            $this->db->join('tbl_activity AS a', 'a.id = dr.activity_id', 'left');
            $this->db->where('dr.user_id', $user_id);
            $this->db->order_by('date', 'DESC');

            if (!empty($dates)) {
                $this->db->where_in('dr.date', $dates); // ✅ filter by selected dates
            }

            $this->db->order_by('v.vesselName', 'ASC');

            $results = $this->db->get()->result_array();

            // Format latitude/longitude
            foreach ($results as &$row) {
                if (!empty($row['latitude'])) {
                    list($deg, $min, $sec) = explode(' ', $row['latitude']);
                    $row['latFormatted'] = "{$deg}° {$min}′ {$sec}″";
                } else {
                    $row['latFormatted'] = '';
                }

                if (!empty($row['longitude'])) {
                    list($deg, $min, $sec) = explode(' ', $row['longitude']);
                    $row['longFormatted'] = "{$deg}° {$min}′ {$sec}″";
                } else {
                    $row['longFormatted'] = '';
                }
            }

            // Group by vesselName
            $grouped = [];
            foreach ($results as $row) {
                $grouped[$row['vesselName']][] = $row;
            }

            return $grouped;
        }

       public function fetch_daily_report_date($user_id = null, $role = '1')
        {
            $this->db->select([
                "dr.id",
                "dr.date"
            ]);
            $this->db->from('tbl_daily_report AS dr');
            $this->db->join('tbl_users AS u', 'u.id = dr.user_id', 'left');

            // Role-based filtering
            if ($role === '2') {
                // Supervisor: all submitted reports
                $this->db->where('dr.status', 'submitted');
            } else {
                // Regular user: only their own reports
                if ($user_id) {
                    $this->db->where('dr.user_id', $user_id);
                }
            }

            $this->db->group_by('date'); // distinct dates
            $this->db->order_by('date', 'DESC');

            $query = $this->db->get();
            return $query->result_array(); // Returns array of objects with id & date
        }


        public function get_all_submitted_report($date = null)
    {
        $this->db->select([
            "dr.id AS id",
            "dr.vessel_id",
            "dr.mmsi",
            "dr.latitude",
            "dr.longitude",
            "dr.port_of_registration",
            "dr.remarks",
            "dr.date",
            "dr.status",
            "dr.date_submitted",
            "v.vesselName",
            "a.activity",
            "a.id AS activity_id"
        ]);
        $this->db->from('tbl_daily_report AS dr');
        $this->db->join('tbl_fishing_vessels AS v', 'v.vesselID = dr.vessel_id', 'left');
        $this->db->join('tbl_activity AS a', 'a.id = dr.activity_id', 'left');
        $this->db->where('dr.status', 'submitted');

        // ✅ Handle single or multiple dates
        if (!empty($date)) {
            if (is_array($date)) {
                $this->db->where_in('dr.date', $date);
            } else {
                $this->db->where('dr.date', $date);
            }
        }

        $results = $this->db->get()->result_array();

        // Format coordinates
        foreach ($results as &$row) {
            if (!empty($row['latitude'])) {
                list($deg, $min, $sec) = explode(' ', $row['latitude']);
                $row['latFormatted'] = "{$deg}° {$min}′ {$sec}″";
            } else {
                $row['latFormatted'] = '';
            }

            if (!empty($row['longitude'])) {
                list($deg, $min, $sec) = explode(' ', $row['longitude']);
                $row['longFormatted'] = "{$deg}° {$min}′ {$sec}″";
            } else {
                $row['longFormatted'] = '';
            }
        }

        return $results;
    }


        public function submit_reports($report_ids = []) {
        if(empty($report_ids)) return false;

        $this->db->where_in('id', $report_ids);
        return $this->db->update('tbl_daily_report', ['status' => 'submitted']);
    }

    public function get_all_user_submitted_report($user_id = null)
{
    $this->db->select([
        "dr.id AS id",
        "dr.vessel_id",
        "dr.mmsi",
        "dr.latitude",
        "dr.longitude",
        "dr.port_of_registration",
        "dr.remarks",
        "dr.date",
        "dr.status",
        "dr.date_submitted",
        "v.vesselName",
        "a.activity",
        "a.id AS activity_id"
    ]);
    $this->db->from('tbl_daily_report AS dr');
    $this->db->join('tbl_fishing_vessels AS v', 'v.vesselID = dr.vessel_id', 'left');
    $this->db->join('tbl_activity AS a', 'a.id = dr.activity_id', 'left');
    $this->db->where('dr.status', 'submitted');

    // ✅ Fetch only this user’s reports
    if (!empty($user_id)) {
        $this->db->where('dr.user_id', $user_id);
    }

    $results = $this->db->get()->result_array();

    // Format coordinates
    foreach ($results as &$row) {
        if (!empty($row['latitude'])) {
            list($deg, $min, $sec) = explode(' ', $row['latitude']);
            $row['latFormatted'] = "{$deg}° {$min}′ {$sec}″";
        } else {
            $row['latFormatted'] = '';
        }

        if (!empty($row['longitude'])) {
            list($deg, $min, $sec) = explode(' ', $row['longitude']);
            $row['longFormatted'] = "{$deg}° {$min}′ {$sec}″";
        } else {
            $row['longFormatted'] = '';
        }
    }

    return $results;
}



}