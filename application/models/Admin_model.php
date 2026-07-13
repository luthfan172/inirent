<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    // Get admin by ID
    public function get_admin_by_id($id_admin) {
        return $this->db->get_where('admin', array('id_admin' => $id_admin))->row();
    }
    
    public function check_login($email, $password) {
        // Debug: cek parameter
        log_message('debug', 'Checking login for email: ' . $email);
        
        $this->db->where('email', $email);
        $admin = $this->db->get('admin')->row();
        
        if (!$admin) {
            log_message('debug', 'Admin not found with email: ' . $email);
            return false;
        }
        
        log_message('debug', 'Database password: ' . $admin->password);
        log_message('debug', 'Input password: ' . $password);
        
        if ($admin->password === $password) {
            return $admin;
        }
        
        if ($admin->password === md5($password)) {
            return $admin;
        }
        
        if (password_verify($password, $admin->password)) {
            return $admin;
        }
        
        log_message('debug', 'Password verification failed');
        return false;
    }
    
    public function check_login_simple($email, $password) {
        $this->db->where('email', $email);
        $this->db->where('password', $password);
        return $this->db->get('admin')->row();
    }
    
    // Get all admins
    public function get_all_admins() {
        return $this->db->get('admin')->result();
    }
    
    // Add new admin
    public function add_admin($data) {
        return $this->db->insert('admin', $data);
    }
    
    // Update admin
    public function update_admin($id_admin, $data) {
        $this->db->where('id_admin', $id_admin);
        return $this->db->update('admin', $data);
    }
    
    // Delete admin
    public function delete_admin($id_admin) {
        $this->db->where('id_admin', $id_admin);
        return $this->db->delete('admin');
    }
    
    // Create default admin (for testing)
    public function create_default_admin() {
        $data = array(
            'nama' => 'Administrator',
            'email' => 'admin@rental.com',
            'password' => 'admin123', // Plain text - akan diganti dengan MD5 atau hash
            'no_telepon' => '081234567890'
        );
        
        return $this->db->insert('admin', $data);
    }
}
?>