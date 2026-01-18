<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Report extends CI_Controller {

    public function __construct()
    {
        parent::__construct();



        $this->load->model('Report_model');
        $this->load->model('Order_model'); // ✅ WAJIB
        $this->load->library('pdf');

    }

    public function index()
    {
        $data['title'] = 'Laporan Transaksi';

        $start = $this->input->get('start');
        $end   = $this->input->get('end');

        $data['reports'] = $this->Report_model->get($start, $end);

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/report/index', $data);
        $this->load->view('admin/layout/footer');
    }

 public function pdf()
{
    $data['orders'] = $this->Order_model->get_all();

    $html = $this->load->view('admin/report/pdf', $data, true);

    $this->pdf->loadHtml($html);
    $this->pdf->setPaper('A4', 'portrait');
    $this->pdf->render();
    $this->pdf->stream("laporan_order.pdf", ["Attachment" => true]);
}



}
