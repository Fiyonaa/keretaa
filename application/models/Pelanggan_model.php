<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model {
	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	public function get_all_pelanggan() {
		$query=$this->db->get('pelanggan')->result_array();
	}

	public function get_pelanggan_by_nik($nik) {
		$this->db->where('nik', $nik);
		return $this->db->get('pelanggan')->row_array();
	}

	public function save_pelanggan($data) {
		return $this->db->insert('pelanggan', $data);
	}

	public function login($nik, $password) {
		$this->db->where('nik', $nik);
		$query = $this->db->get('pelanggan');
	
		if ($query->num_rows() == 1) {
            $row = $query->row_array();
            $stored_password = $row['password'];

            // 1️⃣ Cek password_hash()
            if (password_verify($password, $stored_password)) {
                return $row;
            }

            // 2️⃣ Cek MD5
            if ($stored_password === md5($password)) {
                return $row;
            }

            // 3️⃣ Cek plaintext (tanpa enkripsi)
            if ($stored_password === $password) {
                return $row;
            }
        }
	
		return false;
	}
	
}
