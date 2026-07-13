<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('url'); 
    }
    
    public function login() {
        if ($this->session->userdata('customer_logged_in')) {
            redirect('user/auth/login');
        }
        
        $data['title'] = 'Login - Rental Mobil';
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/auth/login', $data);
        $this->load->view('user/templates/footer');
    }
    
    // Fungsi untuk memproses form login
    public function login_process() {
        // Validate input
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            // Tampilkan kembali halaman login dengan error
            $this->login(); 
            return;
        }
        
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        
        // KOREKSI: Hash password input dengan MD5
        $hashed_password = md5($password);
        
        log_message('debug', 'Login attempt - Email: ' . $email);
        
        // Panggil model dengan password yang sudah di-hash
        $customer = $this->Customer_model->check_login($email, $hashed_password);
        
        if ($customer) {
            // Set session data
            $session_data = array(
                'customer_id' => $customer->id_customer,
                'customer_name' => $customer->nama,
                'customer_email' => $customer->email,
                'customer_no_telepon' => $customer->no_telepon,
                'customer_logged_in' => TRUE
            );
            $this->session->set_userdata($session_data);
            
            $redirect = $this->input->get('redirect');
            if ($redirect) {
                redirect(urldecode($redirect));
            } else {
                redirect('user/home');
            }
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah');
            redirect('user/auth/login');
        }
    }
    
    public function register() {
        // Redirect if already logged in
        if ($this->session->userdata('customer_logged_in')) {
            redirect('');
        }
        
        $data['title'] = 'Daftar - Rental Mobil';
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/auth/register', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function register_process() {
        // Set validation rules
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|min_length[3]');
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]|alpha_numeric');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[customer.email]'); // Tambah is_unique
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');
        $this->form_validation->set_rules('no_telepon', 'Nomor Telepon', 'required|numeric|min_length[10]');
        
        if ($this->form_validation->run() == FALSE) {
            $errors = validation_errors();
            $this->session->set_flashdata('error', $errors);
            redirect('user/auth/register');
            return;
        }
        
        // Check if username already exists (Jika tidak menggunakan is_unique di atas)
        if ($this->Customer_model->get_by_username($this->input->post('username'))) {
             $this->session->set_flashdata('error', 'Username sudah digunakan');
             redirect('user/auth/register');
             return;
        }
        
        // Handle KTP photo upload
        $foto_ktp = '';
        if (!empty($_FILES['foto_ktp']['name'])) {
            $config['upload_path'] = './uploads/ktp/';
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size'] = 2048; // 2MB
            $config['encrypt_name'] = TRUE;
            
            $this->load->library('upload', $config);
            
            if ($this->upload->do_upload('foto_ktp')) {
                $upload_data = $this->upload->data();
                $foto_ktp = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('user/auth/register');
                return;
            }
        }
        
        // Prepare customer data
        $customer_data = array(
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'email' => $this->input->post('email'),
            'password' => md5($this->input->post('password')), // Gunakan MD5 untuk konsistensi
            'no_telepon' => $this->input->post('no_telepon'),
            'alamat' => $this->input->post('alamat'),
            'foto_ktp' => $foto_ktp,
            'created_at' => date('Y-m-d H:i:s')
        );
        
        // Register customer
        $result = $this->Customer_model->register_customer($customer_data);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login');
            redirect('user/auth/login');
        } else {
            $this->session->set_flashdata('error', 'Gagal mendaftar. Silakan coba lagi');
            redirect('user/auth/register');
        }
    }
    
    public function logout() {
        // Destroy relevant session data
        $this->session->unset_userdata(['customer_id', 'customer_name', 'customer_email', 'customer_no_telepon', 'customer_logged_in']);
        // Optional: $this->session->sess_destroy();

        $this->session->set_flashdata('success', 'Anda telah logout');
        redirect('user/auth/login');
    }
}