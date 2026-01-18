<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Checkout extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user')) {
            redirect('auth');
        }

        $this->load->library('Midtrans_lib'); // Pastikan library ini sudah benar
        $this->load->model(['Ticket_model', 'Order_model']);
        $this->load->helper('string');
    }

    /**
     * STEP 1: Proses Buat Order
     * User klik beli -> Stok dikurangi -> Simpan DB -> Redirect ke halaman bayar
     */
    public function buy($ticket_id)
    {
        $ticket = $this->Ticket_model->get_by_id($ticket_id);
        if (!$ticket || $ticket->stock <= 0) {
            show_error('Tiket tidak tersedia atau stok habis');
        }

        $user = $this->session->userdata('user');
        $order_code = 'ORD-' . strtoupper(random_string('alnum', 8));

        // 1. Simpan Order ke Database
        $order_id = $this->Order_model->create_order([
            'user_id'     => $user['id'],
            'order_code'  => $order_code,
            'total_price' => $ticket->price,
            'status'      => 'pending',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        // 2. Simpan Item Order
        $this->Order_model->insert_items([[
            'order_id'    => $order_id,
            'ticket_id'   => $ticket->id,
            'qty'         => 1,
            'price'       => $ticket->price,
            'is_redeemed' => 0
        ]]);

        // 3. Kurangi Stok
        $this->Ticket_model->reduce_stock($ticket->id, 1);

        // 4. ARAHKAN KE HALAMAN PEMBAYARAN
        redirect('checkout/payment/' . $order_id);
    }

    /**
     * STEP 2: Halaman Pembayaran (Menampilkan Tombol Midtrans)
     * Inilah fungsi yang sebelumnya hilang (Penyebab 404)
     */
    public function payment($order_id)
    {
        // Ambil data order dari DB
        $order = $this->Order_model->get_by_id($order_id); // Pastikan method ini ada di model
        if (!$order) {
            show_404();
        }

        // Siapkan parameter untuk Midtrans
        $params = array(
            'transaction_details' => array(
                'order_id' => $order->order_code, // Gunakan kode unik
                'gross_amount' => (int)$order->total_price,
            ),
            'customer_details' => array(
                'first_name' => $this->session->userdata('user')['name'] ?? 'Customer',
                'email'      => $this->session->userdata('user')['email'] ?? 'test@mail.com',
            ),
        );

        // Generate Snap Token menggunakan Library Anda
        try {
            $data['snapToken'] = $this->midtrans_lib->getSnapToken($params);
            $data['order']     = $order;
            
            // Masukkan Client Key Anda di sini
            $data['clientKey'] = 'SB-Mid-client-xxxxxxxxxxxx'; 

            $this->load->view('checkout_view', $data);
        } catch (Exception $e) {
            echo "Error Midtrans: " . $e->getMessage();
        }
    }

    /**
     * Alias for older/other callers using `/checkout/pay/{id}`
     */
    public function pay($order_id)
    {
        return $this->payment($order_id);
    }

    public function finish()
    {
        $this->session->set_flashdata('success', 'Pembayaran sedang diproses.');
        redirect('user/orders');
    }
}