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

    public function load($html, $filename = 'document.pdf', $download = true, $confidential = true)
    {
        // ✅ Add diagonal CONFIDENTIAL watermark if enabled
        if ($confidential) {
            $this->mpdf->SetWatermarkText('CONFIDENTIAL'); // Text
            $this->mpdf->watermark_font = 'DejaVuSansCondensed'; // Font (use any installed font)
            $this->mpdf->watermarkTextAlpha = 0.1; // Transparency (0-1)
            $this->mpdf->watermarkAngle = 45; // Diagonal
            $this->mpdf->showWatermarkText = true;
        }

        // Write HTML content
        $this->mpdf->WriteHTML($html);

        // Output PDF
        if ($download) {
            $this->mpdf->Output($filename, 'D'); // Download
        } else {
            $this->mpdf->Output($filename, 'I'); // View in browser
        }
    }
}
