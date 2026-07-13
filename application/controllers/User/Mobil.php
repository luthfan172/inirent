<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mobil extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Mobil_model');
        $this->load->model('Customer_model');
        $this->load->model('Merek_model'); 
    }
    
    public function index() {
        $data['title'] = 'Daftar Mobil - Rental Mobil';
        
        // Get search parameters
        $search = $this->input->get('search');
        $type = $this->input->get('type');
        $brand = $this->input->get('brand');
        $max_price = $this->input->get('max_price');
        $sort = $this->input->get('sort');
        
        // Filter mobil
        $data['cars'] = $this->Mobil_model->get_filtered_mobil($search, $type, $brand, $max_price, $sort);
        $data['total_cars'] = count($data['cars']);
        
        // TAMBAHKAN: Mengambil daftar merek untuk dropdown filter
        $data['merek_list'] = $this->Merek_model->get_all(); 
        
        $this->load->view('user/templates/header', $data);
        $this->load->view('user/mobil/index', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function detail($id) {
        $car = $this->Mobil_model->get_mobil_by_id($id);

        if (!$car) {
            show_404();
        }

        $data['title'] = $car->nama_mobil . ' - Rental Mobil';
        $data['car'] = $car;

        // Get similar mobil (Content-Based Filtering)
        $data['similar_cars'] = $this->Mobil_model->get_recommendations($car);

        $this->load->view('user/templates/header', $data);
        $this->load->view('user/mobil/detail', $data);
        $this->load->view('user/templates/footer');
    }
    
    public function search() {
        redirect('mobil?' . http_build_query($this->input->get()));
    }
}
?>