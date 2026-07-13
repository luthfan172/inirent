<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        $this->load->library('session'); 
        $this->load->helper('url');         
        $this->load->model('Dashboard_model');
        $this->load->model('Admin_model');
        $this->load->model('Pemesanan_model');
        
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth'); // This function is now defined
        }
    }
    
    public function index() {
        // Trigger sinkronisasi otomatis: Batalkan pesanan pending yang kedaluwarsa (>24 jam)
        $this->Pemesanan_model->auto_expire_bookings();
        
        // Trigger aktivasi otomatis: Aktifkan pesanan Lunas yang waktu sewanya sudah mulai
        $this->Pemesanan_model->auto_activate_orders();
        
        // Update denda untuk pesanan aktif yang terlambat
        $this->Pemesanan_model->update_overdue_fines();
        
        $data['title'] = 'Dashboard Admin';
        
        // Get dashboard statistics
        $data['total_customers'] = $this->Dashboard_model->get_total_customers();
        $data['total_cars'] = $this->Dashboard_model->get_total_mobil();
        $data['total_orders'] = $this->Dashboard_model->get_total_pemesanan();
        $data['pending_orders'] = $this->Dashboard_model->get_pending_orders_count();
        $data['total_revenue'] = $this->Dashboard_model->get_total_revenue();
        $data['revenue_growth'] = $this->Dashboard_model->get_revenue_growth();
        $data['customer_growth'] = $this->Dashboard_model->get_customer_growth();
        $data['available_cars'] = $this->Dashboard_model->get_available_cars_count();
        $data['rented_cars'] = $this->Dashboard_model->get_rented_cars_count();
        // Check for filters
        $rental_filter = $this->input->get('rental_filter') ? $this->input->get('rental_filter') : 'today';
        $data['rental_filter'] = $rental_filter;

        $data['recent_orders'] = $this->Dashboard_model->get_recent_orders(5);
        $data['recent_rentals'] = $this->Dashboard_model->get_recent_rentals(5, $rental_filter);
        
        // Get chart filter
        $chart_filter = $this->input->get('chart_filter') ? $this->input->get('chart_filter') : 'monthly';
        $data['chart_filter'] = $chart_filter;
        
        $chart_labels = [];
        $chart_values = [];
        $chart_period = '';
        
        if ($chart_filter == 'daily') {
            $chart_period = 'Bulan ' . date('F Y');
            $days_in_month = date('t');
            $daily_revenue = $this->Dashboard_model->get_daily_revenue(date('m'), date('Y'));
            
            // Initialize all days
            for ($i = 1; $i <= $days_in_month; $i++) {
                $chart_labels[] = $i;
                $chart_values[$i] = 0;
            }
            
            foreach($daily_revenue as $row) {
                $chart_values[$row->label] = $row->revenue;
            }
            // Re-index to 0-based
            $chart_values = array_values($chart_values);
            
        } elseif ($chart_filter == 'weekly') {
            $chart_period = 'Bulan ' . date('F Y');
            $weekly_revenue = $this->Dashboard_model->get_weekly_revenue(date('m'), date('Y'));
            
            // Initialize 5 weeks max
            for ($i = 1; $i <= 5; $i++) {
                $chart_labels[] = 'Minggu ' . $i;
                $chart_values[$i] = 0;
            }
            
            foreach($weekly_revenue as $row) {
                if(isset($chart_values[$row->label])) {
                    $chart_values[$row->label] = $row->revenue;
                }
            }
            $chart_values = array_values($chart_values);
            
        } elseif ($chart_filter == 'yearly') {
            $chart_period = '5 Tahun Terakhir';
            $yearly_revenue = $this->Dashboard_model->get_yearly_revenue();
            
            $start_year = date('Y') - 4;
            $end_year = date('Y');
            
            // Initialize years if empty
            for ($year = $start_year; $year <= $end_year; $year++) {
                $chart_labels[] = $year;
                $chart_values[$year] = 0;
            }
            
            // If we have API data, map it (this part might need better mapping if model returns disjoint years)
            // But relying on label from model is safer if initializing above:
            // Let's reset and trust the model or just fill gaps. The generic 'years' are safer.
             foreach($yearly_revenue as $row) {
                $chart_values[$row->label] = $row->revenue;
            }
            $chart_values = array_values($chart_values);
            
        } else {
            // Default: Monthly
            $chart_period = 'Tahun ' . date('Y');
            $monthly_revenue = $this->Dashboard_model->get_monthly_revenue(date('Y'));
            $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $chart_labels = $months;
            
            $temp_values = array_fill(1, 12, 0);
            foreach($monthly_revenue as $row) {
                $temp_values[$row->label] = $row->revenue;
            }
            $chart_values = array_values($temp_values);
        }
        
        $data['chart_data'] = $chart_values;
        $data['chart_labels'] = $chart_labels;
        $data['chart_period'] = $chart_period;
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/dashboard/index', $data);
        $this->load->view('admin/templates/footer', $data);
    }
    
    public function profile() {
        $data['title'] = 'Profile Admin';
        $admin_id = $this->session->userdata('admin_id');
        $data['admin'] = $this->Admin_model->get_admin_by_id($admin_id);
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar', $data);
        $this->load->view('admin/dashboard/profile', $data);
        $this->load->view('admin/templates/footer');
    }
    
    public function update_profile() {
        $admin_id = $this->session->userdata('admin_id');
        
        $data = array(
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'no_telepon' => $this->input->post('no_telepon')
        );
        
        // Check if password is being updated
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = md5($password); // Use proper password hashing in production
        }
        
        if ($this->Admin_model->update_admin($admin_id, $data)) {
            // Update session data agar langsung berubah di navbar
            $this->session->set_userdata('admin_name', $data['nama']);
            $this->session->set_userdata('admin_email', $data['email']);

            $this->session->set_flashdata('success', 'Profil berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil');
        }
        
        redirect('admin/dashboard/profile');
    }
}
?>