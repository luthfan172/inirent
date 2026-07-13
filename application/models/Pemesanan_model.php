<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get all orders with optional filter
    public function get_all_pemesanan($filter = 'all') {
        $this->db->select('p.*, c.nama as nama_customer, m.nama_mobil, mrk.nama_merek as merek');
        $this->db->from('pemesanan p');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->join('merek mrk', 'm.id_merek = mrk.id_merek', 'left');

        // Apply Filter
        // Apply Filter
        if ($filter == 'today') {
            $today = date('Y-m-d');
            $this->db->where('DATE(p.tanggal_pemesanan)', $today);
        } elseif ($filter == 'week') {
            // Monday of this week
            $start_week = date('Y-m-d', strtotime('monday this week'));
            // Sunday of this week
            $end_week = date('Y-m-d', strtotime('sunday this week'));
            
            $this->db->where('DATE(p.tanggal_pemesanan) >=', $start_week);
            $this->db->where('DATE(p.tanggal_pemesanan) <=', $end_week);
        } elseif ($filter == 'month') {
            $month = date('m');
            $year = date('Y');
            $this->db->where('MONTH(p.tanggal_pemesanan)', $month);
            $this->db->where('YEAR(p.tanggal_pemesanan)', $year);
        }

        $this->db->order_by('p.tanggal_pemesanan', 'DESC');
        $orders = $this->db->get()->result();

        // Calculate denda for active orders
        foreach ($orders as $order) {
            if ($order->status_pemesanan == 'Aktif') {
                $now = new DateTime();
                $end = new DateTime($order->tanggal_selesai);
                if ($now > $end) {
                    $diff = $end->diff($now);
                    $total_hours = ($diff->days * 24) + $diff->h;
                    if ($total_hours >= 1) {
                        $order->denda_telat = $total_hours * 200000;
                    } else {
                        $order->denda_telat = 0;
                    }
                } else {
                    $order->denda_telat = 0;
                }
            } else {
                $order->denda_telat = (isset($order->denda)) ? $order->denda : 0;
            }
        }

        return $orders;
    }
    
    // Get orders by customer ID
    public function get_pemesanan_by_customer($id_customer) {
        $this->db->select('p.*, m.nama_mobil, mrk.nama_merek as merek, m.foto, m.plat, m.harga_sewa');
        $this->db->from('pemesanan p');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->join('merek mrk', 'm.id_merek = mrk.id_merek', 'left');
        $this->db->where('p.id_customer', $id_customer);
        $this->db->order_by('p.tanggal_pemesanan', 'DESC');
        $orders = $this->db->get()->result();

        foreach ($orders as $order) {
            if ($order->status_pemesanan == 'Aktif') {
                $now = new DateTime();
                $end = new DateTime($order->tanggal_selesai);
                if ($now > $end) {
                    $diff = $end->diff($now);
                    $total_hours = ($diff->days * 24) + $diff->h;
                    if ($total_hours >= 1) {
                        $order->denda_telat = $total_hours * 200000;
                    } else {
                        $order->denda_telat = 0;
                    }
                } else {
                    $order->denda_telat = 0;
                }
            } else {
                $order->denda_telat = 0;
            }
        }
        return $orders;
    }
    
    // Get order by ID
    public function get_pemesanan_by_id($id_pemesanan) {
        $this->db->select('p.*, c.nama as nama_customer, c.email, c.no_telepon, m.nama_mobil, mrk.nama_merek as merek, m.plat, m.harga_sewa');
        $this->db->from('pemesanan p');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        $this->db->join('mobil m', 'p.id_mobil = m.id_mobil');
        $this->db->join('merek mrk', 'm.id_merek = mrk.id_merek', 'left');
        $this->db->where('p.id_pemesanan', $id_pemesanan);
        $order = $this->db->get()->row();

        if ($order && $order->status_pemesanan == 'Aktif') {
            $now = new DateTime();
            $end = new DateTime($order->tanggal_selesai);
            
            if ($now > $end) {
                $diff = $end->diff($now);
                $total_hours = ($diff->days * 24) + $diff->h;
                // Hanya hitung denda jika sudah lewat 1 jam (keringanan 1 jam)
                if ($total_hours >= 1) {
                    $order->denda_telat = $total_hours * 200000;
                } else {
                    $order->denda_telat = 0;
                }
            } else {
                $order->denda_telat = 0;
            }
        } else {
            if ($order) $order->denda_telat = (isset($order->denda)) ? $order->denda : 0;
        }

        return $order;
    }
    
    // Add new order
    public function add_pemesanan($data) {
        $this->db->insert('pemesanan', $data);
        return $this->db->insert_id();
    }
    
    // Update order
    public function update_pemesanan($id_pemesanan, $data) {
        $this->db->where('id_pemesanan', $id_pemesanan);
        return $this->db->update('pemesanan', $data);
    }
    
    // Delete order
    public function delete_pemesanan($id_pemesanan) {
        // Hapus data pembayaran terkait terlebih dahulu (Integritas Data)
        $this->db->where('id_pemesanan', $id_pemesanan);
        $this->db->delete('pembayaran');

        $this->db->where('id_pemesanan', $id_pemesanan);
        return $this->db->delete('pemesanan');
    }
    
    // Get count by status
    public function count_by_status($status) {
        $this->db->where('status_pemesanan', $status);
        return $this->db->count_all_results('pemesanan');
    }

    public function count_by_status_any($statuses) {
        $this->db->where_in('status_pemesanan', $statuses);
        return $this->db->count_all_results('pemesanan');
    }

    public function count_by_status_all() {
        return $this->db->count_all('pemesanan');
    }

    // Tambahkan fungsi ini di Pemesanan_model
