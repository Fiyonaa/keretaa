<?php
class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Pelanggan_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index(): void {
        $this->login();
    }   

    public function login(): void {
        if ($this->session->userdata('logged_in')) {
            redirect('home');
        }

        $this->load->view('auth/login');
    }

    public function process_login(): void {
        $nik = $this->input->post('nik');
        $password = $this->input->post('password');

        $pelanggan = $this->Pelanggan_model->login($nik, $password);

        if ($pelanggan) {
            // Hanya cek jika role adalah Pelanggan, jika tidak redirect ke login admin
            if ($pelanggan['role'] == 'Pelanggan') {
                $session_data = array(
                    'id_pelanggan' => $pelanggan['id_pelanggan'],
                    'nama' => $pelanggan['nama_pelanggan'],
                    'nik' => $pelanggan['nik'],
                    'role' => $pelanggan['role'],
                    'logged_in' => TRUE
                );

                $this->session->set_userdata($session_data);
                redirect('home');
            } else {
                // Jika pengguna adalah Admin/Petugas, berikan pesan dan arahkan ke login admin
                $this->session->set_flashdata('error', 'Silakan gunakan halaman login admin.');
                redirect('adminauth/login');
            }
        } else {
            $this->session->set_flashdata('error', 'NIK atau kata sandi salah.');
            redirect('auth/login');
        }
    }

    public function register(): void {
        $this->load->view('auth/register');
    }

    public function process_register(): void
    {
        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('nik', 'NIK', 'required|trim|is_unique[pelanggan.nik]');
        $this->form_validation->set_rules('telp', 'Nomor Telepon', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]');
        $this->form_validation->set_rules('passconf', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->register();
        } else {
            $data = array(
                'nama_pelanggan' => $this->input->post('nama'),
                'nik'            => $this->input->post('nik'),
                'tlp_pelanggan'  => $this->input->post('telp'),
                'password'       => password_hash($this->input->post('password'), algo: PASSWORD_DEFAULT),
                'role'           => 'Pelanggan'
            );

            $insert = $this->Pelanggan_model->save_pelanggan($data);

            if ($insert) {
                $this->session->set_flashdata('success', 'Pendaftaran berhasil! Silakan login.');
                redirect(uri: 'auth/login');
            } else {
                $this->session->set_flashdata('error', 'Pendaftaran gagal. Silakan coba lagi.');
                redirect(uri: 'auth/register');
            }
        }
    }

    public function logout(): void {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
