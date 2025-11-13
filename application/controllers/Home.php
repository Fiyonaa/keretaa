<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function __construct(){
        parent:: __construct();
        $this->load->model('Home_model');
        $this->load->library('session');
    }

    public function index(){
        $data['stasiun_list'] = $this->Home_model->get_all_stasiun();
        $this->load->view('home', $data);
    }

    public function search(){
        $asal = $this->input->post('asal_stasiun');
        $tujuan = $this->input->post('tujuan_stasiun');
        $tanggal = $this->inpot->post('tanggal');

        $data['stasiun_list'] = $this->Home_model->get_all_stasiun();
        $data['jadwal_result'] = $this->Home_model->search_jadwal($asal, $tujuan, $tanggal);
        $data['selected_asal'] = $asal;
        $data['selected_tujuan'] = $tujuan;
        $data['selected_tanggal'] = $tanggal;

        $this->load->view('home/index', $data);
    }
}