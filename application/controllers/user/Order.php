<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order extends CI_Controller {

    public function __construct()
    {
        parent::__construct();


        $this->load->model([
            'Event_model',
            'Order_model',
            'Ticket_model',
            'Payment_model'
        ]);
    }


    public function index()
{
    $data['title'] = 'Riwayat Transaksi';

    $user_id = $this->ion_auth->user()->row()->id;
    $data['orders'] = $this->Order_model->get_by_orang($user_id);

    $this->load->view('user/layout/header', $data);
    $this->load->view('user/order/index', $data);
    $this->load->view('user/layout/footer');
}


    /* =========================
        CHECKOUT
    ========================= */
    public function checkout()
    {
        $tickets = $this->input->post('tickets');

        if (!$tickets) {
            redirect('/');
        }

        $total = 0;
        $items = [];

        $this->db->trans_start();

        // 1️⃣ create order
        $order_id = $this->Order_model->create_order([
            'user_id'     => $this->ion_auth->user()->row()->id,
            'order_code'  => 'ORD' . time(),
            'total_price' => 0,
            'status'      => 'pending'
        ]);

        foreach ($tickets as $ticket_id => $qty) {

            if ($qty < 1) continue;

            $ticket = $this->Ticket_model->get_by_id($ticket_id);

            if (!$ticket || $qty > $ticket->stock) {
                $this->db->trans_rollback();
                show_error('Stok tiket tidak mencukupi');
            }

            $items[] = [
                'order_id'  => $order_id,
                'ticket_id' => $ticket_id,
                'qty'       => $qty,
                'price'     => $ticket->price
            ];

            $total += $ticket->price * $qty;

            // kurangi stok tiket
            $this->Ticket_model->reduce_stock($ticket_id, $qty);
        }

        // 2️⃣ simpan order items
        $this->Order_model->insert_items($items);

        // 3️⃣ update total order
        $this->db->where('id', $order_id)
                 ->update('orders', ['total_price' => $total]);

        $this->db->trans_complete();

        redirect('user/order/detail/' . $order_id);
    }

	    /* =========================
	    DETAIL ORDER
	========================= */
	public function detail($order_id)
{
    $data['title'] = 'Detail Pesanan';
   $data['order'] = $this->Order_model->get_by_id_user(
    $order_id,
    $this->ion_auth->user()->row()->id
);


    if (!$data['order']) {
        show_404();
    }

    $data['payment'] = $this->Payment_model->get_by_order($order_id);
$data['active'] = 'order'; // sesuai menu
    $this->load->view('user/layout/header', $data);
     $this->load->view('user/layout/navbar', $data);
    $this->load->view('user/order/detail', $data);
    $this->load->view('user/layout/footer');
}


}
