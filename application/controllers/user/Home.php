<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Event_model');
    }

    public function index()
    {
        $data['featured_events'] = $this->Event_model->get_active_events();
       $data['cities'] = $this->db->distinct()
                           ->select('location')
                           ->where('status', 'aktif')
                           ->get('events')
                           ->result();


        $data['page_title'] = 'Beli Tiket Event Terbesar & Terpercaya';

        $this->load->view('user/layout/header', $data);
        $this->load->view('user/layout/navbar');
        $this->load->view('user/home/hero', $data);
        $this->load->view('user/home/search_filter', $data);
        $this->load->view('user/home/featured_events', $data);
        $this->load->view('user/home/trust_badges');
        $this->load->view('user/layout/footer');
    }
}
