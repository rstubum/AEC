<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil data pendapatan 7 hari terakhir
     */
    public function get_last_7days_revenue() {
        $this->db->select('DATE(created_at) as order_date, SUM(total_amount) as daily_total');
        $this->db->from('orders');
        $this->db->where('payment_status', 'paid');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-7 days')));
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('order_date', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Ambil data pendapatan 30 hari terakhir
     */
    public function get_last_30days_revenue() {
        $this->db->select('DATE(created_at) as order_date, SUM(total_amount) as daily_total');
        $this->db->from('orders');
        $this->db->where('payment_status', 'paid');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('DATE(created_at)');
        $this->db->order_by('order_date', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Ambil top customer berdasarkan total pembelian
     */
    public function get_top_customers($limit = 5) {
        $this->db->select('users.id, users.first_name, users.last_name, users.email, 
                          COUNT(orders.id) as total_orders, 
                          SUM(orders.total_amount) as total_spent');
        $this->db->from('orders');
        $this->db->join('users', 'users.id = orders.user_id');
        $this->db->where('orders.payment_status', 'paid');
        $this->db->group_by('orders.user_id');
        $this->db->order_by('total_spent', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result();
    }

    /**
     * Statistik pendapatan per bulan tahun ini
     */
    public function get_monthly_revenue_current_year() {
        $this->db->select('MONTH(created_at) as month, SUM(total_amount) as monthly_total');
        $this->db->from('orders');
        $this->db->where('payment_status', 'paid');
        $this->db->where('YEAR(created_at)', date('Y'));
        $this->db->group_by('MONTH(created_at)');
        $this->db->order_by('month', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Data untuk pie chart kategori event
     */
    public function get_event_category_stats() {
        $this->db->select('categories.name as category_name, COUNT(events.id) as event_count');
        $this->db->from('events');
        $this->db->join('categories', 'categories.id = events.category_id', 'left');
        $this->db->where('events.status', 'active');
        $this->db->group_by('events.category_id');
        $this->db->order_by('event_count', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Data tren pendaftaran user
     */
    public function get_user_registration_trend($days = 30) {
        $this->db->select('DATE(created_on) as reg_date, COUNT(id) as user_count');
        $this->db->from('users');
        $this->db->where('created_on >=', date('Y-m-d', strtotime("-{$days} days")));
        $this->db->group_by('DATE(created_on)');
        $this->db->order_by('reg_date', 'ASC');
        
        return $this->db->get()->result();
    }

}