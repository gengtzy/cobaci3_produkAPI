<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function import() {
        $username = 'tesprogrammer300126C01'; 
        $password = md5("bisacoding-30-01-26");

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://recruitment.fastprint.co.id/tes/api_tes_programmer");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, ['username' => $username, 'password' => $password]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);
        
        $json = json_decode($response, true);

        if(isset($json['error']) && $json['error'] == 1) {
            echo "Gagal Login API: " . $json['ket']; return;
        }

        $this->db->empty_table('produk'); 

        foreach ($json['data'] as $item) {
            $kat_id = $this->_get_id_or_create('kategori', 'nama_kategori', $item['kategori']);
            
            $stat_id = $this->_get_id_or_create('status', 'nama_status', $item['status']);
            
            $harga = preg_replace('/[^0-9]/', '', $item['harga']);
            $data = [
                'nama_produk' => $item['nama_produk'],
                'harga' => $harga,
                'kategori_id' => $kat_id,
                'status_id' => $stat_id
            ];
            $this->db->insert('produk', $data);
        }
        
        redirect('produk');
    }

    private function _get_id_or_create($table, $field, $value) {
        $cek = $this->db->get_where($table, [$field => $value])->row();
        if ($cek) {
            $pk = 'id_' . $table;
            return $cek->$pk;
        } else {
            $this->db->insert($table, [$field => $value]);
            return $this->db->insert_id();
        }
    }

    public function index() {
        $this->db->select('produk.*, kategori.nama_kategori, status.nama_status');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.id_kategori = produk.kategori_id');
        $this->db->join('status', 'status.id_status = produk.status_id');
        $this->db->where("LOWER(status.nama_status) = 'bisa dijual'"); // Soal No 5
        
        $data['produk'] = $this->db->get()->result();
        $this->load->view('produk_list', $data);
    }

    public function form($id = null) {
        // Validasi
        $this->form_validation->set_rules('nama_produk', 'Nama', 'required');
        $this->form_validation->set_rules('harga', 'Harga', 'required|numeric');

        if ($this->form_validation->run() == FALSE) {
            $data['kategori'] = $this->db->get('kategori')->result();
            $data['status'] = $this->db->get('status')->result();
            $data['item'] = $id ? $this->db->get_where('produk', ['id_produk'=>$id])->row() : null;
            $this->load->view('produk_form', $data);
        } else {
            $input = [
                'nama_produk' => $this->input->post('nama_produk'),
                'harga' => $this->input->post('harga'),
                'kategori_id' => $this->input->post('kategori_id'),
                'status_id' => $this->input->post('status_id')
            ];
            
            if($id) {
                $this->db->where('id_produk', $id)->update('produk', $input);
            } else {
                $this->db->insert('produk', $input);
            }
            redirect('produk');
        }
    }

    public function hapus($id) {
        $this->db->delete('produk', ['id_produk' => $id]);
        redirect('produk');
    }
}