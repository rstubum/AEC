<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Require composer autoload if available
if (defined('FCPATH') && file_exists(FCPATH . 'vendor/autoload.php')) {
    require_once FCPATH . 'vendor/autoload.php';
}

use Midtrans\Snap;
use Midtrans\Config;
use Midtrans\Transaction;

class Midtrans_lib {

    protected $ci;
    protected $cfg;

    public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->config->load('midtrans', TRUE);
        $this->cfg = $this->ci->config->item('midtrans');

        // configure SDK (safe defaults if values missing)
        Config::$serverKey = $this->cfg['server_key'] ?? '';
        Config::$clientKey = $this->cfg['client_key'] ?? '';
        Config::$isProduction = !empty($this->cfg['is_production']);
        Config::$isSanitized = isset($this->cfg['is_sanitized']) ? (bool)$this->cfg['is_sanitized'] : true;
        Config::$is3ds = isset($this->cfg['is_3ds']) ? (bool)$this->cfg['is_3ds'] : true;
    }

    /**
     * Get Snap token for a transaction
     * @param array $params
     * @return string|false
     */
    public function getSnapToken(array $params)
    {
        try {
            return Snap::getSnapToken($params);
        } catch (Exception $e) {
            log_message('error', 'Midtrans getSnapToken error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get transaction status
     */
    public function status($order_id)
    {
        try {
            return Transaction::status($order_id);
        } catch (Exception $e) {
            log_message('error', 'Midtrans status error: ' . $e->getMessage());
            return false;
        }
    }
}