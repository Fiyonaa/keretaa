<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdminAuth extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function login() {
        $this->load->view('admin/login_view');
    }

    public function process_login() {
        $nik = $this->input->post('nik');
        $password = $this->input->post('password');

        $user = $this->Pelanggan_model->login($nik, $password);

        if ($user) {
            if ($user['role'] == 'Admin' || $user['role'] == 'Petugas') {
                $session_data = array(
                    'id_pelanggan' => $user['id_pelanggan'],
                    'nama_admin' => $user['nama_pelanggan'],
                    'nik' => $user['nik'],
                    'role_admin' => $user['role'],
                    'logged_in_admin' => TRUE
                );
                $this->session->set_userdata($session_data);
                redirect('admin');
            } else {
                $this->session->sess_destroy();
                $this->session->set_flashdata('error', 'Akses ditolak. Silakan login sebagai pelanggan.');
                redirect('adminauth/login');
            }
        } else {
            $this->session->set_flashdata('error', 'NIK atau kata sandi salah.');
            redirect('adminauth/login');
        }
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('adminauth/login');
    }
}