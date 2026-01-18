<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct()
    {
        parent::__construct();


        $this->load->model([
            'Order_model',
            'Ticket_model'
        ]);
    }

   public function upload($order_id)
{
    $data['order'] = $this->Order_model->get_by_id($order_id);

    if (!$data['order']) show_404();

    $this->load->view('user/layout/header', $data);
    $this->load->view('user/payment/upload', $data);
    $this->load->view('user/layout/footer');
}

public function store()
{
    if (!$this->ion_auth->logged_in()) {
        redirect('auth/login');
    }

    $order_id = $this->input->post('order_id');

    $upload_path = FCPATH . 'uploads/payments/';

    // DEBUG PENTING
    if (!is_dir($upload_path)) {
        show_error('Folder upload tidak ditemukan: ' . $upload_path);
    }

    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('proof')) {
        show_error($this->upload->display_errors());
    }

    $file = $this->upload->data();

    $this->load->model('Payment_model');
    $this->Payment_model->insert([
        'order_id' => $order_id,
        'proof'    => $file['file_name'],
        'status'   => 'waiting'
    ]);

    redirect('user/order/detail/'.$order_id);
}



}
