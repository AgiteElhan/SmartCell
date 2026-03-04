<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// LOAD AUTOLOADER PHPSPREADSHEET
require_once APPPATH . 'third_party/PhpSpreadsheet/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Excel {

    public function spreadsheet()
    {
        return new Spreadsheet();
    }

    public function writer($spreadsheet)
    {
        return new Xlsx($spreadsheet);
    }
}
