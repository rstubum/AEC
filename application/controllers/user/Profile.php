<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    protected $user;

    public function __construct() {
        parent::__construct();


        // Load kebutuhan
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper(['form', 'url']);

        // Data user global
        $this->user = $this->ion_auth->user()->row();

        $this->data = [
            'user'  => $this->user,
            'title' => 'Profile User'
        ];
    }

    /**
     * Halaman profile
     */
   public function index()
{
    // Ambil ID user login
    $user_id = $this->ion_auth->user()->row()->id;

    // Siapkan data untuk view
    $data = [
        'title'  => 'Profile User',
        'active' => 'profile',
        'user'   => $this->ion_auth->user()->row(),
        'profile'=> $this->User_model->get_user_profile($user_id)
    ];

    // Load layout + halaman
    $this->load->view('user/layout/header', $data);
    $this->load->view('user/layout/navbar', $data);
    $this->load->view('user/profile/index', $data);
    $this->load->view('user/layout/footer');
}


    /**
     * Edit profile
     */
    public function edit() {
        $this->data['profile'] = $this->User_model->get_user_profile($this->user->id);

        $this->form_validation->set_rules('first_name', 'Nama Depan', 'required|trim');
        $this->form_validation->set_rules('last_name', 'Nama Belakang', 'trim');
        $this->form_validation->set_rules('phone', 'Telepon', 'trim');
        $this->form_validation->set_rules('company', 'Perusahaan', 'trim');

        if ($this->form_validation->run()) {

            $update_data = [
                'first_name' => $this->input->post('first_name', TRUE),
                'last_name'  => $this->input->post('last_name', TRUE),
                'phone'      => $this->input->post('phone', TRUE),
                'company'    => $this->input->post('company', TRUE)
            ];

            // Upload foto
            if (!empty($_FILES['profile_picture']['name'])) {
                $upload = $this->_upload_profile_picture();

                if ($upload['status']) {
                    // hapus foto lama
                    if (!empty($this->data['profile']->profile_picture)) {
                        $old = FCPATH . 'uploads/profiles/' . $this->data['profile']->profile_picture;
                        if (file_exists($old)) unlink($old);
                    }

                    $update_data['profile_picture'] = $upload['file_name'];
                } else {
                    $this->session->set_flashdata('message',
                        '<div class="alert alert-danger">'.$upload['error'].'</div>'
                    );
                    redirect('profile/edit');
                }
            }

            if ($this->ion_auth->update($this->user->id, $update_data)) {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-success">Profil berhasil diperbarui.</div>'
                );
                redirect('profile');
            } else {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-danger">'.$this->ion_auth->errors().'</div>'
                );
            }
        }

        $this->data['message'] = validation_errors()
            ? '<div class="alert alert-danger">'.validation_errors().'</div>'
            : $this->session->flashdata('message');

        $this->data['page'] = 'user/profile/edit';
        $this->load->view('templates/layout', $this->data);
    }

    /**
     * Ganti password
     */
    public function change_password() {

        $this->form_validation->set_rules('old_password', 'Password Lama', 'required');
        $this->form_validation->set_rules(
            'new_password', 'Password Baru',
            'required|min_length[8]|matches[confirm_password]'
        );
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required');

        if ($this->form_validation->run()) {

            $identity = $this->session->userdata('identity');

            if ($this->ion_auth->change_password(
                $identity,
                $this->input->post('old_password'),
                $this->input->post('new_password')
            )) {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-success">Password berhasil diubah.</div>'
                );
                redirect('profile');
            } else {
                $this->session->set_flashdata('message',
                    '<div class="alert alert-danger">'.$this->ion_auth->errors().'</div>'
                );
            }
        }

        $this->data['message'] = validation_errors()
            ? '<div class="alert alert-danger">'.validation_errors().'</div>'
            : $this->session->flashdata('message');

        $this->data['page'] = 'user/profile/change_password';
        $this->load->view('templates/layout', $this->data);
    }

    /**
     * Upload foto profil
     */
    private function _upload_profile_picture() {
        $config = [
            'upload_path'      => FCPATH . 'uploads/profiles/',
            'allowed_types'    => 'jpg|jpeg|png',
            'max_size'         => 2048,
            'encrypt_name'     => TRUE,
            'file_ext_tolower' => TRUE
        ];

        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, TRUE);
        }

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('profile_picture')) {
            return [
                'status'    => TRUE,
                'file_name' => $this->upload->data('file_name')
            ];
        }

        return [
            'status' => FALSE,
            'error'  => $this->upload->display_errors()
        ];
    }

    /**
     * AJAX JSON
     */
    public function get_profile_json() {
        if (!$this->input->is_ajax_request()) show_404();

        $profile = $this->User_model->get_user_profile($this->user->id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($profile));
    }
}
