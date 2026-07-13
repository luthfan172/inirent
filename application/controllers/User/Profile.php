<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->model('Pemesanan_model');
        $this->load->library('form_validation');
        
        // Check if user is logged in
        if (!$this->session->userdata('customer_logged_in')) {
            redirect('user/auth/login');
        }
    }
    
    public function index() {
        $customer_id = $this->session->userdata('customer_id');

        $data['title'] = 'Profile - Rental Mobil';
        $data['customer'] = $this->Customer_model->get_by_id($customer_id);
        
        // Get order stats
        $data['stats'] = array(
            'total_orders' => $this->Pemesanan_model->count_customer_orders($customer_id),
            'completed_orders' => $this->Pemesanan_model->count_customer_orders_by_status($customer_id, 'Selesai'),
            'active_orders' => $this->Pemesanan_model->count_customer_orders_by_status($customer_id, ['Diproses', 'Aktif', 'Lunas', 'Booking'])
        );
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/profile/index', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function orders() {
        $customer_id = $this->session->userdata('customer_id');

        $data['title'] = 'Pesanan Saya - Rental Mobil';
        $data['customer'] = $this->Customer_model->get_by_id($customer_id);
        $data['orders'] = $this->Pemesanan_model->get_pemesanan_by_customer($customer_id);
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/profile/orders', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function edit() {
        $customer_id = $this->session->userdata('customer_id');

        $data['title'] = 'Edit Profile - Rental Mobil';
        $data['customer'] = $this->Customer_model->get_by_id($customer_id);
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/profile/edit', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function update() {
        $customer_id = $this->session->userdata('customer_id');
        
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('profile/edit');
        }
        
        $data = array(
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'no_telepon' => $this->input->post('no_telepon'),
            'alamat' => $this->input->post('alamat')
        );

        // Upload KTP
        if (!empty($_FILES['foto_ktp']['name'])) {
            $config['upload_path'] = './uploads/ktp/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name'] = 'ktp_' . $customer_id . '_' . time();
            $config['overwrite'] = true;
            $config['max_size'] = 2048; // 2MB

            $this->load->library('upload', $config);

            // Create folder if not exists
            if (!is_dir('./uploads/ktp/')) {
                mkdir('./uploads/ktp/', 0777, true);
            }

            if ($this->upload->do_upload('foto_ktp')) {
                $upload_data = $this->upload->data();
                $data['foto_ktp'] = $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('user/profile/edit');
                return;
            }
        }
        
        // Check if password is being updated
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = md5($password);
        }
        
        if ($this->Customer_model->update($customer_id, $data)) {
            // Update session
            $this->session->set_userdata('customer_name', $data['nama']);
            $this->session->set_userdata('customer_email', $data['email']);
            
            $this->session->set_flashdata('success', 'Profile berhasil diperbarui');
            redirect('profile');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profile');
            redirect('profile/edit');
        }
    }
}
?>