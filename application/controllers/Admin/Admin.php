<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminAdminsController extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->check_login();
        $this->load->model('admin_model');
    }
    
    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth/login');
        }
    }
    
    // List all admins
    public function index() {
        $data['admins'] = $this->admin_model->get_all_admins();
        $this->load->view('admin/admins/index', $data);
    }
    
    // Create new admin
    public function create() {
        if ($_POST) {
            $data = array(
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'no_telepon' => $this->input->post('no_telepon')
            );
            
            $this->admin_model->create_admin($data);
            $this->session->set_flashdata('success', 'Admin berhasil ditambahkan!');
            redirect('admin/admins');
        }
        
        $this->load->view('admin/admins/create');
    }
    
    // Edit admin
    public function edit($id) {
        $data['admin'] = $this->admin_model->get_admin_by_id($id);
        
        if ($_POST) {
            $update_data = array(
                'nama' => $this->input->post('nama'),
                'email' => $this->input->post('email'),
                'no_telepon' => $this->input->post('no_telepon')
            );
            
            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            
            $this->admin_model->update_admin($id, $update_data);
            $this->session->set_flashdata('success', 'Admin berhasil diupdate!');
            redirect('admin/admins');
        }
        
        $this->load->view('admin/admins/edit', $data);
    }
    
    // Delete admin
    public function delete($id) {
        // Prevent deleting yourself
        if ($id == $this->session->userdata('admin_id')) {
            $this->session->set_flashdata('error', 'Tidak dapat menghapus akun sendiri!');
            redirect('admin/admins');
        }
        
        $this->admin_model->delete_admin($id);
        $this->session->set_flashdata('success', 'Admin berhasil dihapus!');
        redirect('admin/admins');
    }
    
    // View admin details
    public function view($id) {
        $data['admin'] = $this->admin_model->get_admin_by_id($id);
        $this->load->view('admin/admins/view', $data);
    }
}
?>