<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Daily_report_model extends CI_Model
{
        public function totalReports()
    {
        $count = $this->db->count_all('tbl_daily_report');
        return $count;
    }
        public function insert_daily_report($data) {
            $this->db->insert('tbl_daily_report', $data);
            return $this->db->insert_id();
        }

        public function get_daily_report()
        {
            $this->db->distinct();
            $this->db->select('port_of_registration');
            $query = $this->db->get('tbl_daily_report');
            return array_column($query->result_array(), 'port_of_registration');
        }

        public function get_all_report()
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
                    "v.vesselName",
                    "a.activity",
                    "a.id AS activity_id"
                ]);
                $this->db->from('tbl_daily_report AS dr');
                $this->db->join('tbl_fishing_vessels AS v', 'v.vesselID = dr.vessel_id', 'left');
                $this->db->join('tbl_activity AS a', 'a.id = dr.activity_id', 'left');

                $results = $this->db->get()->result_array();

               foreach ($results as &$row) {
        if (!empty($row['latitude'])) {
            list($deg, $min, $sec) = explode(' ', $row['latitude']);
            $row['latDegrees'] = $deg;
            $row['latMinutes'] = $min;
            $row['latSeconds'] = $sec;
            $row['latFormatted'] = "{$deg}° {$min}′ {$sec}″";  // formatted string
        } else {
            $row['latFormatted'] = '';
        }

        if (!empty($row['longitude'])) {
            list($deg, $min, $sec) = explode(' ', $row['longitude']);
            $row['longDegrees'] = $deg;
            $row['longMinutes'] = $min;
            $row['longSeconds'] = $sec;
            $row['longFormatted'] = "{$deg}° {$min}′ {$sec}″"; // formatted string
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


}