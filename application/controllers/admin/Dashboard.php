<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        // Proteksi admin
        if (!$this->session->userdata('admin')) {
            redirect('admin/login');
        }

        // Load model
        $this->load->model([
            'Event_model',
            'Order_model',
            'Payment_model'
        ]);
    }

    /**
     * Get user from Firebase session
     */
    private function get_user_data()
    {
        return [
            'user_id' => $this->session->userdata('user_id'),
            'name'    => $this->session->userdata('name'),
            'email'   => $this->session->userdata('email'),
            'avatar'  => $this->session->userdata('avatar'),
        ];
    }


     private function get_admin_data()
    {
        return $this->session->userdata('admin');
    }
    
    /**
     * Dashboard utama admin
     */
    public function index()
    {
       $data = [
        'title' => 'Dashboard Admin',
        'user'  => $this->get_user_data(),
        'active' => 'dashboard',

        'total_event'     => $this->Event_model->count_all(),
        'total_order'     => $this->Order_model->count_all(),
        'total_paid'      => $this->Order_model->sum_paid(),
        'payment_pending' => $this->Payment_model->count_pending()
    ];

        // Chart pendapatan 7 hari terakhir
        $chart = $this->Order_model->revenue_last_7_days();

        $dates  = [];
        $totals = [];

        foreach ($chart as $row) {
            $dates[]  = date('d M', strtotime($row->date));
            $totals[] = (int) $row->total;
        }

        $data['chart_dates']  = json_encode($dates);
        $data['chart_totals'] = json_encode($totals);

        // Load view
        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/layout/navbar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer');
    }

    /**
     * Profile admin
     */
    public function profile()
    {
        $data = [
            'title'  => 'Profile Admin',
            'user'   => $this->get_user_data(),
            'active' => 'profile'
        ];

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/layout/navbar', $data);
        $this->load->view('admin/profile/index', $data);
        $this->load->view('admin/layout/footer');
    }

    /**
     * Settings admin (placeholder aman)
     */
    public function settings()
    {
        $data = [
            'title'  => 'Settings Admin',
            'user'   => $this->get_user_data(),
            'active' => 'settings'
        ];

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/layout/navbar', $data);
        $this->load->view('admin/settings/index', $data);
        $this->load->view('admin/layout/footer');
    }
}
