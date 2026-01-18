<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    // --- MANIPULASI DATA ---

    public function create_payment($data)
    {
        // Pastikan data mencakup snap_token jika tersedia
        $this->db->insert('payments', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('payments', $data);
    }

    public function update_status($order_id, $status, $method = null)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->update('payments', [
            'status' => $status,
            'payment_method' => $method
        ]);
    }

    // --- PENGAMBILAN DATA (READ) ---

    public function get_by_id($id)
    {
        return $this->db->get_where('payments', ['id' => $id])->row();
    }

    public function get_by_order($order_id)
    {
        return $this->db->get_where('payments', ['order_id' => $order_id])->row();
    }

    /**
     * Digunakan Admin untuk melihat semua daftar pembayaran
     * Mengambil detail dari tabel orders dan users
     */
    public function get_all_with_order()
    {
        return $this->db
            ->select('payments.*, orders.order_code, orders.total_price as order_total, users.name as customer_name')
            ->from('payments')
            ->join('orders', 'orders.id = payments.order_id', 'left')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->order_by('payments.created_at', 'DESC')
            ->get()
            ->result();
    }

    /**
     * Digunakan Admin untuk melihat detail satu pembayaran
     */
    public function get_detail($id)
    {
        return $this->db
            ->select('payments.*, orders.order_code, orders.total_price as order_total, users.name as customer_name, users.email as customer_email')
            ->from('payments')
            ->join('orders', 'orders.id = payments.order_id', 'left')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('payments.id', $id)
            ->get()
            ->row();
    }

    /**
     * Digunakan User untuk melihat riwayat pembayaran mereka sendiri
     */
    public function get_by_user($user_id)
    {
        return $this->db
            ->select('payments.*, orders.order_code, orders.total_price')
            ->from('payments')
            ->join('orders', 'orders.id = payments.order_id')
            ->where('orders.user_id', $user_id)
            ->order_by('payments.created_at', 'DESC')
            ->get()
            ->result();
    }

    // Tambahkan ini di Payment_model.php jika belum ada
public function save_snap_token($order_id, $token) {
    $this->db->where('order_id', $order_id);
    return $this->db->update('payments', ['snap_token' => $token]);
}
}