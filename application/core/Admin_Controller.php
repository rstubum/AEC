<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_Controller extends CI_Controller
{
    protected $user;

    public function __construct()
    {
        parent::__construct();

        $user = $this->session->userdata('firebase_user');

        if (!$user || empty($user['logged_in'])) {
            redirect('auth/login/admin');
        }

        // Ubah ke OBJECT biar konsisten
        $this->user = (object) $user;
    }
}
