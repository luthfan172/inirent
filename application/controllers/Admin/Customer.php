<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Customer_model');
        $this->load->helper('form');
        
        // Check if admin is logged in
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
    }
    
    public function index() {
        $filter = $this->input->get('filter'); // Keep logic if future filters added
        $data['title'] = 'Management Customer';
        $data['customers'] = $this->Customer_model->get_all();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/customer/index', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function tambah() {
        $data['title'] = 'Tambah Customer';
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/customer/tambah', $data);
        $this->load->view('admin/templates/footer');
    }

    public function simpan() {
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[customer.email]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'required');
        $this->form_validation->set_rules('alamat', 'Alamat', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
        } else {
            $data = array(
                'nama' => $this->input->post('nama'),
                'username' => $this->input->post('email'), // Use email as username default
                'email' => $this->input->post('email'),
                'password' => md5($this->input->post('password')),
                'no_telepon' => $this->input->post('no_telepon'),
                'alamat' => $this->input->post('alamat'),
                'gender' => $this->input->post('gender'),
                'role' => 'customer', // default role
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Upload KTP if exists
             if (!empty($_FILES['foto_ktp']['name'])) {
                $config['upload_path']   = './uploads/ktp/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = 'ktp_' . time();
                
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('foto_ktp')) {
                    $uploadData = $this->upload->data();
                    $data['foto_ktp'] = $uploadData['file_name'];
                }
            }

            if ($this->Customer_model->insert($data)) {
                $this->session->set_flashdata('success', 'Customer berhasil ditambahkan');
                redirect('admin/customer');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan customer');
                redirect('admin/customer/tambah');
            }
        }
    }
    
    public function detail($id) {
        $data['title'] = 'Detail Customer';
        $data['customer'] = $this->Customer_model->get_by_id($id);
        
        if (!$data['customer']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/customer/detail', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Customer';
        $data['customer'] = $this->Customer_model->get_by_id($id);
        
        if (!$data['customer']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/customer/edit', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function update($id) {
        $data = array(
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'no_telepon' => $this->input->post('no_telepon'),
            'alamat' => $this->input->post('alamat')
        );
        
        // Check if password is being updated
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = md5($password); // Use proper password hashing in production
        }
        
        if ($this->Customer_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Customer berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate customer');
        }
        
        redirect('admin/customer');
    }
    
    public function delete($id) {
        $customer = $this->Customer_model->get_by_id($id);

        if ($customer) {
            // Delete KTP photo if exists
            if (!empty($customer->foto_ktp) && file_exists('./uploads/ktp/' . $customer->foto_ktp)) {
                unlink('./uploads/ktp/' . $customer->foto_ktp);
            }

            if ($this->Customer_model->delete($id)) {
                $this->session->set_flashdata('success', 'Customer berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus customer');
            }
        }
        
        redirect('admin/customer');
    }
}
?>