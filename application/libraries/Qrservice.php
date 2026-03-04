<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qrservice {

    public function __construct()
    {
        if (!class_exists('QRcode')) {
            require_once APPPATH.'third_party/phpqrcode/phpqrcode.php';
        }
    }

    public function generate($data, $filename, $size = 6)
    {
        QRcode::png($data, $filename, QR_ECLEVEL_L, $size, 2);
    }
}
