<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_jadwal_by_id($id_jadwal): mixed {
        $this->db->select('j.*, k.nama_kereta, k.id_kereta');
        $this->db->from('jadwal_kereta j');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $this->db->where('j.id_jadwal', $id_jadwal);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_pelanggan_by_id($id_pelanggan): mixed {
        $this->db->where('id_pelanggan', $id_pelanggan);
        $query = $this->db->get('pelanggan');
        return $query->row_array();
    }

    public function get_gerbong_by_kereta_id($id_kereta): mixed {
        $this->db->where('id_kereta', $id_kereta);
        return $this->db->get('gerbong')->result_array();
    }

    public function get_pelanggan_by_nik($nik): mixed {
        $this->db->where('nik', $nik);
        $query = $this->db->get('pelanggan');
        return $query->row_array();
    }

    public function insert_pelanggan($data): mixed {
        $this->db->insert('pelanggan', $data);
        return $this->db->insert_id();
    }

    public function insert_pemesanan($data): mixed {
        $this->db->insert('pemesanan', $data);
        return $this->db->insert_id();
    }

    public function insert_tiket($data): mixed {
        return $this->db->insert('tiket_kereta', $data);
    }

    public function get_pemesanan_by_id($id_pesan): mixed {
        $this->db->select('p.*, j.harga, j.asal_stasiun, j.tujuan_stasiun, j.tanggal, k.nama_kereta');
        $this->db->from('pemesanan p');
        $this->db->join('jadwal_kereta j', 'p.id_jadwal = j.id_jadwal');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $this->db->where('p.id_pesan', $id_pesan);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function update_status_bayar($id_pesan, $status): mixed {
        $this->db->where('id_pesan', $id_pesan);
        return $this->db->update('pemesanan', array('status_bayar' => $status));
    }

    public function update_kode_unik($id_pesan, $kode_unik): mixed {
        $this->db->where('id_pesan', $id_pesan);
        return $this->db->update('pemesanan', ['kode_unik' => $kode_unik]);
    }
}
