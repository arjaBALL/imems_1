<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daily_report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('pdf');
        $this->load->database();
        $this->load->model('Daily_report_model');

    }

    public function index()
    {
        $html = $this->generate_daily_report();
        $this->pdf->load($html, 'shift-endorsement-report.pdf', false); // false = view in browser
    }

public function generate()
    {
        $datesParam = $this->input->get('dates');

        if (empty($datesParam)) {
            show_404();
        }

        $dates = explode(',', $datesParam);

        $reportData = $this->Daily_report_model->get_all_submitted_report($dates);

        if (empty($reportData)) {
            show_error('No reports found for the selected date(s).', 404);
        }

        $html = $this->generate_daily_report($reportData);
        $this->pdf->load($html, 'shift-endorsement-report.pdf', false);
    }

  private function generate_daily_report($report)
{
    $logoPath = base_url('public/logo.png');

    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body {
                  font-family: "Poppins", sans-serif; 
                font-size: 10pt;
                margin: 20px;
            }
            .header { text-align: left; margin-bottom: 20px; }
            .header img { height: 12px; }
            .header-text { font-size: 9pt; line-height: 1.4; }
            .title { text-align: center; font-weight: bold; font-size: 12pt; margin: 20px 0; }
            span { font-weight: bold; }
            table { width: 90%; border-collapse: collapse; margin: 20px auto; }
            th, td { border: 1px solid #000; padding: 5px; text-align: center; vertical-align: middle; }
            th { font-weight: bold; }
        </style>
    </head>
    <body>
        <div class="header">
            <table style="width:80%; margin:0 auto; border-collapse: collapse; border: none; font-family: times new roman, times, serif;">
                <tr>
                    <td style="width:20%; vertical-align: top; padding:5px; padding-left:0px; text-align: center; border: none;">
                        <img src="' . $logoPath . '" alt="Logo" style="height:140px; width:auto;">
                    </td>
                    <td style="width:70%; vertical-align: top; padding:5px; text-align: left; border: none;">
                        <p style="margin:0; font-size:10pt;">Republic of the Philippines</p>
                        <p style="margin:0; font-size:10pt;">Department of Agriculture</p>
                        <p style="margin:0; font-size:11pt; font-weight:bold; color:#0000FF;">BUREAU OF FISHERIES & AQUATIC RESOURCES</p>
                        <p style="margin:0; font-size:14pt; font-weight:bold;">Regional Fisheries Monitoring Center</p>
                        <p style="margin:0; font-size:9pt;">BFAR8 Compound, Maharlika Highway</p>
                        <p style="margin:0; font-size:10pt;">Brgy. Diit/99 Tacloban City</p>
                        <p style="margin:0; font-size:8pt;">Email: <span style="color:#0000FF;">rfmc8@bfar.da.gov.ph</span></p>                        
                    </td>
                </tr>
            </table>
        </div>


        <div class="title">
            DAILY MONITORING REPORT AND TRACKING OF ACTIVE COMMERCIAL FISHING VESSEL IN THE REGION VIII
        </div>

        <table>
            <tr>
                <th>Vessel Name</th>
                <th>MMSI/ID</th>
                <th>Date</th>
                <th>Location/Coordinates</th>
                <th>Address/Port of Registration</th>
                <th>Status/Activity</th>
                <th>Remarks</th>
            </tr>';
     foreach ($report as $row) {
    $html .= '<tr>';
    $html .= '<td>' . $row['vesselName'] . '</td>';
    $html .= '<td>' . htmlspecialchars($row['mmsi']) . '</td>';
    $html .= '<td>' . $row['date'] . '</td>';
    $html .= '<td>' . $row['latFormatted'] . ' / ' . $row['longFormatted'] . '</td>';
    $html .= '<td>' . $row['port_of_registration'] . '</td>';
    $html .= '<td>' . $row['activity'] . '</td>';
    $html .= '<td>' . $row['remarks'] . '</td>';
    $html .= '</tr>';
}

    // Add signature/footer table
    $html .= '
        </table>
        <table style="width:90%; border-collapse: collapse; margin:30px auto 0 auto; border:none;">
    <tr>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
    </tr>
    <tr>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
        <td style="text-align:right; text-decoration: underline; border:none;">Elmer T. Bautista</td>
    </tr>
    <tr>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
    </tr>
    <tr>
        <td style="border:none;"></td>
        <td style="border:none;"></td>
        <td style="border:none; text-align:right;">VMS Supervisor</td>
    </tr>
</table>

    </body>
    </html>';

    return $html;
}


}