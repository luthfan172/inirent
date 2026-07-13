<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobil extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mobil_model');
        $this->load->model('Merek_model'); 
        $this->load->library('form_validation'); 
        $this->load->helper('url');
        
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
    }
    
    public function index() {
        $data['title'] = 'Management Mobil';
        // Asumsi: Mobil_model->get_all_mobil() sudah melakukan JOIN untuk mendapatkan nama merek
        $data['mobil'] = $this->Mobil_model->get_all_mobil(); 
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/mobil/index', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function add() {
        $data['title'] = 'Tambah Mobil';
        // Ambil semua data merek untuk dropdown
        $data['merek_list'] = $this->Merek_model->get_all(); 
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/mobil/tambah', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function store() {
        // --- Validasi Form ---
        $this->form_validation->set_rules('nama_mobil', 'Nama Mobil', 'required');
        $this->form_validation->set_rules('id_merek', 'Merek', 'required|numeric'); 
        $this->form_validation->set_rules('plat', 'Nomor Plat', 'required|is_unique[mobil.plat]');
        $this->form_validation->set_rules('harga_sewa', 'Harga Sewa', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $this->add();
            return;
        }
        
        // --- Upload Foto ---
        $config['upload_path'] = './uploads/mobil/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['file_name'] = url_title($this->input->post('nama_mobil'), 'dash', TRUE) . '_' . time();

        $this->load->library('upload', $config);
        
        $foto = 'default.jpg';
        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();
            $foto = $upload_data['file_name'];
        } 
        
        $id_merek = $this->input->post('id_merek');
        
        $data = array(
            'nama_mobil' => $this->input->post('nama_mobil'),
            'id_merek' => $id_merek, // Hanya menggunakan ID Merek
            // KOLOM 'merek' DIHAPUS DARI ARRAY
            'plat' => $this->input->post('plat'),
            'tahun' => $this->input->post('tahun'),
            'bahan_bakar' => $this->input->post('bahan_bakar'),
            'transmisi' => $this->input->post('transmisi'),
            'kapasitas' => $this->input->post('kapasitas'),
            'deskripsi' => $this->input->post('deskripsi'),
            'foto' => $foto,
            'harga_sewa' => $this->input->post('harga_sewa'),
            'status' => 'Tersedia'
        );
        
        if ($this->Mobil_model->add_mobil($data)) {
            $this->session->set_flashdata('success', 'Mobil berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan mobil');
        }
        
        redirect('admin/mobil');
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Mobil';
        $data['mobil'] = $this->Mobil_model->get_mobil_by_id($id);
        // Ambil semua data merek untuk dropdown
        $data['merek_list'] = $this->Merek_model->get_all(); 
        
        if (!$data['mobil']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/mobil/edit', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function update($id) {
        $mobil = $this->Mobil_model->get_mobil_by_id($id);
        
        // --- Validasi Form ---
        $this->form_validation->set_rules('nama_mobil', 'Nama Mobil', 'required');
        $this->form_validation->set_rules('id_merek', 'Merek', 'required|numeric'); 
        
        $plat_baru = $this->input->post('plat');
        $plat_sekarang = $mobil->plat;
        if ($plat_baru != $plat_sekarang) {
            $this->form_validation->set_rules('plat', 'Nomor Plat', 'required|is_unique[mobil.plat]');
        } else {
            $this->form_validation->set_rules('plat', 'Nomor Plat', 'required');
        }
        $this->form_validation->set_rules('harga_sewa', 'Harga Sewa', 'required|numeric');
        
        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }
        
        // --- Upload Foto ---
        $config['upload_path'] = './uploads/mobil/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['file_name'] = url_title($this->input->post('nama_mobil'), 'dash', TRUE) . '_' . time();

        $this->load->library('upload', $config);
        
        $foto = $mobil->foto; 
        
        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();
            $foto = $upload_data['file_name'];
            
            // Delete old photo if exists and it's not the default image
            if ($mobil->foto != 'default.jpg' && file_exists('./uploads/mobil/' . $mobil->foto)) {
                unlink('./uploads/mobil/' . $mobil->foto);
            }
        } 
        
        $id_merek = $this->input->post('id_merek');
        $status_baru = $this->input->post('status');
        
        // Proteksi: Jika mencoba set ke 'Tersedia', cek apakah ada booking (Lunas/Booking/Aktif) 
        // yang belum selesai (tanggal_selesai >= hari ini)
        if ($status_baru == 'Tersedia') {
            if ($this->Mobil_model->has_upcoming_booking($id)) {
                $this->session->set_flashdata('error', 'Gagal: Mobil ini masih memiliki jadwal sewa aktif atau pesanan (Lunas/Booking) yang belum selesai! Selesaikan atau batalkan pesanan tersebut terlebih dahulu.');
                redirect('admin/mobil/edit/' . $id);
                return;
            }
        }

        $data = array(
            'nama_mobil' => $this->input->post('nama_mobil'),
            'id_merek' => $id_merek,
            'plat' => $this->input->post('plat'),
            'tahun' => $this->input->post('tahun'),
            'bahan_bakar' => $this->input->post('bahan_bakar'),
            'transmisi' => $this->input->post('transmisi'),
            'kapasitas' => $this->input->post('kapasitas'),
            'deskripsi' => $this->input->post('deskripsi'),
            'foto' => $foto,
            'harga_sewa' => $this->input->post('harga_sewa'),
            'status' => $status_baru
        );
        
        if ($this->Mobil_model->update_mobil($id, $data)) {
            $this->session->set_flashdata('success', 'Mobil berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate mobil');
        }
        
        redirect('admin/mobil');
    }
    
    public function delete($id) {
        $mobil = $this->Mobil_model->get_mobil_by_id($id);
        
        if ($mobil) {
            // Delete photo if exists
            if ($mobil->foto != 'default.jpg' && file_exists('./uploads/mobil/' . $mobil->foto)) {
                unlink('./uploads/mobil/' . $mobil->foto);
            }
            
            if ($this->Mobil_model->delete_mobil($id)) {
                $this->session->set_flashdata('success', 'Mobil berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus mobil');
            }
        }
        
        redirect('admin/mobil');
    }
}