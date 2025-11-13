<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model {
    public function __construct(){
        parent::__construct();
        $this->load->database();
    }

    public function get_all_stasiun(){
        $this->db->select('asal_stasiun as nama_stasiun');
        $this->db->from('jadwal_kereta');
        $this->db->group_by('asal_stasiun');
        $query_asal = $this->db->get_compiled_select();

        $this->db->select('tujuan_stasiun as nama_stasiun');
        $this->db->from('jadwal_kereta');
        $this->db->group_by('tujuan_stasiun');
        $query_tujuan = $this->db->get_compiled_select();

        $query = $this->db->query("($query_asal) UNION ($query_tujuan) ORDER BY nama_stasiun"); 
        return $query->result_array();
    }

    public function search_jadwal($asal, $tujuan, $tanggal){
        $this->db->select('j.*, k.nama_kereta');
        $this->db->from('jadwal_kereta j');
        $this->db->join('kereta k', 'j.id_kereta = k.id_kereta');
        $this->db->where("(j.asal_stasiun = '$asal' AND j.tujuan_stasiun = '$tujuan' AND DATE(j.tanggal) = '$tanggal') OR 
                          (j.asal_stasiun = '$tujuan' AND j.tujuan_stasiun = '$asal' AND DATE(j.tanggal) = '$tanggal')");
        $query = $this->db->get();
        return $query->result_array();
    }
}