<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merek extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Merek_model');
        $this->load->library('form_validation');
        $this->load->helper(['url', 'file']); 
        
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
        
        $this->upload_config = array(
            'upload_path' => './uploads/merek/', // Folder tempat menyimpan logo
            'allowed_types' => 'gif|jpg|png|jpeg',
            'max_size' => 2048, // Maksimal 2MB
        );
    }

    // --- READ: Menampilkan semua data merek (Index) ---
    public function index() {
        $data['title'] = 'Manajemen Merek Mobil';
        // Ambil semua data merek
        $data['merek'] = $this->Merek_model->get_all();
        
        // Pemuatan View
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/merek/index', $data); // Asumsi: admin/merek/index.php
        $this->load->view('admin/templates/footer');
    }

    // --- CREATE: Menampilkan form tambah ---
    public function tambah() {
        $data['title'] = 'Tambah Merek';
        
        // Pemuatan View
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/merek/tambah', $data); // Asumsi: admin/merek/tambah.php
        $this->load->view('admin/templates/footer');
    }

    // --- CREATE: Memproses penambahan data (Store) ---
    public function store() {
        // Aturan validasi (Nama Merek harus diisi dan unik)
        $this->form_validation->set_rules('nama_merek', 'Nama Merek', 'required|trim|is_unique[merek.nama_merek]', [
            'required' => 'Nama Merek wajib diisi.',
            'is_unique' => 'Nama Merek ini sudah terdaftar.'
        ]);
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembalikan ke form tambah
            $this->tambah();
            return;
        }

        // Proses Upload File
        $config = $this->upload_config;
        // Ubah nama file agar unik dan deskriptif
        $config['file_name'] = url_title($this->input->post('nama_merek'), 'dash', TRUE) . '_' . time();

        $this->load->library('upload', $config);
        
        $logo_merek = '';
        if ($this->upload->do_upload('logo_merek')) {
            $upload_data = $this->upload->data();
            $logo_merek = $upload_data['file_name'];
        } else {
            // Jika upload gagal, tapi nama file harus ada di database
            // Catatan: Anda mungkin ingin memberikan pesan error spesifik jika upload gagal
            // namun untuk meniru struktur mobil, kita lanjut saja.
            $this->session->set_flashdata('error', 'Gagal mengupload logo: ' . $this->upload->display_errors());
            $logo_merek = 'default_logo.png'; // atau '0' sesuai data dummy di SQL dump
        }
        
        $data = array(
            'nama_merek' => $this->input->post('nama_merek', TRUE),
            'logo_merek' => $logo_merek
        );
        
        if ($this->Merek_model->tambah($data)) {
            $this->session->set_flashdata('success', 'Merek berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan merek');
        }
        
        redirect('admin/merek');
    }

    // --- UPDATE: Menampilkan form edit ---
    public function edit($id) {
        $data['title'] = 'Edit Merek';
        $data['merek'] = $this->Merek_model->get_by_id($id);
        
        if (!$data['merek']) {
            show_404();
            return;
        }
        
        // Pemuatan View
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/merek/edit', $data); // Asumsi: admin/merek/edit.php
        $this->load->view('admin/templates/footer');
    }

    // --- UPDATE: Memproses perubahan data (Update) ---
    public function update($id) {
        $merek = $this->Merek_model->get_by_id($id);
        
        if (!$merek) {
            $this->session->set_flashdata('error', 'Merek tidak ditemukan.');
            redirect('admin/merek');
            return;
        }
        
        // Aturan validasi (Nama Merek)
        $nama_merek_sekarang = $merek->nama_merek;
        $nama_merek_baru = $this->input->post('nama_merek');
        
        if ($nama_merek_baru != $nama_merek_sekarang) {
            $this->form_validation->set_rules('nama_merek', 'Nama Merek', 'required|trim|is_unique[merek.nama_merek]', [
                'required' => 'Nama Merek wajib diisi.',
                'is_unique' => 'Nama Merek ini sudah terdaftar.'
            ]);
        } else {
            $this->form_validation->set_rules('nama_merek', 'Nama Merek', 'required|trim', [
                'required' => 'Nama Merek wajib diisi.'
            ]);
        }
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembalikan ke form edit
            $this->edit($id);
            return;
        }

        // Proses Upload File
        $config = $this->upload_config;
        $config['file_name'] = url_title($nama_merek_baru, 'dash', TRUE) . '_' . time();

        $this->load->library('upload', $config);
        
        $logo_merek = $merek->logo_merek; // Tetapkan logo lama secara default
        
        if ($this->upload->do_upload('logo_merek')) {
            $upload_data = $this->upload->data();
            $logo_merek = $upload_data['file_name'];
            
            // Hapus foto lama jika ada
            if ($merek->logo_merek && $merek->logo_merek != '0' && file_exists('./uploads/merek/' . $merek->logo_merek)) {
                unlink('./uploads/merek/' . $merek->logo_merek);
            }
        } else if ($_FILES['logo_merek']['error'] != 4) { // Error 4 berarti 'no file was uploaded'
            // Jika ada file yang diupload tapi gagal (bukan karena tidak ada file)
            $this->session->set_flashdata('error', 'Gagal mengupload logo: ' . $this->upload->display_errors());
            redirect('admin/merek/edit/' . $id);
            return;
        }
        
        $data = array(
            'nama_merek' => $nama_merek_baru,
            'logo_merek' => $logo_merek
        );
        
        if ($this->Merek_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Merek berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate merek');
        }
        
        redirect('admin/merek');
    }

    // --- DELETE: Menghapus data merek ---
    public function delete($id) {
        $merek = $this->Merek_model->get_by_id($id);
        
        if (!$merek) {
            $this->session->set_flashdata('error', 'Merek tidak ditemukan.');
            redirect('admin/merek');
            return;
        }

        // Hapus file logo terkait jika ada
        if ($merek->logo_merek && $merek->logo_merek != '0' && file_exists('./uploads/merek/' . $merek->logo_merek)) {
            unlink('./uploads/merek/' . $merek->logo_merek);
        }
            
        if ($this->Merek_model->delete($id)) {
            $this->session->set_flashdata('success', 'Merek berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus merek. Pastikan tidak ada mobil yang terkait dengan merek ini.');
        }
        
        redirect('admin/merek');
    }
}