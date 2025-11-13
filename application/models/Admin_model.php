<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_kereta(): mixed
    {
        return $this->db->get('kereta')->result_array();
    }

    public function add_kereta($data): mixed
    {
        return $this->db->insert('kereta', $data);
    }

    public function get_kereta_by_id($id_kereta): mixed
    {
        return $this->db->get_where('kereta', array('id_kereta' => $id_kereta))->row_array();
    }

    public function update_kereta($id_kereta, $data): mixed
    {
        $this->db->where('id_kereta', $id_kereta);
        return $this->db->update('kereta', $data);
    }

    public function delete_kereta($id_kereta): mixed
    {
        $this->db->where('id_kereta', $id_kereta);
        return $this->db->delete('kereta');
    }

    public function get_all_jadwal(): mixed
    {
        $this->db->select('j.*, k.nama_kereta');
        $this->db->from('jadwal_kereta j');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add_jadwal($data): mixed
    {
        return $this->db->insert('jadwal_kereta', $data);
    }

    public function get_jadwal_by_id($id_jadwal): mixed
    {
        return $this->db->get_where('jadwal_kereta', array('id_jadwal' => $id_jadwal))->row_array();
    }

    public function update_jadwal($id_jadwal, $data): mixed
    {
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->update('jadwal_kereta', $data);
    }

    public function delete_jadwal($id_jadwal): mixed
    {
        $this->db->where('id_jadwal', $id_jadwal);
        return $this->db->delete('jadwal_kereta');
    }

    public function get_all_pemesanan(): mixed
    {
        $this->db->select('p.*, pl.nama_pelanggan, j.asal_stasiun, j.tujuan_stasiun, j.tanggal, j.keberangkatan, k.nama_kereta');
        $this->db->from('pemesanan p');
        $this->db->join('pelanggan pl', 'p.id_pelanggan = pl.id_pelanggan');
        $this->db->join('jadwal_kereta j', 'p.id_jadwal = j.id_jadwal');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $this->db->order_by('p.id_pesan', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_pemesanan_by_id($id_pesan): mixed
    {
        $this->db->select("p.*, pl.nama_pelanggan, pl.nik, j.asal_stasiun, j.tujuan_stasiun, j.tanggal, 
        j.keberangkatan, j.kedatangan, j.harga, k.nama_kereta");
        $this->db->from('pemesanan p');
        $this->db->join('pelanggan pl', 'p.id_pelanggan = pl.id_pelanggan');
        $this->db->join('jadwal_kereta j', 'p.id_jadwal = j.id_jadwal');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $this->db->where('p.id_pesan', $id_pesan);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_all_gerbong(): mixed
    {
        $this->db->select('g.*, k.nama_kereta');
        $this->db->from('gerbong g');
        $this->db->join('kereta k', 'g.id_kereta = k.id_kereta');
        $this->db->order_by('g.id_gerbong', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function add_gerbong($data): mixed
    {
        return $this->db->insert('gerbong', $data);
    }

    public function get_gerbong_by_id($id_gerbong): mixed
    {
        return $this->db->get_where('gerbong', ['id_gerbong' => $id_gerbong])->row_array();
    }

    public function update_gerbong($id_gerbong, $data): mixed
    {
        $this->db->where('id_gerbong', $id_gerbong);
        return $this->db->update('gerbong', $data);
    }

    public function delete_gerbong($id_gerbong): mixed
    {
        $this->db->where('id_gerbong', $id_gerbong);
        return $this->db->delete('gerbong');
    }

    public function check_gerbong_exists($id_kereta, $no_gerbong): bool
    {
        $this->db->where('id_kereta', $id_kereta);
        $this->db->where('no_gerbong', $no_gerbong);
        $query = $this->db->get('gerbong');
        return $query->num_rows() > 0;
    }

    public function get_gerbong_by_kereta_id($id_kereta): mixed
    {
        $this->db->where('id_kereta', $id_kereta);
        return $this->db->get('gerbong')->result_array();
    }
}