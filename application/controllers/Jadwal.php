<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {
    public function __construct(){
        parent:: __construct();
        $this->load->model('Home_model');
        $this->load->library('session');
    }

    public function index(){
        $data['nama_user'] = $this->session->userdata('nama');
        $data['stasiun_list'] = $this->Home_model->get_all_stasiun();
        $this->load->view('home/cari_jadwal_view', $data);
    }

    public function cari(){
        $tanggal =$this->input->post('tanggal');
        $asal = $this->input->post('asal');
        $tujuan = $this->input->post('tujuan');

        $data['jadwal'] = $this->Home_model->search_jadwal($asal, $tujuan, $tanggal);

        $data['stasiun_list'] = $this->Home_model->get_all_stasiun();
        $data['selected_tanggal'] = $tanggal;
        $data['selected_asal'] = $asal;
        $data['selected_tujuan'] = $tujuan;
        $data['nama_user'] = $this->session->userdata('nama');
        
        $this->load->view('home/cari_jadwal_view', $data);
    }
}