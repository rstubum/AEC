<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function login()
    {
        $this->load->view('admin/login');
    }

    public function process()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $admin = $this->Admin_model->getByEmail($email);

        if (!$admin || !password_verify($password, $admin->password)) {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('admin/login');
        }

        // SET SESSION ADMIN
        $this->session->set_userdata([
            'admin' => [
                'id'    => $admin->id,
                'name'  => $admin->name,
                'email' => $admin->email
            ]
        ]);

        redirect('admin/dashboard');
    }

    public function logout()
    {
        $this->session->unset_userdata('admin');
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
