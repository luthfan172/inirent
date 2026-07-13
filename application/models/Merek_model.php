<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Merek_model extends CI_Model {
    
    private $table = 'merek';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_all() {
        return $this->db->get($this->table)->result();
    }
    
    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_merek' => $id])->row();
    }
    
    public function tambah($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function update($id, $data) {
        $this->db->where('id_merek', $id);
        return $this->db->update($this->table, $data);
    }
    
    public function delete($id) {
        return $this->db->delete($this->table, ['id_merek' => $id]);
    }
}