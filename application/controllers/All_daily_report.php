<?php
defined('BASEPATH') or exit('No direct script access allowed');

class All_daily_report extends CI_Controller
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
        $html = $this->generate_daily_report([]);
        $this->pdf->load($html, 'shift-endorsement-report.pdf', false); // false = view in browser
    }

public function generate()
{
    $datesParam = $this->input->get('dates');
    $user_id = $this->session->userdata('user_id');
    $role = $this->session->userdata('role_id'); // e.g., '1' = user, '2' = supervisor

    if (empty($datesParam)) {
        show_404();
    }

    $dates = explode(',', $datesParam);

    // ✅ If supervisor, allow all data (don’t filter by user)
    if ($role === '2') {
        $user_id = null;
    }

    $reportData = $this->Daily_report_model->get_all_report_grouped($user_id, $dates);

    if (empty($reportData)) {
        show_error('No reports found for the selected date(s).', 404);
    }

    $html = $this->generate_daily_report($reportData);
    $this->pdf->load($html, 'shift-endorsement-report.pdf', false);
}

    private function generate_daily_report($report)
    {
        $logoPath = base_url('public/logo.png');

        // --- Calculate Month(s) for header ---
        $monthYears = [];
        if (!empty($report)) {
            foreach ($report as $vesselReports) {
                foreach ($vesselReports as $row) {
                    if (!empty($row['date'])) {
                        $monthYears[] = date('F Y', strtotime($row['date']));
                    }
                }
            }
            $monthYears = array_unique($monthYears);
            sort($monthYears);

            $monthYear = (count($monthYears) === 1) ? $monthYears[0] : $monthYears[0] . ' - ' . end($monthYears);
        } else {
            $monthYear = '';
        }

        // --- Start HTML ---
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
           <style>
    /* Default font for body is Poppins */
    body { 
        font-family: "Poppins", sans-serif; 
        font-size: 10pt; 
        margin: 20px; 
    }

    /* Header section uses Times New Roman */
    .header { 
        text-align: left; 
        margin-bottom: 20px; 
        font-family: "Times New Roman", Times, serif; 
    }

    .header * {
        font-family: "Times New Roman", Times, serif;
    }

    .header img { 
        height: 12px; 
    }

    .header-text { 
        font-size: 9pt; 
        line-height: 1.4; 
    }

    /* Title and rest of content use Poppins */
    .title { 
        text-align: center; 
        font-weight: bold; 
        font-size: 12pt; 
        margin: 20px 0;
        font-family: "Poppins", sans-serif;
    }

    .month-section {
        margin-left: 24px; 
        margin-top: 30px; 
        font-size: 12pt;
        font-family: "Poppins", sans-serif;
    }

    span { font-weight: bold; }

    table { 
        width: 90%; 
        border-collapse: collapse; 
        margin: 20px auto;
        font-family: "Poppins", sans-serif;
    }

    th, td { 
        border: 1px solid #000; 
        padding: 5px; 
        text-align: center; 
        vertical-align: middle; 
    }

    th { font-weight: bold; }

    .footer-table {
        font-family: "Poppins", sans-serif;
    }
</style>

        </head>
        <body>
            <div class="header">
    <table style="width:80%; margin:0 auto; border-collapse: collapse; border: none;">
        <tr>
            <td style="width:20%; vertical-align: top; padding:5px; text-align: center; border: none;">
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
                FIFTEEN (15) DAYS MONITORING REPORT AND TRACKING OF ACTIVE COMMERCIAL FISHING VESSEL IN THE REGION VIII
            </div>

            <div class="month-section">
                <strong>Month:</strong> <strong>' . strtoupper(htmlspecialchars($monthYear)) . '</strong>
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
                foreach ($report as $vesselName => $vesselReports) {
                    $rowCount = count($vesselReports);
                    $firstRow = true;

                    foreach ($vesselReports as $row) {
                        $html .= '<tr>';

                        // Vessel Name column with rowspan for the first row
                        if ($firstRow) {
                            $html .= '<td rowspan="' . $rowCount . '">' . $vesselName . '</td>';
                            $html .= '<td rowspan="' . $rowCount . '">' . htmlspecialchars($row['mmsi']) . '</td>';
                    $firstRow = false;       
                        }

                        // Other columns
                        $html .= '
                                <td>' . $row['date'] . '</td>
                                <td>' . $row['latFormatted'] . ' / ' . $row['longFormatted'] . '</td>
                                <td>' . $row['port_of_registration'] . '</td>
                                <td>' . $row['activity'] . '</td>
                                <td>' . $row['remarks'] . '</td>';

                        $html .= '</tr>';
                    }
                }

        // --- Footer / signature ---
        $html .= '
            </table>
            <table class="footer-table" style="width:90%; border-collapse: collapse; margin:30px auto 0 auto; border:none;">
                <tr>
                    <td style="border:none;">
                        <strong>Prepared By:</strong>
                    </td>
                    <td style="border:none;"></td>
                    <td style="border:none;">
                        <strong>Noted By:</strong>
                    </td>
                </tr>
                <tr>
                    <td style="border:none; text-decoration: underline;">
                        <strong>RFMC OPERATORS - RFMC 9 TACLOBAN</strong>
                    </td>
                    <td style="border:none;"></td>
                    <td style="text-align:right; text-decoration: underline; border:none;">
                        <strong>Elmer T. Bautista</strong>
                    </td>
                </tr>
                <tr>
                    <td style="border:none;"></td>
                    <td style="border:none;"></td>
                    <td style="border:none;"></td>
                </tr>
                <tr>
                    <td style="border:none;"></td>
                    <td style="border:none;"></td>
                    <td style="border:none; text-align:right;">
                    <strong>VMS Supervisor</strong>
                    </td>
                </tr>
            </table>

        </body>
        </html>';

        return $html;
    }
}