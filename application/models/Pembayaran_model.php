<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_all_pembayaran($filter = 'all') {
        // Gabungkan status pemesanan dan status pembayaran ke dalam satu kolom 'status' agar view tetap jalan
        // Jika status_pemesanan Dibatalkan, maka status final Dibatalkan.
        // Jika status_pemesanan Lunas, maka status final Success.
        $this->db->select('p.id_pemesanan, p.id_mobil, p.tanggal_pemesanan, p.total_harga as jumlah_bayar, p.status_pemesanan, 
                           pb.id_pembayaran, pb.id_transaksi, pb.id_transaksi_fine, pb.id_transaksi_extend_fine, pb.tanggal_bayar, pb.bukti_bayar, pb.payment_type,
                           c.nama as nama_customer,
                           CASE 
                            WHEN p.status_pemesanan = "Dibatalkan" THEN "Dibatalkan"
                            WHEN p.status_pemesanan = "Expired" THEN "Expired"
                            WHEN p.status_pemesanan = "Lunas" THEN "Success"
                            ELSE COALESCE(pb.status, "Pending")
                           END as status');
        
        // Add jenis_pembayaran as a separate select to avoid backtick issues
        $this->db->select('CASE 
                            WHEN pb.id_transaksi_fine IS NOT NULL AND pb.id_transaksi_extend_fine IS NOT NULL THEN "Perpanjangan + Denda"
                            WHEN pb.id_transaksi_fine IS NOT NULL THEN "Denda Keterlambatan"
                            WHEN pb.id_transaksi IS NOT NULL AND pb.id_transaksi LIKE "%EXTEND%" THEN "Perpanjangan Waktu"
                            WHEN pb.id_transaksi IS NOT NULL THEN "Sewa Mobil"
                            ELSE "Manual/Offline"
                           END as jenis_pembayaran', FALSE);
        $this->db->from('pemesanan p');
        $this->db->join('pembayaran pb', 'p.id_pemesanan = pb.id_pemesanan', 'left');
        $this->db->join('customer c', 'p.id_customer = c.id_customer');
        
        // Filter Logic
        if ($filter == 'pending') {
            $this->db->group_start();
            $this->db->where('p.status_pemesanan', 'Pending');
            $this->db->or_where('pb.status', 'Pending');
            $this->db->group_end();
        } elseif ($filter == 'verified') {
            $this->db->group_start();
            $this->db->where('p.status_pemesanan', 'Lunas');
            $this->db->or_where_in('pb.status', ['Terverifikasi', 'Success', 'settlement', 'capture']);
            $this->db->group_end();
        } elseif ($filter == 'rejected') {
            $this->db->group_start();
            $this->db->where('p.status_pemesanan', 'Dibatalkan');
            $this->db->or_where_in('pb.status', ['Dibatalkan', 'cancel', 'expire', 'Ditolak', 'Failure', 'deny']);
            $this->db->group_end();
        }

        $this->db->order_by('p.tanggal_pemesanan', 'DESC');
        return $this->db->get()->result();
    }
    
    // Get payment by order ID
    public function get_pembayaran_by_pemesanan($id_pemesanan) {
        $this->db->where('id_pemesanan', $id_pemesanan);
        return $this->db->get('pembayaran')->row();
    }
    
    // Get payment by ID
    public function get_pembayaran_by_id($id_pembayaran) {
        return $this->db->get_where('pembayaran', array('id_pembayaran' => $id_pembayaran))->row();
    }
    
    // Add new payment
    public function add_pembayaran($data) {
        return $this->db->insert('pembayaran', $data);
    }
    
    // Update payment
    public function update_pembayaran($id_pembayaran, $data) {
        $this->db->where('id_pembayaran', $id_pembayaran);
        return $this->db->update('pembayaran', $data);
    }

    public function update_by_pemesanan($id_pemesanan, $data) {
        $this->db->where('id_pemesanan', $id_pemesanan);
        return $this->db->update('pembayaran', $data);
    }
    
    // Delete payment
    public function delete_pembayaran($id_pembayaran) {
        $this->db->where('id_pembayaran', $id_pembayaran);
        return $this->db->delete('pembayaran');
    }
    
    // Check if order already paid
    public function check_pembayaran_exists($id_pemesanan) {
        $this->db->where('id_pemesanan', $id_pemesanan);
        $query = $this->db->get('pembayaran');
        return $query->num_rows() > 0;
    }
}
?>