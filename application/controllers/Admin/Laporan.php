<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth');
        }
        $this->load->model('Pemesanan_model');
        $this->load->model('Dashboard_model');
    }
    
    public function index() {
        $data['title'] = 'Laporan rental';
        
        // Default: 30 hari terakhir
        $start_date = $this->input->get('start_date') ? $this->input->get('start_date') : date('Y-m-d', strtotime('-30 days'));
        $end_date = $this->input->get('end_date') ? $this->input->get('end_date') : date('Y-m-d');
        $tipe_laporan = $this->input->get('tipe') ? $this->input->get('tipe') : 'transaksi';
        
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['tipe'] = $tipe_laporan;
        
        // Ambil data berdasarkan filter
        if ($tipe_laporan == 'transaksi') {
            $data['laporan'] = $this->get_laporan_transaksi($start_date, $end_date);
        } elseif ($tipe_laporan == 'pendapatan') {
            $data['laporan'] = $this->get_laporan_pendapatan($start_date, $end_date);
        } else {
            $data['laporan'] = [];
        }
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function print_laporan() {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $tipe_laporan = $this->input->get('tipe');
        
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['tipe'] = $tipe_laporan;
        
        if ($tipe_laporan == 'transaksi') {
            $data['laporan'] = $this->get_laporan_transaksi($start_date, $end_date);
            $this->load->view('admin/laporan/print_transaksi', $data);
        } elseif ($tipe_laporan == 'pendapatan') {
            $data['laporan'] = $this->get_laporan_pendapatan($start_date, $end_date);
            $this->load->view('admin/laporan/print_pendapatan', $data);
        }
    }
    
    private function get_laporan_transaksi($start, $end) {
        $this->db->select('p.*, c.nama as nama_customer, m.nama_mobil, m.plat');
        $this->db->from('pemesanan p');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->where('DATE(p.tanggal_pemesanan) >=', $start);
        $this->db->where('DATE(p.tanggal_pemesanan) <=', $end);
        $this->db->order_by('p.tanggal_pemesanan', 'DESC');
        return $this->db->get()->result();
    }
    
    private function get_laporan_pendapatan($start, $end) {
        // Group by date
        $this->db->select('DATE(tanggal_pemesanan) as tanggal, COUNT(*) as total_transaksi, SUM(total_harga) as pendapatan');
        $this->db->from('pemesanan');
        $this->db->where('DATE(tanggal_pemesanan) >=', $start);
        $this->db->where('DATE(tanggal_pemesanan) <=', $end);
        $this->db->where_in('status_pemesanan', ['Selesai', 'Lunas', 'Aktif']);
        $this->db->group_by('DATE(tanggal_pemesanan)');
        $this->db->order_by('tanggal', 'ASC');
        return $this->db->get()->result();
    }
}
