<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Pembayaran_model');
        $this->load->model('Pemesanan_model');
        
        // Check if admin is logged in
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
    }
    
    public function index() {
        $filter = $this->input->get('filter') ? $this->input->get('filter') : 'all';
        $data['title'] = 'Management Pembayaran';
        $data['current_filter'] = $filter;
        $data['pembayaran'] = $this->Pembayaran_model->get_all_pembayaran($filter);
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pembayaran/index', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function detail($id) {
        $data['title'] = 'Detail Pembayaran';
        $data['pembayaran'] = $this->Pembayaran_model->get_pembayaran_by_id($id);
        
        if (!$data['pembayaran']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pembayaran/detail', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function verify($id) {
        $pembayaran = $this->Pembayaran_model->get_pembayaran_by_id($id);
        
        if ($pembayaran) {
            // Update payment status
            $data = array(
                'status' => 'Terverifikasi'
            );
            
            if ($this->Pembayaran_model->update_pembayaran($id, $data)) {
                // Update order status
                $this->Pemesanan_model->update_pemesanan($pembayaran->id_pemesanan, array('status_pemesanan' => 'Diproses'));
                
                $this->session->set_flashdata('success', 'Pembayaran berhasil diverifikasi');
            } else {
                $this->session->set_flashdata('error', 'Gagal memverifikasi pembayaran');
            }
        }
        
        redirect('admin/pembayaran');
    }
    
    public function reject($id) {
        $pembayaran = $this->Pembayaran_model->get_pembayaran_by_id($id);
        
        if ($pembayaran) {
            // Update payment status
            $data = array(
                'status' => 'Dibatalkan'
            );
            
            if ($this->Pembayaran_model->update_pembayaran($id, $data)) {
                // Update order status
                $this->Pemesanan_model->update_pemesanan($pembayaran->id_pemesanan, array('status_pemesanan' => 'Dibatalkan'));
                
                // Kembalikan status mobil ke 'Tersedia' jika tidak ada booking lain
                $booking = $this->Pemesanan_model->get_pemesanan_by_id($pembayaran->id_pemesanan);
                $this->load->model('Mobil_model');
                if (!$this->Mobil_model->has_active_booking($booking->id_mobil)) {
                    $this->Mobil_model->update_status($booking->id_mobil, 'Tersedia');
                }

                $this->session->set_flashdata('success', 'Pembayaran dan Pesanan berhasil dibatalkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal membatalkan pembayaran');
            }
        }
        
        redirect('admin/pembayaran');
    }
}
?>