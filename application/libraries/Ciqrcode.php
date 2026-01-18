<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ciqrcode {
    public function __construct()
    {
        include_once APPPATH.'third_party/ciqrcode/qrlib.php';
    }
}
