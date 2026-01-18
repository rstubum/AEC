<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek login admin di sini jika perlu
        $this->load->model([
            'Payment_model',
            'Order_model',
            'Ticket_model' // Tambahkan ini agar reject stok tidak error
        ]);
    }

    public function index()
    {
        $data['title']    = 'Verifikasi Pembayaran';
        // PERBAIKAN: Hapus baris get_all() agar data join tidak tertimpa
        $data['payments'] = $this->Payment_model->get_all_with_order();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/payment/index', $data);
        $this->load->view('admin/layout/footer');
    }

    public function detail($id)
    {
        $data['title']   = 'Detail Pembayaran';
        $data['payment'] = $this->Payment_model->get_detail($id);

        if (!$data['payment']) {
            show_404();
        }

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/payment/detail', $data);
        $this->load->view('admin/layout/footer');
    }

    public function approve($id)
    {
        $payment = $this->Payment_model->get_by_id($id);
        if (!$payment) { show_404(); }

        $this->db->trans_start();
            // update payment
            $this->Payment_model->update($id, ['status' => 'approved']);
            // update order
            $this->Order_model->update($payment->order_id, ['status' => 'paid']);
        $this->db->trans_complete();

        $this->session->set_flashdata('success', 'Pembayaran berhasil dikonfirmasi.');
        redirect('admin/payment');
    }

    public function reject($payment_id)
    {
        $payment = $this->Payment_model->get_by_id($payment_id);
        if (!$payment) { show_404(); }

        $items = $this->Order_model->get_items($payment->order_id);

        $this->db->trans_start();
            // 1. update payment
            $this->Payment_model->update($payment_id, ['status' => 'rejected']);
            // 2. update order
            $this->Order_model->update($payment->order_id, ['status' => 'cancel']);
            // 3. kembalikan stok
            foreach ($items as $item) {
                $this->Ticket_model->increase_stock($item->ticket_id, $item->qty);
            }
        $this->db->trans_complete();

        $this->session->set_flashdata('info', 'Pembayaran ditolak dan stok dikembalikan.');
        redirect('admin/payment');
    }
}