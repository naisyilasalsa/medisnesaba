<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Excel {
    public function __construct() {
        require_once FCPATH . 'assets/vendor/autoload.php';

    }

    public function load($file_path) {
        return IOFactory::load($file_path);
    }
}
?>
