<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pdf
{
    public $mpdf;

    public function __construct($params = [])
    {
        // ✅ Load Composer autoloader from project root
        require_once FCPATH . 'vendor/autoload.php';

        // ✅ Create mPDF instance
        $this->mpdf = new \Mpdf\Mpdf([
            'format' => 'A4',
            'margin_left' => 10,
            'margin_right' => 10,
            'margin_top' => 10,
            'margin_bottom' => 20,
        ]);
    }

    public function load($html, $filename = 'document.pdf', $download = true)
    {
        $this->mpdf->WriteHTML($html);

        if ($download) {
            $this->mpdf->Output($filename, 'D'); // Download
        } else {
            $this->mpdf->Output($filename, 'I'); // View in browser
        }
    }
}