public function count_customer_orders($id_customer) {
    $this->db->where('id_customer', $id_customer);
    return $this->db->count_all_results('pemesanan');
}

    public function count_customer_orders_by_status($id_customer, $status) {
        $this->db->where('id_customer', $id_customer);
        if (is_array($status)) {
            $this->db->where_in('status_pemesanan', $status);
        } else {
            $this->db->where('status_pemesanan', $status);
        }
        return $this->db->count_all_results('pemesanan');
    }

    /**
     * Cek apakah mobil tersedia pada tanggal tertentu
     */
    public function check_availability($id_mobil, $start_date, $end_date) {
        $this->db->where('id_mobil', $id_mobil);
        $this->db->where_in('status_pemesanan', ['Pending', 'Lunas', 'Aktif', 'Booking', 'Diproses']);
        $this->db->group_start();
            $this->db->where("('$start_date' < tanggal_selesai AND '$end_date' > tanggal_mulai)", NULL, FALSE);
        $this->db->group_end();
        
        $query = $this->db->get('pemesanan');
        return $query->num_rows() == 0;
    }

    /**
     * Cek ketersediaan untuk edit (mengabaikan ID pesanan saat ini)
     */
    public function check_availability_exclude($id_mobil, $start_date, $end_date, $exclude_id) {
        $this->db->where('id_mobil', $id_mobil);
        $this->db->where('id_pemesanan !=', $exclude_id);
        $this->db->where_in('status_pemesanan', ['Pending', 'Lunas', 'Aktif', 'Booking', 'Diproses']);
        $this->db->group_start();
            $this->db->where("('$start_date' < tanggal_selesai AND '$end_date' > tanggal_mulai)", NULL, FALSE);
        $this->db->group_end();
        
        $query = $this->db->get('pemesanan');
        return $query->num_rows() == 0;
    }

    /**
     * Otomatis membatalkan pesanan yang lewat batas waktu (24 jam)
     * Sinkronisasi Status Mobil & Pesanan
     */
    public function auto_expire_bookings() {
        $yesterday = date('Y-m-d H:i:s', strtotime('-24 hours'));
        
        // Cari pesanan pending yang sudah lewat 24 jam
        $this->db->where('status_pemesanan', 'Pending');
        $this->db->where('tanggal_pemesanan <', $yesterday);
        $expired_orders = $this->db->get('pemesanan')->result();
        
        foreach($expired_orders as $order) {
            // 1. Update status pesanan ke Expired
            $this->db->where('id_pemesanan', $order->id_pemesanan);
            $this->db->update('pemesanan', ['status_pemesanan' => 'Expired']);

            // 1.5 Update status pembayaran jika ada
            $this->db->where('id_pemesanan', $order->id_pemesanan);
            $this->db->update('pembayaran', ['status' => 'expire']);
            
            // 2. Kembalikan status mobil ke Tersedia (JIKA tidak ada booking aktif lain)
            // Cek apakah mobil ini punya booking aktif lain tepat di hari ini
            $this->load->model('Mobil_model');
            if (!$this->Mobil_model->has_active_booking($order->id_mobil)) {
                $this->Mobil_model->update_status($order->id_mobil, 'Tersedia');
            }
        }
        return count($expired_orders);
    }

    /**
     * Otomatis mengaktifkan pesanan yang sudah Lunas dan waktu sewanya sudah mulai
     */
    public function auto_activate_orders() {
        $now = date('Y-m-d H:i:s'); 

        // Cari pesanan Lunas yang waktu mulai sudah tiba
        $this->db->where('status_pemesanan', 'Lunas');
        $this->db->where('tanggal_mulai <=', $now);
        $orders_to_activate = $this->db->get('pemesanan')->result();

        foreach($orders_to_activate as $order) {
            // Update status pesanan ke Aktif
            $this->db->where('id_pemesanan', $order->id_pemesanan);
            $this->db->update('pemesanan', ['status_pemesanan' => 'Aktif']);

            // Pastikan mobil masih dalam status Disewa
            $this->load->model('Mobil_model');
            $this->Mobil_model->update_status($order->id_mobil, 'Disewa');
        }

        return count($orders_to_activate);
    }

    /**
     * Update denda untuk pesanan aktif yang terlambat
     */
    public function update_overdue_fines() {
        $now = new DateTime();

        // Cari pesanan aktif yang sudah lewat waktu selesai
        $this->db->where('status_pemesanan', 'Aktif');
        $this->db->where('tanggal_selesai <', $now->format('Y-m-d H:i:s'));
        $overdue_orders = $this->db->get('pemesanan')->result();

        $updated_count = 0;
        foreach($overdue_orders as $order) {
            $end = new DateTime($order->tanggal_selesai);

            if ($now > $end) {
                $diff = $end->diff($now);
                $total_hours = ($diff->days * 24) + $diff->h;

                if ($total_hours >= 1) {
                    $denda = $total_hours * 200000;

                    // Update denda di database
                    $this->db->where('id_pemesanan', $order->id_pemesanan);
                    $this->db->update('pemesanan', ['denda' => $denda]);
                    $updated_count++;
                }
            }
        }

        return $updated_count;
    }
}
?>