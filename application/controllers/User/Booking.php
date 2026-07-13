<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mobil_model');
        $this->load->model('Pemesanan_model');
        $this->load->model('Customer_model');
        $this->load->library('session');
        $this->load->library('form_validation');

        if (!$this->session->userdata('customer_logged_in')) {
            redirect('user/auth/login');
        }
    }
    
    public function index($id_mobil) {
        $car = $this->Mobil_model->get_mobil_by_id($id_mobil);

        if (!$car || $car->status != 'Tersedia') {
            $this->session->set_flashdata('error', 'Mobil tidak tersedia untuk disewa');
            redirect('cars');
        }

        $customer_id = $this->session->userdata('customer_id');
        $customer = $this->Customer_model->get_by_id($customer_id);

        $data['title'] = 'Booking - ' . $car->nama_mobil;
        $data['car'] = $car;
        $data['customer'] = $customer;
        $data['start_date'] = $this->input->get('start_date');
        $data['start_time'] = $this->input->get('start_time');
        $data['paket'] = $this->input->get('paket');

        $this->load->view('user/templates/header', $data);
        $this->load->view('user/booking/index', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function process() {
        $this->form_validation->set_rules('id_mobil', 'Mobil', 'required');
        $this->form_validation->set_rules('tanggal_mulai', 'Tanggal Mulai', 'required');
        $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
        $this->form_validation->set_rules('paket', 'Paket Sewa', 'required');
        $this->form_validation->set_rules('nama_pemesan', 'Nama Pemesan', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', 'Data booking tidak lengkap');
            redirect('user/mobil/detail');
        }

        // Cek Apakah User Sudah Punya KTP
        $customer_id = $this->session->userdata('customer_id');
        $customer = $this->Customer_model->get_by_id($customer_id);

        if (empty($customer->foto_ktp)) {
            $this->session->set_flashdata('error', 'Mohon maaf, Anda wajib mengupload <b>Foto KTP</b> terlebih dahulu sebelum melakukan penyewaan mobil. Silakan lengkapi profil Anda.');
            redirect('user/profile/edit');
            return;
        }
        
        $id_mobil = $this->input->post('id_mobil');
        $car = $this->Mobil_model->get_mobil_by_id($id_mobil);
        
        if (!$car) {
            $this->session->set_flashdata('error', 'Mobil tidak ditemukan');
            redirect('user/mobil/detail');
        }
        
        $paket = $this->input->post('paket');
        $tgl_mulai = $this->input->post('tanggal_mulai');
        $jam_mulai = $this->input->post('jam_mulai');
        
        $start_datetime = $tgl_mulai . ' ' . $jam_mulai . ':00';
        $start = new DateTime($start_datetime);
        $end = clone $start;
        
        if ($paket == 'Setengah Hari') {
            $end->modify('+12 hours');
            $total_harga = $car->harga_sewa * 0.5;
        } else {
            $end->modify('+24 hours');
            $total_harga = $car->harga_sewa;
        }
        
        $tanggal_selesai = $end->format('Y-m-d H:i:s');
        
        $is_available = $this->Pemesanan_model->check_availability($id_mobil, $start_datetime, $tanggal_selesai);
        
        if (!$is_available) {
            $this->session->set_flashdata('error', 'Mohon maaf, mobil ini sudah dipesan oleh orang lain pada rentang waktu tersebut.');
            redirect('user/mobil/detail/' . $id_mobil);
            return;
        }

        $booking_data = array(
            'id_customer' => $customer_id,
            'id_mobil' => $id_mobil,
            'tanggal_pemesanan' => date('Y-m-d H:i:s'),
            'tanggal_mulai' => $start_datetime,
            'tanggal_selesai' => $tanggal_selesai,
            'paket' => $paket,
            'total_harga' => $total_harga,
            'status_pemesanan' => 'Pending',
            'catatan' => $this->input->post('catatan'),
            'lokasi_jemput' => $this->input->post('lokasi_jemput'),
            'metode_bayar' => $this->input->post('metode_bayar')
        );
        
        $booking_id = $this->Pemesanan_model->add_pemesanan($booking_data);
        
        if ($booking_id) {
            $this->Mobil_model->update_status($id_mobil, 'Booking');
            redirect('user/booking/konfirmasi/' . $booking_id);
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat booking');
            redirect('user/mobil/detail/' . $id_mobil);
        }
    }
    
    public function extend($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        $data['booking'] = $booking;
        $data['title'] = 'Perpanjang Sewa';
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/booking/extend', $data);
        $this->load->view('user/templates/footer');
    }

    public function extend_process($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        $paket = $this->input->get('paket');
        if (!$paket) {
            $this->session->set_flashdata('error', 'Paket perpanjangan tidak ditemukan.');
            redirect('user/profile/orders');
            return;
        }

        // Hitung tambahan waktu
        $current_end = new DateTime($booking->tanggal_selesai);
        $new_end = clone $current_end;

        if ($paket == 'Setengah Hari') {
            $new_end->modify('+12 hours');
            $tambahan_harga = $booking->harga_sewa * 0.5;
        } else {
            $new_end->modify('+24 hours');
            $tambahan_harga = $booking->harga_sewa;
        }

        $new_end_str = $new_end->format('Y-m-d H:i:s');

        // Cek ketersediaan
        if (!$this->Pemesanan_model->check_availability_exclude($booking->id_mobil, $booking->tanggal_selesai, $new_end_str, $id)) {
            $this->session->set_flashdata('error', 'Maaf, mobil ini sudah dibooking orang lain. Perpanjangan tidak tersedia.');
            redirect('user/profile/orders');
            return;
        }

        $update_data = [
            'tanggal_selesai' => $new_end_str,
            'total_harga' => $booking->total_harga + $tambahan_harga
        ];

        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            $this->session->set_flashdata('success', 'Perpanjangan waktu berhasil! Total pembayaran: Rp ' . number_format($tambahan_harga, 0, ',', '.'));
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses perpanjangan waktu.');
        }

        redirect('user/profile/orders');
    }

    public function pay_fine($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        // Cek apakah ada denda
        if ($booking->denda_telat <= 0) {
            $this->session->set_flashdata('error', 'Tidak ada denda yang perlu dibayar.');
            redirect('user/profile/orders');
            return;
        }

        $data['title'] = 'Bayar Denda';
        $data['booking'] = $booking;
        $data['car'] = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);

        $this->load->view('user/templates/header', $data);
        $this->load->view('user/booking/pay_fine', $data);
        $this->load->view('user/templates/footer');
    }

    public function process_fine_payment($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        if ($booking->denda_telat <= 0) {
            $this->session->set_flashdata('error', 'Tidak ada denda yang perlu dibayar.');
            redirect('user/profile/orders');
            return;
        }

        // Simpan denda ke database dan update status
        $update_data = [
            'denda' => $booking->denda_telat,
            'status_pemesanan' => 'Selesai' // Tandai sebagai selesai setelah bayar denda
        ];

        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            // Update status mobil kembali ke Tersedia
            $this->Mobil_model->update_status($booking->id_mobil, 'Tersedia');

            $this->session->set_flashdata('success', 'Denda berhasil dibayar. Terima kasih telah menggunakan layanan kami.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses pembayaran denda.');
        }

        redirect('user/profile/orders');
    }

    public function perpanjang_dengan_denda($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        $paket = $this->input->post('paket');
        if (!$paket) {
            $data['booking'] = $booking;
            $data['title'] = 'Perpanjang Sewa + Bayar Denda';
            $this->load->view('user/templates/header', $data);
            $this->load->view('user/booking/perpanjang_dengan_denda', $data);
            $this->load->view('user/templates/footer');
            return;
        }

        // Hitung tambahan waktu
        $current_end = new DateTime($booking->tanggal_selesai);
        $new_end = clone $current_end;

        if ($paket == 'Setengah Hari') {
            $new_end->modify('+12 hours');
            $tambahan_harga = $booking->harga_sewa * 0.5;
        } else {
            $new_end->modify('+24 hours');
            $tambahan_harga = $booking->harga_sewa;
        }

        $new_end_str = $new_end->format('Y-m-d H:i:s');

        // Cek ketersediaan
        if (!$this->Pemesanan_model->check_availability_exclude($booking->id_mobil, $booking->tanggal_selesai, $new_end_str, $id)) {
            $this->session->set_flashdata('error', 'Maaf, mobil ini sudah dibooking orang lain. Perpanjangan tidak tersedia.');
            redirect('user/profile/orders');
            return;
        }

        // Hitung total pembayaran: tambahan waktu + denda
        $total_pembayaran = $tambahan_harga + $booking->denda_telat;

        $update_data = [
            'tanggal_selesai' => $new_end_str,
            'total_harga' => $booking->total_harga + $tambahan_harga,
            'denda' => 0, // Reset denda karena sudah dibayar
            'status_pemesanan' => 'Aktif' // Tetap aktif karena diperpanjang
        ];

        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            $this->session->set_flashdata('success', 'Perpanjangan waktu dan pembayaran denda berhasil! Total pembayaran: Rp ' . number_format($total_pembayaran, 0, ',', '.'));
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses perpanjangan dan pembayaran denda.');
        }

        redirect('user/profile/orders');
    }

    public function perpanjang_dengan_denda_proses($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        $paket = $this->input->get('paket');
        if (!$paket) {
            $this->session->set_flashdata('error', 'Paket perpanjangan tidak ditemukan.');
            redirect('user/profile/orders');
            return;
        }

        // Hitung tambahan waktu
        $current_end = new DateTime($booking->tanggal_selesai);
        $new_end = clone $current_end;

        if ($paket == 'Setengah Hari') {
            $new_end->modify('+12 hours');
            $tambahan_harga = $booking->harga_sewa * 0.5;
        } else {
            $new_end->modify('+24 hours');
            $tambahan_harga = $booking->harga_sewa;
        }

        $new_end_str = $new_end->format('Y-m-d H:i:s');

        // Cek ketersediaan
        if (!$this->Pemesanan_model->check_availability_exclude($booking->id_mobil, $booking->tanggal_selesai, $new_end_str, $id)) {
            $this->session->set_flashdata('error', 'Maaf, mobil ini sudah dibooking orang lain. Perpanjangan tidak tersedia.');
            redirect('user/profile/orders');
            return;
        }

        // Hitung total pembayaran: tambahan waktu + denda
        $total_pembayaran = $tambahan_harga + $booking->denda_telat;

        $update_data = [
            'tanggal_selesai' => $new_end_str,
            'total_harga' => $booking->total_harga + $tambahan_harga,
            'denda' => 0, // Reset denda karena sudah dibayar
            'status_pemesanan' => 'Aktif' // Tetap aktif karena diperpanjang
        ];

        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            $this->session->set_flashdata('success', 'Perpanjangan waktu dan pembayaran denda berhasil! Total pembayaran: Rp ' . number_format($total_pembayaran, 0, ',', '.'));
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses perpanjangan dan pembayaran denda.');
        }

        redirect('user/profile/orders');
    }

    public function pay_fine_process($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404(); return;
        }

        if ($booking->denda_telat <= 0) {
            $this->session->set_flashdata('error', 'Tidak ada denda yang perlu dibayar.');
            redirect('user/profile/orders');
            return;
        }

        $update_data = [
            'denda' => 0, // Reset denda karena sudah dibayar
            'status_pemesanan' => 'Aktif' // Tetap aktif karena denda sudah dibayar
        ];

        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            $this->session->set_flashdata('success', 'Pembayaran denda berhasil! Denda sebesar Rp ' . number_format($booking->denda_telat, 0, ',', '.') . ' telah dibayar.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memproses pembayaran denda.');
        }

        redirect('user/profile/orders');
    }

    public function cancel($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        
        // Cek apakah pesanan ada dan milik user tersebut
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            $this->session->set_flashdata('error', 'Pesanan tidak ditemukan.');
            redirect('user/profile/orders');
            return;
        }

        // Hanya boleh batal jika status 'Pending' atau 'Booking'
        if ($booking->status_pemesanan != 'Pending' && $booking->status_pemesanan != 'Booking') {
            $this->session->set_flashdata('error', 'Pesanan yang sudah diproses atau lunas tidak dapat dibatalkan.');
            redirect('user/profile/orders');
            return;
        }

        // Update status pemesanan
        $update_data = ['status_pemesanan' => 'Dibatalkan'];
        
        if ($this->Pemesanan_model->update_pemesanan($id, $update_data)) {
            // Update status pembayaran jika ada
            $this->load->model('Pembayaran_model');
            $this->Pembayaran_model->update_by_pemesanan($id, ['status' => 'cancel']);

            // Kembalikan status mobil ke 'Tersedia' jika tidak ada booking lain hari ini
            $this->load->model('Mobil_model');
            if (!$this->Mobil_model->has_active_booking($booking->id_mobil)) {
                $this->Mobil_model->update_status($booking->id_mobil, 'Tersedia');
            }
            $this->session->set_flashdata('success', 'Pesanan berhasil dibatalkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal membatalkan pesanan.');
        }
        
        redirect('user/profile/orders');
    }

    public function konfirmasi($id) {
        $booking = $this->Pemesanan_model->get_pemesanan_by_id($id);
        
        if (!$booking || $booking->id_customer != $this->session->userdata('customer_id')) {
            show_404();
            return;
        }

        $car = $this->Mobil_model->get_mobil_by_id($booking->id_mobil);
        
        $data['title'] = 'Konfirmasi Booking';
        $data['booking'] = $booking;
        $data['car'] = $car;
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/booking/konfirmasi', $data);
        $this->load->view('user/templates/footer');
    }
}
?>