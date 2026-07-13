<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Admin_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }
    
    public function index() {
        // Redirect to dashboard if already logged in
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }
        
        $data['title'] = 'Admin Login';
        $this->load->view('admin/auth/login', $data);
    }
    
    public function login() {
        // Validasi input
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Email dan password harus diisi');
            redirect('admin/auth');
        }
        
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        
        log_message('debug', 'Login attempt - Email: ' . $email);
        
        // Get admin by email
        $admin = $this->Admin_model->check_login($email, $password);
        
        if ($admin) {
            // Debug: cek data admin yang ditemukan
            log_message('debug', 'Admin found - ID: ' . $admin->id_admin . ', Name: ' . $admin->nama);
            
            // Set session data
            $session_data = array(
                'admin_id' => $admin->id_admin,
                'admin_name' => $admin->nama,
                'admin_email' => $admin->email,
                'admin_logged_in' => TRUE
            );
            $this->session->set_userdata($session_data);
            
            // Debug: cek session yang dibuat
            log_message('debug', 'Session created for admin: ' . $admin->nama);
            
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('admin/auth');
        }
    }
    
    public function logout() {
        // Destroy all session data
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_name');
        $this->session->unset_userdata('admin_email');
        $this->session->unset_userdata('admin_logged_in');
        $this->session->sess_destroy();
        
        $this->session->set_flashdata('success', 'Anda telah logout');
        redirect('admin/auth');
    }
}
?>