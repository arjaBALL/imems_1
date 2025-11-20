<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('pdf');
        $this->load->database();
    }

    public function index()
    {
        $html = $this->generate_shift_endorsement_report();
        $this->pdf->load($html, 'shift-endorsement-report.pdf', false); // false = view in browser
    }

public function generate($id = null)
{
    if ($id === null) {
        show_404();
    }

    // Load your model if not already loaded
    $this->load->model('Shift_model');


    $reportData = $this->Shift_model->get_shift_report($id); 

    if (!$reportData) {
        show_error('Report not found.', 404);
    }

    $html = $this->generate_shift_endorsement_report($reportData);
    $this->pdf->load($html, 'shift-endorsement-report-' . $id . '.pdf', false);
}

    private function generate_shift_endorsement_report($report)
    {
        $logoPath = base_url('public/logo.png');
        
        // ✅ Build alerts table rows
        $alertsRows = '';
        if (!empty($report['alerts'])) {
            foreach ($report['alerts'] as $alert) {
                $alertsRows .= '
                    <tr>
                        <td style="width: 20%; text-align:center; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                            <span>' . htmlspecialchars($alert['alert_id']) . '</span>
                        </td>
                        <td colspan="3" style="width: 40%; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                            <span>' . htmlspecialchars($alert['description']) . '</span>
                        </td>
                        <td style="width: 20%; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                            <span>' . htmlspecialchars($alert['level']) . '</span>
                        </td>
                        <td style="width: 20%; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                            <span>' . htmlspecialchars($alert['status']) . '</span>
                        </td>
                    </tr>';
            }
        } else {
            $alertsRows = '
                <tr>
                    <td colspan="6" style="text-align:center; border:1px solid #000; padding:10px;">
                        <span>No alerts found for this report.</span>
                    </td>
                </tr>';
        }

        return '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { 
        font-family: "Poppins", sans-serif; 
        font-size: 10pt; 
        margin: 20px; 
    }
                .header {
                    text-align: center;
                    margin-bottom: 20px;
                }
                .header img {
                    height: 12px;
                }
                .header-text {
                    font-size: 9pt;
                    line-height: 1.4;
                }
                .title {
                    text-align: center;
                    font-weight: bold;
                    font-size: 12pt;
                    margin: 20px 0;
                }
                /* ✅ Make all span text bold */
                span {
                    font-weight: bold;
                }
            </style>
        </head>

        <body>
            <div class="header">
                <table style="width:80%; border-collapse: collapse; margin:0 auto; font-family: times new roman, times, serif;">
                    <tr>
                        <td style="width:20%; vertical-align: top; padding:5px; padding-left:50px;">
                            <img src="' . $logoPath . '" alt="Logo" style="height:130px; width:auto;">
                        </td>
                        <td style="width:70%; vertical-align: top; padding:5px;">
                            <p style="margin:0; font-size:10pt;">Republic of the Philippines</p>
                            <p style="margin:0; font-size:10pt;">Department of Agriculture</p>
                            <p style="margin:0; font-size:11pt; font-weight:bold; color:#0000FF;">BUREAU OF FISHERIES & AQUATIC RESOURCES</p>
                            <p style="margin:0; font-size:10pt;">Regional Office No. 8</p>
                            <p style="margin:0; font-size:8pt;">SDC Building, Brgy. Marasbaras, Tacloban City</p>
                            <p style="margin:0; font-size:8pt;">Telefax : (053)3211732/3253174/3213152</p>
                            <p style="margin:0; font-size:8pt;">Email :
                                <span style="color:#0000FF;">bfar_region8@yahoo.com</span>
                                or
                                <span style="color:#0000FF;"> region8@bfar.da.gov.ph</span>
                            </p>
                            <p style="margin:0; font-size:8pt;">Website: http://region8.bfar.da.gov.ph</p>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="title" style="text-align: center; font-size: 12pt; font-weight: bold; margin-bottom: 20px;">
                Shift Endorsement Report
            </div>

            <div>
                <table style="width:90%; border-collapse: collapse;  margin:0 auto;">
                    <tr>
                        <!-- Column 1: Logo (40%) -->
                    <td colspan="5" style="background-color: lightgrey; vertical-align: top; border:1px solid #000;  padding:5px; height:40px;">
                         <strong>Name: ' . htmlspecialchars($report['operators']) . '</strong> 
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="background-color: lightgrey; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <strong>Date:  ' . htmlspecialchars($report['date_submitted']) . '</strong>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: lightgrey; text-align:center; width: 20%; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Duration of Shift:
                        </span>
                        </td>
                         <td style="background-color: lightgrey; text-align:center; width: 20%; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Start:
                        </span>
                        </td>
                         <td style=" text-align:center; width: 20%; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                         <strong>' . htmlspecialchars($report['start_time']) . '</strong> 
                        </td>
                         <td style="background-color: lightgrey; text-align:center; width: 20%; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        End:
                        </span>
                        </td>
                         <td style=" text-align:center; width: 20%; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        <strong></strong> ' . htmlspecialchars($report['end_time']) . '
                        </span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style=" text-align:center; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">

                        </td>
                    </tr>
                     <tr>
                        <td style="background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px; ">
                        <span>
                        Shift Period
                        (Day/Night)
                        </span>
                        </td>
                         <td style="background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        Start:
                        </span>
                        </td>
                         <td style=" text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        <strong></strong> ' . htmlspecialchars($report['start_date']) . '
                        </span>
                        </td>
                         <td style="background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        End:
                        </span>
                        </td>
                         <td style=" text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        <strong></strong> ' . htmlspecialchars($report['end_date']) . '
                        </span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style=" text-align:center; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">

                        </td>
                    </tr>
                    <tr>
                        <td colspan="1" style="background-color: lightgrey; vertical-align: top;  text-align:center; border:1px solid #000; padding:5px; height:40px;">
                            <span>NFMC/RFMC</span>
                        </td>
                         <td colspan="4" style=" text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                            <span>RFMC 9 - Tacloban City</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="background-color: lightgrey; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">

                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style="background-color: lightgrey; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>Shift Summary:</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="5" style=" vertical-align: top; border:1px solid #000; padding:16px; height:430px;">
                            <strong></strong> ' . htmlspecialchars($report['summary']) . '
                        </td>
                    </tr>             
                </table>

            </div>
                            
             <pagebreak />
                <div style="padding-top:16px;">
       <table style="width:75%; border-collapse: collapse; margin:50px auto 0 auto;">
            <tr>
                <td colspan="6" style="background-color: lightgrey; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                <span>Total Handovers Alert</span>
                </td>
            </tr>
                <tr>
                        <td style="width: 20%; background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Critical
                        </span>
                        </td>
                         <td style="width: 20%;  text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <strong>'. htmlspecialchars($report["critical"]) .'</strong> 
                        </td>
                         <td style="width: 20%; background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        High
                        </span>
                        </td>
                         <td style="width: 20%; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <strong>' . htmlspecialchars($report['high']) . '</strong> 
                        </td>
                         <td style="width: 20%; background-color: lightgrey; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        Standard
                        </span>
                        </td>
                        <td style="width: 20%; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                        <strong>' . htmlspecialchars($report['standard']) . '</strong> 
                        </td>
                    </tr>
                     <tr>
                        <td style="width: 20%; vertical-align: top; background-color: lightgrey; text-align:center; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Alert ID
                        </span>
                        </td>
                         <td colspan="3" style="width: 40%; text-align:center; background-color: lightgrey; vertical-align: top; border:1px solid #000; padding:5px;">
                        <span>
                        Description
                        </span>
                        </td>
                         <td style="width: 20%; vertical-align: top; text-align:center; background-color: lightgrey; border:1px solid #000; padding:5px;">
                        <span>
                        Level
                        </span>
                        </td>
                         <td style="width: 20%; vertical-align: top; text-align:center; background-color: lightgrey; border:1px solid #000; padding:5px;">
                        <span>
                        Status
                        </span>
                        </td>
                    </tr>
                    ' . $alertsRows . '
                     <tr>
                        <td colspan="6" style=" vertical-align: top; border:1px solid #000; padding:5px; height:40px;">

                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="width: 20%; vertical-align: top; background-color: lightgrey; text-align:center; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                            End of Shift Sign Off
                        </span>
                        </td>
                         <td colspan="3" style="width: 40%; vertical-align: top; background-color: lightgrey; text-align:center; text-align:center; border:1px solid #000; padding:5px;">
                        <span>
                            Start of Shift Sign Off
                        </span>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 10%; background-color: lightgrey; vertical-align: top; text-align:center; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Name
                        </span>
                        </td>
                         <td colspan="2" style="width: 20%; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                            <strong>' . htmlspecialchars($report['operators']) . '</strong>  
                        </td>
                         <td style="width: 20%; background-color: lightgrey; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                        <span>
                        Name
                        </span>
                        </td>
                         <td colspan="2" style="width: 20%; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                        
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 20%; background-color: lightgrey; vertical-align: top; text-align:center; border:1px solid #000; padding:5px; height:40px;">
                        <span>
                        Date & Time
                        </span>
                        </td>
                         <td colspan="2" style="width: 20%; text-align:center; vertical-align: top; border:1px solid #000; padding:5px;">
                            <strong>' . htmlspecialchars($report['date']) . '</strong>  <strong> ' . htmlspecialchars($report['end_time']) . '</strong>
                        </td>
                         <td style="width: 20%; vertical-align: top; background-color: lightgrey; text-align:center; border:1px solid #000; padding:5px;">
                        <span>
                        Date & Time
                        </span>
                        </td>
                         <td colspan="2" style="width: 20%; vertical-align: top; text-align:center; border:1px solid #000; padding:5px;">
                         
                        </td>
                    </tr>                   
        </table>
        </div>
        <table style="width:90%; border-collapse: collapse; margin:30px auto 0 auto; text-align:center;">
            <!-- Row 1: Prepared by -->
            <tr>
                <td style="padding:10px; "><strong>Prepared by:</strong></td>
                <td style="padding:10px; "></td>
                <td style="padding:10px; "></td>
                <td style="padding:10px; "></td>
            </tr>

            <!-- Row 2: Signature space -->
            <tr>
                <td style="height:50px; "><strong> ' . htmlspecialchars($report['operators']) . '</strong>  </td>
                <td style="height:50px; "></td>
                <td style="height:50px; "> <strong>Elmer T. Bautista</strong></td>
                <td style="height:50px; "></td>
            </tr>

            <!-- Row 3: Signature lines -->
            <tr>
                <td style=""><hr style="border:0; border-top:1px solid #000; width:80%; margin:auto;"></td>
                <td style=""></td>
                <td style=""><hr style="border:0; border-top:1px solid #000; width:80%; margin:auto;"></td>
                <td style=""></td>
            </tr>

            <!-- Row 4: Labels -->
            <tr>
                <td style=""><strong>VMS Operator(s)</strong></td>
                <td style=""></td>
                <td style=""><strong>VMS Supervisor</strong></td>
                <td style=""></td>
            </tr>
        </table>



        </body>
        </html>
        ';
    }

}