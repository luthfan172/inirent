<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobil_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // 1. FUNGSI UNTUK ADMIN INDEX (SUDAH DIKOREKSI ALIAS)
    public function get_all_mobil() {
        // Menggunakan ALIAS 'AS merek' agar kompatibel dengan $car->merek di index.php
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek'); 
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        $this->db->order_by('mobil.id_mobil', 'ASC');
        return $this->db->get()->result();
    }
    
    // 2. FUNGSI UNTUK DETAIL MOBIL (SUDAH DIKOREKSI JOIN DAN ALIAS)
    public function get_mobil_by_id($id_mobil) {
        // Menggunakan JOIN agar nama merek tersedia di halaman detail
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek'); 
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        $this->db->where('mobil.id_mobil', $id_mobil);
        return $this->db->get()->row();
    }

    // 3. FUNGSI UNTUK FILTER MOBIL (KOREKSI UTAMA, MENGATASI ERROR)
    public function get_filtered_mobil($search = null, $type = null, $brand = null, $max_price = null, $sort = null) {
        $today = date('Y-m-d');
        
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek');
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        
        // Filter 1: Status harus 'Tersedia'
        $this->db->where('mobil.status', 'Tersedia');
        
        // Filter 2: Tidak ada booking aktif pada hari ini (Server-side check)
        // Menyertakan status: Lunas, Aktif, Pending, Booking, dan Diproses
        $this->db->where("mobil.id_mobil NOT IN (
            SELECT id_mobil FROM pemesanan 
            WHERE status_pemesanan IN ('Lunas', 'Aktif', 'Pending', 'Booking', 'Diproses') 
            AND (CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai)
        )", NULL, FALSE);

        if ($search) {
            $this->db->group_start();
            $this->db->like('mobil.nama_mobil', $search);
            // KOREKSI: Menggunakan kolom merek.nama_merek
            $this->db->or_like('merek.nama_merek', $search); 
            $this->db->or_like('mobil.deskripsi', $search);
            $this->db->group_end();
        }

        if ($brand) {
            // KOREKSI: Menggunakan kolom merek.nama_merek
            $this->db->where('merek.nama_merek', $brand);
        }

        if ($max_price) {
            $this->db->where('mobil.harga_sewa <=', $max_price);
        }

        // Sorting
        if ($sort == 'price_low') {
            $this->db->order_by('mobil.harga_sewa', 'ASC');
        } elseif ($sort == 'price_high') {
            $this->db->order_by('mobil.harga_sewa', 'DESC');
        } elseif ($sort == 'newest') {
            $this->db->order_by('mobil.tahun', 'DESC');
        } elseif ($sort == 'oldest') {
            $this->db->order_by('mobil.tahun', 'ASC');
        } else {
            $this->db->order_by('mobil.id_mobil', 'DESC');
        }

        // Ubah get('mobil') menjadi get() karena sudah didefinisikan di atas (from)
        return $this->db->get()->result();
    }

    // 4. FUNGSI UNTUK SIMILAR MOBIL (LAMA - HANYA BERDASARKAN MEREK)
    public function get_similar_mobil($brand, $exclude_id, $limit = 4) {
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek');
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        $this->db->where('merek.nama_merek', $brand); 
        $this->db->where('mobil.id_mobil !=', $exclude_id);
        $this->db->where('mobil.status', 'Tersedia');
        $this->db->order_by('rand()');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    // 5. FUNGSI REKOMENDASI CONTENT-BASED FILTERING (BARU)
    public function get_recommendations($current_car, $limit = 4) {
        // Ambil semua mobil tersedia kecuali yang sedang dibuka
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek');
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        $this->db->where('mobil.id_mobil !=', $current_car->id_mobil);
        $this->db->where('mobil.status', 'Tersedia');
        $all_cars = $this->db->get()->result();

        foreach ($all_cars as $car) {
            $score = 0;

            // 1. Kemiripan Merek (Bobot Tinggi: 10)
            if ($car->id_merek == $current_car->id_merek) {
                $score += 10;
            }

            // 2. Kemiripan Transmisi (Bobot: 8)
            if ($car->transmisi == $current_car->transmisi) {
                $score += 8;
            }

            // 3. Kemiripan Kapasitas (Bobot: 7)
            if ($car->kapasitas == $current_car->kapasitas) {
                $score += 7;
            }

            // 4. Kemiripan Bahan Bakar (Bobot: 5)
            if ($car->bahan_bakar == $current_car->bahan_bakar) {
                $score += 5;
            }

            // 5. Kemiripan Harga (Rentang 20%, Bobot: 6)
            $price_diff = abs($car->harga_sewa - $current_car->harga_sewa);
            $max_diff = $current_car->harga_sewa * 0.25; // Toleransi 25%
            if ($price_diff <= $max_diff) {
                $score += 6;
            }

            $car->similarity_score = $score;
        }

        // Filter: Hanya ambil mobil yang kemiripannya >= 50% (Min 18 poin dari total 36)
        $all_cars = array_filter($all_cars, function($car) {
            return $car->similarity_score >= 18;
        });

        // Urutkan berdasarkan skor tertinggi ke terendah
        usort($all_cars, function($a, $b) {
            return $b->similarity_score <=> $a->similarity_score;
        });

        // Ambil sejumlah limit
        return array_slice($all_cars, 0, $limit);
    }
    
    // === FUNGSI LAINNYA TIDAK BERUBAH ===
    
    // Get available mobil
    public function get_available_mobil() {
        $this->db->select('mobil.*, merek.nama_merek AS merek, merek.logo_merek');
        $this->db->from('mobil');
        $this->db->join('merek', 'merek.id_merek = mobil.id_merek', 'left');
        $this->db->where('mobil.status', 'Tersedia');
        
        // Filter subquery: Sembunyikan jika ada booking aktif hari ini
        $this->db->where("mobil.id_mobil NOT IN (
            SELECT id_mobil FROM pemesanan 
            WHERE status_pemesanan IN ('Lunas', 'Aktif', 'Pending', 'Booking', 'Diproses') 
            AND (CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai)
        )", NULL, FALSE);
        
        return $this->db->get()->result();
    }
    
    // Add new car
    public function add_mobil($data) {
        $this->db->insert('mobil', $data);
        return $this->db->insert_id();
    }
    
    // Update car
    public function update_mobil($id_mobil, $data) {
        $this->db->where('id_mobil', $id_mobil);
        return $this->db->update('mobil', $data);
    }
    
    // Delete car
    public function delete_mobil($id_mobil) {
        $this->db->where('id_mobil', $id_mobil);
        return $this->db->delete('mobil');
    }
    
    // Update car status
    public function update_status($id_mobil, $status) {
        $this->db->where('id_mobil', $id_mobil);
        return $this->db->update('mobil', array('status' => $status));
    }

    public function has_active_booking($id_mobil) {
        $this->db->where('id_mobil', $id_mobil);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Pending', 'Booking', 'Diproses']);
        $this->db->where("(CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai)", NULL, FALSE);
        $query = $this->db->get('pemesanan');
        return $query->num_rows() > 0;
    }

    public function has_upcoming_booking($id_mobil) {
        $this->db->where('id_mobil', $id_mobil);
        $this->db->where_in('status_pemesanan', ['Lunas', 'Aktif', 'Pending', 'Booking', 'Diproses']);
        $this->db->where("tanggal_selesai >= CURDATE()", NULL, FALSE);
        $query = $this->db->get('pemesanan');
        return $query->num_rows() > 0;
    }
}