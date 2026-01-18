<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property User_model $User_model
 * @property Firebase_lib $firebase_lib
 * @property CI_Output $output
 */
class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        // Load library Firebase yang kita buat sebelumnya
        $this->load->library('Firebase_lib');
        $this->load->library('Midtrans_lib');
    }

    // Menampilkan halaman login
    public function index()
    {
        $this->login('user');
    }

    /**
     * Load login page for a specific role (user|admin)
     * Example: /auth/login/admin or /auth/login/user
     */
    public function login($role = 'user')
    {
        $role = ($role === 'admin') ? 'admin' : 'user';
        $this->load->view('auth/login', ['role' => $role]);
    }

    /**
     * Endpoint untuk verifikasi Token dari Firebase (AJAX)
     */
    public function verify_google_login()
    {
        // Pastikan hanya request POST yang diproses
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $idTokenString = $this->input->post('idToken');
        $auth = $this->firebase_lib->getAuth();

        try {
            // 1. Verifikasi ID Token menggunakan SDK Firebase
            $verifiedIdToken = $auth->verifyIdToken($idTokenString);

            // 2. Ambil data user dari Token (Gunakan getClaim untuk v5.x)
            $uid   = $verifiedIdToken->getClaim('sub');
            $email = $verifiedIdToken->getClaim('email');
            $name  = $verifiedIdToken->getClaim('name');
            $photo = $verifiedIdToken->getClaim('picture');

            // 3. Cek apakah user sudah ada di database MySQL
            $user = $this->User_model->getByEmail($email);

            if (!$user) {
                // Register user baru jika belum ada
                $user_id = $this->User_model->insertGoogleUser([
                    'google_id' => $uid,
                    'name'      => $name,
                    'email'     => $email,
                    'avatar'    => $photo,
                    'provider'  => 'google',
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                $user_role = 'user';
            } else {
                $user_id = $user->id;
                $user_role = isset($user->role) ? $user->role : (isset($user->is_admin) && $user->is_admin ? 'admin' : 'user');
            }

            // 4. Set Session CI3 (consistent single place)
            $this->session->set_userdata([
                'user' => [
                    'id'     => $user_id,
                    'name'   => $name,
                    'email'  => $email,
                    'avatar' => $photo,
                    'role'   => $user_role
                ],
                'user_id'   => $user_id,
                'email'     => $email,
                'name'      => $name,
                'role'      => $user_role,
                'logged_in' => TRUE
            ]);


            // Kirim respon sukses ke JavaScript
            // Di dalam Controller Auth, fungsi verify_google_login()
            // Determine redirect target. If client requested admin login, ensure user has admin flag.
            $requested_role = $this->input->post('role') ? $this->input->post('role') : 'user';
            $redirect = base_url('user/home');

            if ($requested_role === 'admin') {
                if ($user_role === 'admin') {
                    $redirect = base_url('admin/dashboard');
                } else {
                    $this->output->set_status_header(403);
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Unauthorized as admin'
                    ]);
                    return;
                }
            }

            echo json_encode([
                'status'   => 'success',
                'name'     => $name,
                'redirect' => $redirect
            ]);
        } catch (\Exception $e) {
            // Jika token tidak valid atau expired
            $this->output->set_status_header(401);
            echo json_encode([
                'status'  => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function logout()
{
    $this->session->unset_userdata(['user', 'logged_in']);
    $this->session->sess_destroy();
    redirect('auth');
}

}
