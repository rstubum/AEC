<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Report_model extends CI_Model {

    public function get($start = null, $end = null)
    {
        $this->db
            ->select('
                orders.order_code,
                users.username,
                orders.total_price,
                payments.payment_method,
                payments.status,
                orders.created_at
            ')
            ->from('orders')
            ->join('users', 'users.id = orders.user_id')
            ->join('payments', 'payments.order_id = orders.id', 'left');

        if ($start && $end) {
            $this->db->where('DATE(orders.created_at) >=', $start);
            $this->db->where('DATE(orders.created_at) <=', $end);
        }

        return $this->db->order_by('orders.created_at', 'DESC')->get()->result();
    }
}
