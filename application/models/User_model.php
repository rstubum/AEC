<?php
class User_model extends CI_Model {

    public function getByEmail($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function insertGoogleUser($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }
}