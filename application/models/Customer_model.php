<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {
    
    private $table = 'customer';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get_all_customers() {
        return $this->get_all();
    }
    
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_customer' => $id])->row();
    }
    
    public function get_by_email($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row();
    }
    
    public function get_by_username($username) {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }
    
    // Fungsi yang dipanggil oleh register_process di Controller
    public function register_customer($data) {
        // KOREKSI: Hapus password_hash() karena controller sudah menggunakan md5()
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    // Fungsi insert umum (jika masih digunakan di bagian lain)
    public function insert($data) {
        // KOREKSI: Hapus password_hash()
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function update($id, $data) {
        // KOREKSI: Hapus password_hash()
        $this->db->where('id_customer', $id);
        return $this->db->update($this->table, $data);
    }
    
    public function delete($id) {
        return $this->db->delete($this->table, ['id_customer' => $id]);
    }
    
    // Fungsi untuk proses login
    public function check_login($email, $hashed_password) {
        // Debug: cek parameter
        log_message('debug', 'Checking login for customer email: ' . $email);
        
        $this->db->where('email', $email);
        
        // KOREKSI: Cari di tabel customer ($this->table)
        $customer = $this->db->get($this->table)->row();
        
        if (!$customer) {
            log_message('debug', 'Customer not found with email: ' . $email);
            return false;
        }
        
        log_message('debug', 'Database password: ' . $customer->password);
        log_message('debug', 'Input hashed password: ' . $hashed_password);
        
        // KOREKSI: Bandingkan MD5 hash yang tersimpan dengan MD5 hash input
        if ($customer->password === $hashed_password) {
            return $customer;
        }
        
        log_message('debug', 'Password verification failed');
        return false;
    }
    
    // Fungsi check_login_simple dihapus/tidak digunakan karena check_login sudah diperbaiki
}