<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends CI_Controller {

    public function __construct()
    {
        parent::__construct();


        $this->load->model('Category_model');
    }

    // LIST KATEGORI
    public function index()
    {
        $data['categories'] = $this->Category_model->get_all();

        $this->load->view('admin/layout/header');
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/category/index', $data);
        $this->load->view('admin/layout/footer');
    }

    // FORM TAMBAH
    public function create()
    {
        $this->load->view('admin/layout/header');
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/category/create');
        $this->load->view('admin/layout/footer');
    }

    // SIMPAN DATA
    public function store()
    {
        $data = [
            'name' => $this->input->post('name', true)
        ];

        $this->Category_model->insert($data);

        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan');
        redirect('admin/category');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data['category'] = $this->Category_model->get_by_id($id);

        if (!$data['category']) {
            show_404();
        }

        $this->load->view('admin/layout/header');
        $this->load->view('admin/layout/sidebar');
        $this->load->view('admin/category/edit', $data);
        $this->load->view('admin/layout/footer');
    }

    // UPDATE DATA
    public function update($id)
    {
        $data = [
            'name' => $this->input->post('name', true)
        ];

        $this->Category_model->update($id, $data);

        $this->session->set_flashdata('success', 'Kategori berhasil diupdate');
        redirect('admin/category');
    }

    // HAPUS DATA
    public function delete($id)
    {
        $this->Category_model->delete($id);

        $this->session->set_flashdata('success', 'Kategori berhasil dihapus');
        redirect('admin/category');
    }
}
