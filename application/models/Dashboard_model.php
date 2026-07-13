<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get total customers
    public function get_total_customers() {
        return $this->db->count_all('customer');
    }

    // Get customer growth percentage from last month
    public function get_customer_growth() {
        $last_month = date('m', strtotime('-1 month'));
        $last_year = date('Y', strtotime('-1 month'));
        
        $this->db->where('MONTH(created_at)', $last_month);
        $this->db->where('YEAR(created_at)', $last_year);
        $last_month_count = $this->db->count_all_results('customer');
        
        $total_customers = $this->get_total_customers();
        if ($last_month_count == 0) return $total_customers > 0 ? 100 : 0;
        
        $growth = (($total_customers - $last_month_count) / $last_month_count) * 100;
        return round($growth, 1);
    }
    
    // Get total cars
    public function get_total_mobil() {
        return $this->db->count_all('mobil');
    }
    
    // Get total orders
    public function get_total_pemesanan() {
        return $this->db->count_all('pemesanan');
    }
    
    // Get total revenue (Sinkron dengan apa yang tampil di list: Lunas, Aktif, Selesai)
    public function get_total_revenue() {
        $this->db->select_sum('total_harga');
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $result = $this->db->get('pemesanan')->row();
        return $result->total_harga ?: 0;
    }

    // Get revenue growth percentage from last month
    public function get_revenue_growth() {
        $last_month = date('m', strtotime('-1 month'));
        $last_year = date('Y', strtotime('-1 month'));

        $this->db->select_sum('total_harga');
        $this->db->where('MONTH(tanggal_mulai)', $last_month);
        $this->db->where('YEAR(tanggal_mulai)', $last_year);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $last_month_revenue = $this->db->get('pemesanan')->row()->total_harga ?: 0;

        $current_month = date('m');
        $current_year = date('Y');
        $this->db->select_sum('total_harga');
        $this->db->where('MONTH(tanggal_mulai)', $current_month);
        $this->db->where('YEAR(tanggal_mulai)', $current_year);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $current_month_revenue = $this->db->get('pemesanan')->row()->total_harga ?: 0;

        if ($last_month_revenue == 0) return $current_month_revenue > 0 ? 100 : 0;
        
        $growth = (($current_month_revenue - $last_month_revenue) / $last_month_revenue) * 100;
        return round($growth, 1);
    }

    public function get_pending_orders_count() {
        $this->db->where('status_pemesanan', 'Pending');
        return $this->db->count_all_results('pemesanan');
    }
    
    // Get available cars count
    public function get_available_cars_count() {
        $this->db->where('status', 'Tersedia');
        return $this->db->count_all_results('mobil');
    }
    
    // Get rented cars count
    public function get_rented_cars_count() {
        $this->db->where('status', 'Disewa');
        return $this->db->count_all_results('mobil');
    }
    
    // Get recent orders (Semua pesanan terbaru)
    public function get_recent_orders($limit = 5) {
        $this->db->select('p.*, c.nama as nama_customer, m.nama_mobil');
        $this->db->from('pemesanan p');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->order_by('p.tanggal_pemesanan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // Get recent rentals (Hanya penyewaan yang aktif/lunas)
    public function get_recent_rentals($limit = 5, $filter = 'all') {
        $this->db->select('p.*, c.nama as nama_customer, m.nama_mobil');
        $this->db->from('pemesanan p');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->where_in('p.status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);

        // Apply Filter
        if ($filter == 'today') {
            $this->db->where('DATE(p.tanggal_pemesanan)', date('Y-m-d'));
        } elseif ($filter == 'week') {
            $this->db->where('YEARWEEK(p.tanggal_pemesanan, 1) = YEARWEEK(CURDATE(), 1)');
        } elseif ($filter == 'month') {
            $this->db->where('MONTH(p.tanggal_pemesanan)', date('m'));
            $this->db->where('YEAR(p.tanggal_pemesanan)', date('Y'));
        }

        $this->db->order_by('p.tanggal_mulai', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
    
    // Get monthly revenue (Sinkron dengan tabel pemesanan)
    public function get_monthly_revenue($year) {
        $this->db->select('MONTH(tanggal_mulai) as label, SUM(total_harga) as revenue');
        $this->db->from('pemesanan');
        $this->db->where('YEAR(tanggal_mulai)', $year);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $this->db->group_by('MONTH(tanggal_mulai)');
        $this->db->order_by('label', 'ASC');
        return $this->db->get()->result();
    }

    // Get daily revenue for a specific month
    public function get_daily_revenue($month, $year) {
        $this->db->select('DAY(tanggal_mulai) as label, SUM(total_harga) as revenue');
        $this->db->from('pemesanan');
        $this->db->where('MONTH(tanggal_mulai)', $month);
        $this->db->where('YEAR(tanggal_mulai)', $year);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $this->db->group_by('DAY(tanggal_mulai)');
        $this->db->order_by('label', 'ASC');
        return $this->db->get()->result();
    }

    // Get weekly revenue for a specific month 
    public function get_weekly_revenue($month, $year) {
        // Group by week of the month (approximate)
        $this->db->select('FLOOR((DAY(tanggal_mulai) - 1) / 7) + 1 as label, SUM(total_harga) as revenue');
        $this->db->from('pemesanan');
        $this->db->where('MONTH(tanggal_mulai)', $month);
        $this->db->where('YEAR(tanggal_mulai)', $year);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $this->db->group_by('label');
        $this->db->order_by('label', 'ASC');
        return $this->db->get()->result();
    }

    // Get annual revenue
    public function get_yearly_revenue() {
        $this->db->select('YEAR(tanggal_mulai) as label, SUM(total_harga) as revenue');
        $this->db->from('pemesanan');
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Selesai']);
        $this->db->group_by('YEAR(tanggal_mulai)');
        $this->db->order_by('label', 'ASC');
        $this->db->limit(5); // Last 5 years
        return $this->db->get()->result();
    }
}
?>