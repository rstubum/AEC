<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {


    public function get_items($order_id)
{
    return $this->db
        ->select('order_items.*, tickets.name as ticket_name')
        ->from('order_items')
        ->join('tickets', 'tickets.id = order_items.ticket_id')
        ->where('order_items.order_id', $order_id)
        ->get()
        ->result();
}

 public function get_all()
    {
        return $this->db->get('orders')->result();
    }

    public function create_order($data)
    {
        $this->db->insert('orders', $data);
        return $this->db->insert_id();
    }

    public function insert_items($items)
    {
        return $this->db->insert_batch('order_items', $items);
    }

    public function get_by_id($id)
{
    return $this->db
        ->where('id', $id)
        ->get('orders')
        ->row();
}

public function get_by_id_user($order_id, $user_id)
{
    return $this->db
        ->where('id', $order_id)
        ->where('user_id', $user_id)
        ->get('orders')
        ->row();
}

public function get_by_orang($user_id)
{
    return $this->db
        ->select('
            orders.*,
            payments.status AS payment_status
        ')
        ->from('orders')
        ->join('payments', 'payments.order_id = orders.id', 'left')
        ->where('orders.user_id', $user_id)
        ->order_by('orders.created_at', 'DESC')
        ->get()
        ->result();
}


public function update($order_id, $data)
{
    return $this->db
        ->where('id', $order_id)
        ->update('orders', $data);
}


public function update_total($order_id, $total)
{
    return $this->db->where('id', $order_id)
                    ->update('orders', ['total_price' => $total]);
}

public function count_all()
{
    return $this->db->count_all('orders');
}

public function sum_paid()
{
    $this->db->select_sum('total_price');
    $this->db->where('status', 'paid');
    return $this->db->get('orders')->row()->total_price ?? 0;
}

public function revenue_last_7_days()
{
    $this->db->select("DATE(created_at) as date, SUM(total_price) as total");
    $this->db->from('orders');
    $this->db->where('status', 'paid');
    $this->db->where('created_at >=', date('Y-m-d', strtotime('-6 days')));
    $this->db->group_by('DATE(created_at)');
    $this->db->order_by('DATE(created_at)', 'ASC');

    return $this->db->get()->result();
}



}

