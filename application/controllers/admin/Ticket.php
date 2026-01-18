<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ticket extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->model([
            'Ticket_model',
            'Event_model'
        ]);

        $this->load->library([
            'form_validation',
            'session'
        ]);
    }

    /* =========================
        QR CODE
    ========================= */
    public function qrcode($code)
    {
        $this->load->library('ciqrcode');

        QRcode::png(
            $code,
            false,
            QR_ECLEVEL_H,
            6
        );
    }

    /* =========================
        LIST TICKET
    ========================= */
    public function index()
    {
        $data['title']   = 'Data Tiket';
        $data['tickets'] = $this->Ticket_model->get_all_with_event();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/ticket/index', $data);
        $this->load->view('admin/layout/footer');
    }

    /* =========================
        CREATE FORM
    ========================= */
    public function create()
    {
        $data['title']  = 'Tambah Tiket';
        $data['events'] = $this->Event_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/ticket/create', $data);
        $this->load->view('admin/layout/footer');
    }

    /* =========================
        STORE
    ========================= */
    public function store()
    {
        $this->form_validation->set_rules('event_id', 'Event', 'required');
        $this->form_validation->set_rules('name', 'Nama Tiket', 'required');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->create();
            return;
        }

        $stock = (int)$this->input->post('stock');

        $data = [
            'event_id' => $this->input->post('event_id'),
            'name'     => $this->input->post('name'),
            'price'    => $this->input->post('price'),
            'stock'    => $stock,
            
        ];

        $this->Ticket_model->insert($data);

        $this->session->set_flashdata('success', 'Tiket berhasil ditambahkan');
        redirect('admin/ticket');
    }

    /* =========================
        VIEW TICKET (USER)
    ========================= */
    public function view($code)
    {
        $order = $this->db->get_where('orders', [
            'ticket_code' => $code,
            'status'      => 'paid'
        ])->row();

        if (!$order) show_404();

        $data['order'] = $order;
        $this->load->view('ticket/view', $data);
    }

    /* =========================
        EDIT FORM
    ========================= */
    public function edit($id)
    {
        $ticket = $this->Ticket_model->get_by_id($id);
        if (!$ticket) show_404();

        $data = [
            'title'  => 'Edit Tiket',
            'ticket' => $ticket,
            'events' => $this->Event_model->get_all()
        ];

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/ticket/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    /* =========================
        UPDATE
    ========================= */
    public function update($id)
    {
        $ticket = $this->Ticket_model->get_by_id($id);
        if (!$ticket) show_404();

        $this->form_validation->set_rules('event_id', 'Event', 'required');
        $this->form_validation->set_rules('name', 'Nama Tiket', 'required');
        $this->form_validation->set_rules('price', 'Harga', 'required|numeric');
        $this->form_validation->set_rules('stock', 'Stok', 'required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $stock = (int)$this->input->post('stock');

        $data = [
            'event_id' => $this->input->post('event_id'),
            'name'     => $this->input->post('name'),
            'price'    => $this->input->post('price'),
            'stock'    => $stock,
            
        ];

        $this->Ticket_model->update($id, $data);

        $this->session->set_flashdata('success', 'Tiket berhasil diperbarui');
        redirect('admin/ticket');
    }

    /* =========================
        DELETE
    ========================= */
    public function delete($id)
    {
        $ticket = $this->Ticket_model->get_by_id($id);
        if (!$ticket) show_404();

        $this->Ticket_model->delete($id);

        $this->session->set_flashdata('success', 'Tiket berhasil dihapus');
        redirect('admin/ticket');
    }
}
