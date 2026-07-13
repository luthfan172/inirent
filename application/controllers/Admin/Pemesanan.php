<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Pemesanan_model');
        $this->load->model('Mobil_model');
        $this->load->model('Customer_model');
        
        // Check if admin is logged in
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
    }
    
    public function index() {
        // Trigger sinkronisasi otomatis
        $this->Pemesanan_model->auto_expire_bookings();
        $this->Pemesanan_model->auto_activate_orders();
        $this->Pemesanan_model->update_overdue_fines();
        
        $filter = $this->input->get('filter') ? $this->input->get('filter') : 'all';
        $data['title'] = 'Management Pemesanan';
        $data['current_filter'] = $filter;
        $data['pemesanan'] = $this->Pemesanan_model->get_all_pemesanan($filter);
        $data['total_orders'] = $this->Pemesanan_model->count_by_status_all();
        $data['pending_orders'] = $this->Pemesanan_model->count_by_status('Pending');
        $data['processing_orders'] = $this->Pemesanan_model->count_by_status_any(['Lunas', 'Diproses', 'Aktif']);
        $data['completed_orders'] = $this->Pemesanan_model->count_by_status('Selesai');
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pemesanan/index', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function detail($id) {
        $this->load->model('Pembayaran_model');
        $data['title'] = 'Detail Pemesanan';
        $data['pemesanan'] = $this->Pemesanan_model->get_pemesanan_by_id($id);
        $data['pembayaran'] = $this->Pembayaran_model->get_pembayaran_by_pemesanan($id);
        
        if (!$data['pemesanan']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pemesanan/detail', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function edit($id) {
        $data['title'] = 'Edit Pemesanan';
        $data['pemesanan'] = $this->Pemesanan_model->get_pemesanan_by_id($id);
        
        if (!$data['pemesanan']) {
            show_404();
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pemesanan/edit', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function update($id) {
        $id_mobil = $this->input->post('id_mobil');
        $tgl_mulai = $this->input->post('tanggal_mulai');
        $jam_mulai = $this->input->post('jam_mulai');
        $paket = $this->input->post('paket');
        $status_baru = $this->input->post('status_pemesanan');

        $start_datetime = $tgl_mulai . ' ' . $jam_mulai . ':00';
        $start = new DateTime($start_datetime);
        $end = clone $start;
        
        if ($paket == 'Setengah Hari') {
            $end->modify('+12 hours');
        } else {
            $end->modify('+24 hours');
        }
        $tanggal_selesai = $end->format('Y-m-d H:i:s');

        // Proteksi: Cek ketersediaan mobil jika tanggal diubah atau status diaktifkan
        $pemesanan_lama = $this->Pemesanan_model->get_pemesanan_by_id($id);
        
        if (!$this->Pemesanan_model->check_availability_exclude($pemesanan_lama->id_mobil, $start_datetime, $tanggal_selesai, $id)) {
            $this->session->set_flashdata('error', 'Gagal: Mobil ini sudah dibooking oleh orang lain pada tanggal tersebut! Silakan pilih tanggal lain.');
            redirect('admin/pemesanan/edit/' . $id);
            return;
        }

        $data = array(
            'tanggal_mulai' => $start_datetime,
            'tanggal_selesai' => $tanggal_selesai,
            'paket' => $paket,
            'total_harga' => $this->input->post('total_harga'),
            'status_pemesanan' => $status_baru
        );

        // Jika diselesaikan, catat denda permanen
        if ($status_baru == 'Selesai') {
            $order_info = $this->Pemesanan_model->get_pemesanan_by_id($id);
            if ($order_info->denda_telat > 0) {
                $data['denda'] = $order_info->denda_telat;
            }
        }
        
        // Update car status if order status changes
        if ($pemesanan_lama->status_pemesanan != $status_baru) {
            // Sinkronisasi Status Pembayaran jika ada
            $this->load->model('Pembayaran_model');
            if (in_array($status_baru, ['Dibatalkan', 'Expired'])) {
                $this->Pembayaran_model->update_by_pemesanan($id, ['status' => 'Dibatalkan']);
            } elseif ($status_baru == 'Lunas') {
                $this->Pembayaran_model->update_by_pemesanan($id, ['status' => 'Success']);
            }

            if (in_array($status_baru, ['Selesai', 'Dibatalkan', 'Expired'])) {
                // Hanya bebaskan jika memang tidak ada booking 'Aktif' hari ini
                if (!$this->Mobil_model->has_active_booking($pemesanan_lama->id_mobil)) {
                    $this->Mobil_model->update_status($pemesanan_lama->id_mobil, 'Tersedia');
                }
            } elseif (in_array($status_baru, ['Lunas', 'Aktif'])) {
                $this->Mobil_model->update_status($pemesanan_lama->id_mobil, 'Disewa');
            } elseif (in_array($status_baru, ['Pending', 'Booking', 'Diproses'])) {
                $this->Mobil_model->update_status($pemesanan_lama->id_mobil, 'Booking');
            }
        }
        
        if ($this->Pemesanan_model->update_pemesanan($id, $data)) {
            $this->session->set_flashdata('success', 'Pemesanan berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate pemesanan');
        }
        
        redirect('admin/pemesanan');
    }
    
    public function create() {
        $data['title'] = 'Tambah Pemesanan';
        $data['customers'] = $this->Customer_model->get_all_customers();
        // Hanya tampilkan mobil yang sedang Tersedia atau Booking (bisa disewa untuk tanggal lain)
        $data['available_mobil'] = $this->Mobil_model->get_available_mobil(); 
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/pemesanan/tambah', $data);
        $this->load->view('admin/templates/footer');
    }

    public function store() {
        $id_mobil = $this->input->post('id_mobil');
        $tgl_mulai = $this->input->post('tanggal_mulai');
        $jam_mulai = $this->input->post('jam_mulai');
        $paket = $this->input->post('paket');
        $status_pemesanan = $this->input->post('status_pemesanan');

        $start_datetime = $tgl_mulai . ' ' . $jam_mulai . ':00';
        $start = new DateTime($start_datetime);
        $end = clone $start;
        
        if ($paket == 'Setengah Hari') {
            $end->modify('+12 hours');
        } else {
            $end->modify('+24 hours');
        }
        $tanggal_selesai = $end->format('Y-m-d H:i:s');

        // Validasi Ketersediaan
        if (!$this->Pemesanan_model->check_availability($id_mobil, $start_datetime, $tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Gagal: Mobil tidak tersedia pada tanggal tersebut.');
            redirect('admin/pemesanan/create');
            return;
        }

        $data = array(
            'id_customer' => $this->input->post('id_customer'),
            'id_mobil' => $id_mobil,
            'tanggal_mulai' => $start_datetime,
            'tanggal_selesai' => $tanggal_selesai,
            'paket' => $paket,
            'total_harga' => $this->input->post('total_harga'),
            'status_pemesanan' => $status_pemesanan,
            'tanggal_pemesanan' => date('Y-m-d H:i:s')
        );

        if ($this->Pemesanan_model->add_pemesanan($data)) {
            // Update Status Mobil sesuai Status Pesanan
            if (in_array($status_pemesanan, ['Lunas', 'Aktif'])) {
                $this->Mobil_model->update_status($id_mobil, 'Disewa');
            } elseif (in_array($status_pemesanan, ['Pending', 'Booking', 'Diproses'])) {
                $this->Mobil_model->update_status($id_mobil, 'Booking');
            }

            $this->session->set_flashdata('success', 'Pemesanan berhasil ditambahkan');
            redirect('admin/pemesanan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan pemesanan');
            redirect('admin/pemesanan/create');
        }
    }

    public function delete($id) {
        $pemesanan = $this->Pemesanan_model->get_pemesanan_by_id($id);
        
        if ($pemesanan) {
            // Hapus dulu
            if ($this->Pemesanan_model->delete_pemesanan($id)) {
                
                // Cek apakah mobil ini masih punya booking aktif lain
                if (!$this->Mobil_model->has_active_booking($pemesanan->id_mobil)) {
                    $this->Mobil_model->update_status($pemesanan->id_mobil, 'Tersedia');
                }

                $this->session->set_flashdata('success', 'Pemesanan berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus pemesanan');
            }
        }
        
        redirect('admin/pemesanan');
    }
}
?>