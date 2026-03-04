<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf {

    public function __construct()
    {
        // Load Composer autoload
        require_once FCPATH . 'vendor/autoload.php';
    }

    public function generate($html, $filename='document', $paper='A4', $orientation='portrait')
    {
        // Gunakan full namespace
        $dompdf = new \Dompdf\Dompdf();

        $dompdf->loadHtml($html);
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        // Stream PDF ke browser, tanpa download langsung
        $dompdf->stream($filename.".pdf", array("Attachment" => false));
    }
}
