<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pemesanan extends CI_Controller {
    public function __construct(){
        parent:: __construct();
        $this->load->model('Pemesanan_model');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->helper('form');
        $this->load->helper('url');
    }

    public function pesan($id_jadwal): void {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error_message', 'Silakan login terlebih dahulu untuk memesan tiket.');
            redirect('auth/login');
        }
    
        $data['jadwal'] = $this->Pemesanan_model->get_jadwal_by_id($id_jadwal);
    
        if (empty($data['jadwal'])) {
            show_404();
        }
    
        $id_kereta = $data['jadwal']['id_kereta'];
        $data['gerbong_list'] = $this->Pemesanan_model->get_gerbong_by_kereta_id($id_kereta);
    
        $id_pelanggan = $this->session->userdata('id_pelanggan');
        $pelanggan_data = $this->Pemesanan_model->get_pelanggan_by_id($id_pelanggan);
    
        $data['nama_user'] = $pelanggan_data['nama_pelanggan'] ?? 'Pelanggan';
        $data['nik_user'] = $pelanggan_data['nik'] ?? 'NIK Tidak Tersedia';
    
        $this->load->view('home/pemesanan_view', $data);
    }    

    public function proses_pesan(): void
    {
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error_message', 'Silakan login terlebih dahulu untuk memesan tiket.');
            redirect(uri: 'auth/login');
        }

        $this->form_validation->set_rules('jumlah_penumpang', 'Jumlah Penumpang', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('nama_penumpang', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('nik_penumpang', 'NIK', 'required'); // sementara nonaktifkan exact_length
        $this->form_validation->set_rules('id_gerbong', 'Gerbong', 'required'); // hapus numeric
        

        if ($this->form_validation->run() === FALSE) {
            echo "<div style='color:red; padding:10px;'>";
            echo validation_errors();
            echo "</div>";
            $id_jadwal = $this->input->post('id_jadwal');
            $this->pesan($id_jadwal);
            return;
        } else {
            $id_jadwal       = $this->input->post('id_jadwal');
            $jumlah_penumpang = $this->input->post('jumlah_penumpang');
            $nama_penumpang  = $this->input->post('nama_penumpang');
            $nik_penumpang   = $this->input->post('nik_penumpang');
            $id_gerbong      = $this->input->post('id_gerbong');

            $pelanggan = $this->Pemesanan_model->get_pelanggan_by_nik($nik_penumpang);
            $id_pelanggan_pemesan = $this->session->userdata('id_pelanggan');

            if (!$pelanggan) {
                $data_pelanggan = array(
                    'nama_pelanggan' => $nama_penumpang,
                    'nik'            => $nik_penumpang,
                    'role'           => 'Pelanggan'
                );

                $this->Pemesanan_model->insert_pelanggan($data_pelanggan);
            }

            $jadwal     = $this->Pemesanan_model->get_jadwal_by_id($id_jadwal);
            $total_bayar = $jadwal['harga'] * $jumlah_penumpang;

            $data_pemesanan = array(
                'id_jadwal'       => $id_jadwal,
                'id_pelanggan'    => $this->session->userdata('id_pelanggan'),
                'jumlah_penumpang' => $jumlah_penumpang,
                'total_bayar'     => $total_bayar,
                'nama_penumpang'  => $nama_penumpang,
                'nik_penumpang'   => $nik_penumpang,
                'status_bayar'    => 'Belum Bayar'
            );

            $id_pesan = $this->Pemesanan_model->insert_pemesanan($data_pemesanan);

            if ($id_pesan) {
                for ($i = 0; $i < $jumlah_penumpang; $i++) {
                    $data_tiket = array(
                        'id_pesan'          => $id_pesan,
                        'id_pelanggan'      => $id_pelanggan_pemesan,
                        'id_gerbong'        => $id_gerbong,
                        'harga'             => $jadwal['harga']
                    );

                    $this->Pemesanan_model->insert_tiket($data_tiket);
                }

                $this->session->set_flashdata('success_message', 'Pemesanan berhasil. Silakan lanjutkan ke pembayaran.');
                redirect(uri: 'pemesanan/bayar/' . $id_pesan);
            } else {
                $this->session->set_flashdata('error_message', 'Gagal melakukan pemesanan.');
                redirect(uri: 'jadwal');
            }
        }
    }
    
    public function bayar($id_pesan){
        $data['pemesanan'] = $this->Pemesanan_model->get_pemesanan_by_id($id_pesan);
        if (!$data['pemesanan']) {
            show_404();
        }
        $data['nama_user'] = $this->session->userdata('nama');
        $this->load->view('home/bayar_view', $data);
    }

    public function proses_bayar() {
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }

        $id_pesan = $this->input->post('id_pesan');
        $jumlah_bayar_input = $this->input->post('jumlah_bayar');

        $pemesanan = $this->Pemesanan_model->get_pemesanan_by_id($id_pesan);

        if ($jumlah_bayar_input >= $pemesanan['total_bayar']) {
            $kembalian = $jumlah_bayar_input - $pemesanan['total_bayar'];

            if ($this->Pemesanan_model->update_status_bayar($id_pesan, 'Lunas')) {
                $kode_unik = 'TICKET-' . $id_pesan . '-' . uniqid();
                $this->Pemesanan_model->update_kode_unik($id_pesan, $kode_unik);

                $this->session->set_flashdata('success_message','Pembayaran berhasil kembalian: Rp' . number_format($kembalian, 0, ',','.'));
                redirect('pemesanan/cetak_tiket/' . $id_pesan);
            } else {
                $this->session->set_flashdata('error_message','Gagal memproses pembayaran.');
                redirect('pemesanan/bayar/' . $id_pesan);
            }
        } else {
            $this->session->set_flashdata('error_message','Jumalh pembayaran kurang! Silakan coba lagi.');
            redirect('pemesanan/bayar/' . $id_pesan);
        }
    }

    public function cetak_tiket($id_pesan){
        if (!$this->session->userdata('logged_in')){
            redirect('auth/login');
        }

        $data['pemesanan'] = $this->Pemesanan_model->get_pemesanan_by_id($id_pesan);
        if (empty($data['pemesanan']) || $data['pemesanan']['status_bayar'] != 'Lunas'){
            show_404();
        }

        $data['nama_user'] = $this->session->userdata('nama');
        $this->load->view('home/cetak_tiket_view', $data);
    }

    public function sukses(){
        $this->load->view('pemesanan/sukses_view');
    }
}