<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mobil_model');
    }
    
    public function index() {
        $data['title'] = 'Rental Mobil - Sewa Mobil Murah & Terpercaya';
        
        // Get featured cars (available cars)
        $data['featured_cars'] = $this->Mobil_model->get_available_mobil();
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/home/index', $data);
        $this->load->view('user/templates/footer');
    }
    public function tentang() {
        $data['title'] = 'Tentang Kami - Rental Mobil';

        $this->load->view('user/templates/header', $data);
        $this->load->view('user/home/tentang', $data);
        $this->load->view('user/templates/footer');
    }

    public function kontak() {
        $data['title'] = 'Hubungi Kami - Rental Mobil';

        $this->load->view('user/templates/header', $data);
        $this->load->view('user/home/kontak', $data);
        $this->load->view('user/templates/footer');
    }
}
?>