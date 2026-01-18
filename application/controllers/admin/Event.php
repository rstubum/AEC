<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Event extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();


        $this->load->model([
            'Event_model',
            'Category_model'
        ]);
    }

    /* =========================
        LIST EVENT
    ========================= */
    public function index()
    {
        $data['title']  = 'Data Event';
        $data['events'] = $this->Event_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/event/index', $data);
        $this->load->view('admin/layout/footer');
    }

    /* =========================
        CREATE EVENT
    ========================= */
    public function create()
    {
        $data['title']      = 'Tambah Event';
        $data['categories'] = $this->Category_model->get_all();

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/event/create', $data);
        $this->load->view('admin/layout/footer');
    }

    public function store()
    {
        // Load form validation library
        $this->load->library('form_validation');

        // Set validation rules
        $this->form_validation->set_rules('category_id', 'Kategori', 'required');
        $this->form_validation->set_rules('title', 'Judul Event', 'required|min_length[3]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'required');
        $this->form_validation->set_rules('location', 'Lokasi', 'required');
        $this->form_validation->set_rules('event_date', 'Tanggal Event', 'required');
        $this->form_validation->set_rules('event_time', 'Jam Event', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->create();
            return;
        }

        // Handle file upload
        $config['upload_path']   = FCPATH . 'uploads/events/';
        // Allow any file type to be uploaded (be careful - security risk)
        $config['allowed_types'] = '*';
        // Allow uploads up to 50 MB (value is in kilobytes)
        $config['max_size']      = 51200;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload');
        $this->upload->initialize($config);

        $banner = null;

        if (!empty($_FILES['banner']['name'])) {
            if (!$this->upload->do_upload('banner')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('admin/event/create');
            }
            $banner = $this->upload->data('file_name');
        }

        $data = [
            'category_id' => $this->input->post('category_id'),
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'location'    => $this->input->post('location'),
            'event_date'  => $this->input->post('event_date'),
            'event_time'  => $this->input->post('event_time'),
            'banner'      => $banner,
            'status'      => 'aktif'
        ];

        $this->Event_model->insert($data);
        $this->session->set_flashdata('success', 'Event berhasil ditambah!');
        redirect('admin/event');
    }


    /* =========================
        EDIT EVENT
    ========================= */
    public function edit($id)
    {
       $data['title']      = 'Edit Event';
    $data['event']      = $this->Event_model->get_by_id($id);
    $data['categories'] = $this->Category_model->get_all();

    if (!$data['event']) {
        show_404();
    }

    $this->load->view('admin/layout/header', $data);
    $this->load->view('admin/layout/sidebar');
    $this->load->view('admin/event/edit', $data);
    $this->load->view('admin/layout/footer');
    }

    public function update($id)
    {
        // Load form validation library
        $this->load->library('form_validation');

        // Set validation rules
        $this->form_validation->set_rules('category_id', 'Kategori', 'required');
        $this->form_validation->set_rules('title', 'Judul Event', 'required|min_length[3]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'required');
        $this->form_validation->set_rules('location', 'Lokasi', 'required');
        $this->form_validation->set_rules('event_date', 'Tanggal Event', 'required');
        $this->form_validation->set_rules('event_time', 'Jam Event', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed - show form with errors
            $data['title']      = 'Edit Event';
            $data['event']      = $this->Event_model->get_by_id($id);
            $data['categories'] = $this->Category_model->get_all();

            if (!$data['event']) {
                show_404();
            }

            $this->load->view('admin/layout/header', $data);
            $this->load->view('admin/layout/sidebar');
            $this->load->view('admin/event/edit', $data);
            $this->load->view('admin/layout/footer');
        } else {
            // Validation passed - process upload and update
            $config['upload_path']   = FCPATH . 'uploads/events/';
            // Allow any file type to be uploaded (be careful - security risk)
            $config['allowed_types'] = '*';
            // Allow uploads up to 50 MB (value is in kilobytes)
            $config['max_size']      = 51200;
            $config['encrypt_name']  = TRUE;

            $this->load->library('upload');
            $this->upload->initialize($config);

            $banner = $this->input->post('banner');

            if (!empty($_FILES['banner']['name'])) {
                if (!$this->upload->do_upload('banner')) {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    redirect("admin/event/edit/$id");
                }
                $banner = $this->upload->data('file_name');
            }

            $data = [
                'category_id' => $this->input->post('category_id'),
                'title'       => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'location'    => $this->input->post('location'),
                'event_date'  => $this->input->post('event_date'),
                'event_time'  => $this->input->post('event_time'),
                'banner'      => $banner,
                'status'      => $this->input->post('status')
            ];

            $this->Event_model->update($id, $data);
            $this->session->set_flashdata('success', 'Event berhasil diperbarui!');
            redirect('admin/event');
        }
    }

    /* =========================
        DELETE EVENT
    ========================= */
    public function delete($id)
    {
        $this->Event_model->delete($id);
        redirect('admin/event');
    }
}
