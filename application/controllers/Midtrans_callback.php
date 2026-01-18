<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans_callback extends CI_Controller {

    public function index()
    {
        // Load Midtrans config via library (sets Config::$serverKey etc.)
        $this->load->library('Midtrans_lib');
        $this->load->model('Payment_model');

        try {
            $notif = new \Midtrans\Notification();

            $order_code_midtrans = $notif->order_id; // Berisi "ORD-XXXXX"
            $order_id_full = isset($notif->order_id) ? $notif->order_id : null;
            $transaction_status = isset($notif->transaction_status) ? $notif->transaction_status : null;
            $payment_type = isset($notif->payment_type) ? $notif->payment_type : null;
            $fraud_status = isset($notif->fraud_status) ? $notif->fraud_status : null;

            // Extract internal order id. Expect format like "ORDER-123-<ts>".
            $order_id = null;
            if ($order_id_full) {
                $parts = explode('-', $order_id_full);
                if (isset($parts[1]) && is_numeric($parts[1])) {
                    $order_id = $parts[1];
                } else {
                    // fallback: try to extract first number sequence
                    if (preg_match('/(\d+)/', $order_id_full, $m)) {
                        $order_id = $m[1];
                    }
                }
            }

            if (!$order_id) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'invalid order_id']);
                return;
            }

            // Map Midtrans statuses to local statuses
            $local_status = 'rejected';

            if ($transaction_status === 'capture') {
                if ($payment_type === 'credit_card') {
                    $local_status = ($fraud_status === 'challenge') ? 'waiting' : 'approved';
                } else {
                    $local_status = 'approved';
                }
            } elseif ($transaction_status === 'settlement') {
                $local_status = 'approved';
            } elseif ($transaction_status === 'pending') {
                $local_status = 'waiting';
            } elseif (in_array($transaction_status, ['deny', 'cancel', 'expire'])) {
                $local_status = 'rejected';
            }
            // Cari data di tabel 'orders' berdasarkan 'order_code'
            $this->db->where('order_code', $order_code_midtrans);
            $order = $this->db->get('orders')->row();

            if ($order) {
                // Update tabel payments menggunakan ID order yang ditemukan
                $this->Payment_model->update_status($order->id, $local_status, $payment_type);
                
                // (Opsional) Jika status approved, update juga status di tabel orders
                if ($local_status === 'approved') {
                    $this->db->where('id', $order->id)->update('orders', ['status' => 'paid']);
                }
            } else {
                // Jika order tidak ditemukan di database
                log_message('error', 'Midtrans Callback: Order Code tidak ditemukan ' . $order_code_midtrans);
            }

            // ===========================================================

           

            $this->Payment_model->update_status($order_id, $local_status, $payment_type);

            http_response_code(200);
            echo json_encode(['status' => 'ok']);

        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
