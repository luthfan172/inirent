<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AutoActivateHook {
    public function activate_orders() {
        // Log untuk debugging
        error_log('Hook activate_orders called at ' . date('Y-m-d H:i:s'));

        require_once APPPATH . 'models/Pemesanan_model.php';
        $model = new Pemesanan_model();
        $CI =& get_instance();
        if ($CI) {
            $model->db = $CI->db;
        } else {
            $model->db = new mysqli('localhost', 'root', '', 'rental');
        }
        $activated = $model->auto_activate_orders();
        error_log("Activated $activated orders");
    }
}
