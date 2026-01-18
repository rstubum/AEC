<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function getByEmail($email)
    {
        return $this->db->get_where('admins', ['email' => $email])->row();
    }
}
