<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Admin extends CI_Controller {

	public function __construct() {
		parent::__construct();
		$this->load->library('session');
		$this->load->helper('url');
		$this->load->model('Pelanggan_model');
		$this->load->model('Admin_model');

		if ( !$this->session->userdata('logged_in_admin')) {
			$this->session->set_flashdata('error', 'Silakan login untuk mengakses halaman admin.');
			redirect('adminauth/login');
		}

		$role=$this->session->userdata('role_admin');

		if ($role !='Admin'&& $role !='Petugas') {
			$this->session->set_flashdata('error', 'Akses ditolak. Anda tidak memiliki izin.');
			redirect('home');
		}
	}

	public function index(): void {
		$this->load->view('admin/dashboard_view');
	}

	public function kereta() {
		$this->load->model('Admin_model');
		$data['kereta']=$this->Admin_model->get_all_kereta();
		$this->load->view('admin/kereta_view', $data);
	}

	public function tambah_kereta() {
		$this->load->view('admin/tambah_kereta_view');
	}

	public function save_kereta(): void {
		$this->load->library('form_validation');
		$this->load->model('Admin_model');
		$this->form_validation->set_rules('nama_kereta', 'Nama Kereta', 'required|min_length[3]');
		$this->form_validation->set_rules('jumlah_gerbong', 'Jumlah Gerbong', 'required|integer|greater_than[0]');

		if ($this->form_validation->run()==FALSE) {
			$this->load->view('admin/tambah_kereta_view');
		}

		else {
			$data=array('nama_kereta'=> $this->input->post('nama_kereta'),
				'jumlah_gerbong'=> $this->input->post('jumlah_gerbong'));

			$insert=$this->Admin_model->add_kereta($data);

			if ($insert) {
				$this->session->set_flashdata('success', 'Data kereta berhasil ditambahkan.');
				redirect('admin/kereta');
			}

			else {
				$this->session->set_flashdata('error', 'Gagal menambahkan data kereta.');
				redirect('admin/tambah_kereta');
			}
		}
	}

	public function edit_kereta($id_kereta): void {
		$this->load->model('Admin_model');
		$data['kereta']=$this->Admin_model->get_kereta_by_id($id_kereta);

		if (empty($data['kereta'])) {
			show_404();
		}

		$this->load->view('admin/edit_kereta_view', ['data'=> $data]);
	}

	public function update_kereta(): void {
		$this->load->library('form_validation');
		$this->load->model('Admin_model');

		$this->form_validation->set_rules('nama_kereta', 'Nama Kereta', 'required|min_length[3]');
		$this->form_validation->set_rules('jumlah_gerbong', 'Jumlah Gerbong', 'required|integer|greater_than[0]');

		if ($this->form_validation->run()==FALSE) {
			$id_kereta=$this->input->post('id_kereta');
			$this->edit_kereta($id_kereta);
		}

		else {
			$id_kereta=$this->input->post('id_kereta');
			$data=array('nama_kereta'=> $this->input->post('nama_kereta'),
				'jumlah_gerbong'=> $this->input->post('jumlah_gerbong'));

			$update=$this->Admin_model->update_kereta($id_kereta, $data);

			if ($update) {
				$this->session->set_flashdata('success', 'Data kereta berhasil diperbarui.');
				redirect('admin/kereta');
			}

			else {
				$this->session->set_flashdata('error', 'Gagal memperbarui data kereta.');
				redirect('admin/edit_kereta/'. $id_kereta);
			}
		}
	}

	public function delete_kereta($id_kereta): void {
		$this->load->model('Admin_model');
		$delete=$this->Admin_model->delete_kereta($id_kereta);

		if ($delete) {
			$this->session->set_flashdata('success', 'Data kereta berhasil dihapus.');
		}

		else {
			$this->session->set_flashdata('error', 'Gagal menghapus data kereta.');
		}

		redirect('admin/kereta');
	}

	public function jadwal(): void {
		$this->load->model('Admin_model');
		$data['jadwal']=$this->Admin_model->get_all_jadwal();
		$this->load->view('admin/jadwal_view', vars: $data);
	}

	public function tambah_jadwal(): void {
		$this->load->model('Admin_model');
		$data['kereta_list']=$this->Admin_model->get_all_kereta();
		$this->load->view('admin/tambah_jadwal_view', vars: $data);
	}

	public function save_jadwal(): void {
		$this->load->library('form_validation');
		$this->load->model('Admin_model');

		$this->form_validation->set_rules('id_kereta', 'Nama Kereta', 'required');
		$this->form_validation->set_rules('asal_stasiun', 'Stasiun Asal', 'required');
		$this->form_validation->set_rules('tujuan_stasiun', 'Stasiun Tujuan', 'required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('keberangkatan', 'Jam Keberangkatan', 'required');
		$this->form_validation->set_rules('harga', 'Harga', 'required|integer|greater_than[0]');
		$this->form_validation->set_rules('kedatangan', 'Jam Kedatangan', 'required');

		if ($this->form_validation->run()==FALSE) {
			$data['kereta_list']=$this->Admin_model->get_all_kereta();
			$this->load->view('admin/tambah_jadwal_view', vars: $data);
		}

		else {
			$keberangkatan=$this->input->post('tanggal') . ' '. $this->input->post('keberangkatan');
			$kedatangan=$this->input->post('tanggal') . ' '. $this->input->post('kedatangan');

			$data=array('id_kereta'=> $this->input->post('id_kereta'),
				'asal_stasiun'=> $this->input->post('asal_stasiun'),
				'tujuan_stasiun'=> $this->input->post('tujuan_stasiun'),
				'tanggal'=> $this->input->post('tanggal'),
				'keberangkatan'=> $keberangkatan,
				'kedatangan'=> $kedatangan,
				'harga'=> $this->input->post('harga'));

			$insert=$this->Admin_model->add_jadwal($data);

			if ($insert) {
				$this->session->set_flashdata('success', 'Jadwal kereta berhasil ditambahkan.');
				redirect('admin/jadwal');
			}

			else {
				$this->session->set_flashdata('error', 'Gagal menambahkan jadwal kereta.');
				redirect('admin/tambah_jadwal');
			}
		}
	}

	public function edit_jadwal($id_jadwal): void {
		$this->load->model('Admin_model');
		$data['jadwal']=$this->Admin_model->get_jadwal_by_id($id_jadwal);
		$data['kereta_list']=$this->Admin_model->get_all_kereta();

		if (empty($data['jadwal'])) {
			show_404();
		}

		$this->load->view('admin/edit_jadwal_view', vars: $data);
	}

	public function update_jadwal(): void {
		$this->load->library('form_validation');
		$this->load->model('Admin_model');

		$this->form_validation->set_rules('id_kereta', 'Nama Kereta', 'required');
		$this->form_validation->set_rules('asal_stasiun', 'Stasiun Asal', 'required');
		$this->form_validation->set_rules('tujuan_stasiun', 'Stasiun Tujuan', 'required');
		$this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
		$this->form_validation->set_rules('keberangkatan', 'Jam Keberangkatan', 'required');
		$this->form_validation->set_rules('kedatangan', 'Jam Kedatangan', 'required');
		$this->form_validation->set_rules('harga', 'Harga', 'required|integer|greater_than[0]');
		
		if ($this->form_validation->run()==FALSE) {
			$id_jadwal=$this->input->post('id_jadwal');
			$this->edit_jadwal($id_jadwal);
		}

		else {
			$id_jadwal=$this->input->post('id_jadwal');
			$keberangkatan=$this->input->post('tanggal') . ' '. $this->input->post('keberangkatan');
			$kedatangan=$this->input->post('tanggal') . ' '. $this->input->post('kedatangan');

			$data=array('id_kereta'=> $this->input->post('id_kereta'),
				'asal_stasiun'=> $this->input->post('asal_stasiun'),
				'tujuan_stasiun'=> $this->input->post('tujuan_stasiun'),
				'tanggal'=> $this->input->post('tanggal'),
				'keberangkatan'=> $keberangkatan,
				'kedatangan'=> $kedatangan,
				'harga'=> $this->input->post('harga'));

			$update=$this->Admin_model->update_jadwal($id_jadwal, $data);

			if ($update) {
				$this->session->set_flashdata('success', 'Data jadwal berhasil diperbarui.');
				redirect('admin/jadwal');
			}

			else {
				$this->session->set_flashdata('error', 'Gagal memperbarui data jadwal.');
				redirect(uri: 'admin/edit_jadwal/'. $id_jadwal);
			}
		}
	}

	public function delete_jadwal($id_jadwal): void {
		$this->load->model('Admin_model');
		$delete=$this->Admin_model->delete_jadwal($id_jadwal);

		if ($delete) {
			$this->session->set_flashdata('success', 'Jadwal kereta berhasil dihapus.');
		}

		else {
			$this->session->set_flashdata('error', 'Gagal menghapus jadwal kereta.');
		}

		redirect(uri: 'admin/jadwal');
	}

	public function manajemen_pemesanan(): void {
		$this->load->model('Admin_model');
		$data['pemesanan']=$this->Admin_model->get_all_pemesanan();
		$this->load->view(view: 'admin/manajemen_pemesanan_view', vars: $data);
	}

	public function detail_pemesanan($id_pesan): void {
		$this->load->model('Admin_model');
		$data['pemesanan']=$this->Admin_model->get_pemesanan_by_id($id_pesan);

		if ( !$data['pemesanan']) {
			show_404();
		}

		$this->load->view(view: 'admin/detail_pemesanan_view', vars: $data);
	}

	public function cetak_laporan_pemesanan(): void {
		$this->load->model('Admin_model');
		$data['pemesanan']=$this->Admin_model->get_all_pemesanan();
		$this->load->view(view: 'admin/laporan_pemesanan_print_view', vars: $data);
	}

	public function manajemen_gerbong(): void {
		$this->load->model('Admin_model');
		$data['gerbong']=$this->Admin_model->get_all_gerbong();
		$this->load->view(view: 'admin/manajemen_gerbong_view', vars: $data);
	}

	public function tambah_gerbong(): void {
		$this->load->model('Admin_model');
		$data['kereta_list']=$this->Admin_model->get_all_kereta();
		$this->load->view(view: 'admin/tambah_gerbong_view', vars: $data);
	}

	public function save_gerbong(): void {
		$this->load->model('Admin_model');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('id_kereta', 'Nama Kereta', 'required');
		$this->form_validation->set_rules('no_gerbong', 'Nomor Gerbong', 'required');
		$this->form_validation->set_rules('jumlah_kursi', 'Jumlah Kursi', 'required|integer|greater_than[0]');

		if ($this->form_validation->run()==FALSE) {
			$this->tambah_gerbong();
		}

		else {
			$id_kereta=$this->input->post('id_kereta');
			$no_gerbong=$this->input->post('no_gerbong');

			if ($this->Admin_model->check_gerbong_exists($id_kereta, $no_gerbong)) {
				$this->session->set_flashdata('error', 'Nomor Gerbong ini sudah ada untuk kereta yang dipilih.');
				redirect(uri: 'admin/tambah_gerbong');
			}

			else {
				$data=array('id_kereta'=> $this->input->post('id_kereta'),
					'no_gerbong'=> $this->input->post('no_gerbong'),
					'jumlah_kursi'=> $this->input->post('jumlah_kursi'));

				$insert=$this->Admin_model->add_gerbong($data);

				if ($insert) {
					$this->session->set_flashdata('success', 'Gerbong berhasil ditambahkan.');
					redirect(uri: 'admin/manajemen_gerbong');
				}

				else {
					$this->session->set_flashdata('error', 'Gagal menambahkan gerbong.');
					redirect(uri: 'admin/tambah_gerbong');
				}
			}
		}
	}

	public function edit_gerbong($id_gerbong): void {
		$this->load->model('Admin_model');
		$data['gerbong']=$this->Admin_model->get_gerbong_by_id($id_gerbong);
		$data['kereta_list']=$this->Admin_model->get_all_kereta();

		if (empty($data['gerbong'])) {
			show_404();
		}

		$this->load->view(view: 'admin/edit_gerbong_view', vars: $data);
	}

	public function update_gerbong(): void {
		$this->load->model('Admin_model');
		$this->load->library('form_validation');

		$id_gerbong=$this->input->post('id_gerbong');
		$current_gerbong=$this->Admin_model->get_gerbong_by_id($id_gerbong);

		$this->form_validation->set_rules('id_kereta', 'Nama Kereta', 'required');
		$this->form_validation->set_rules('no_gerbong', 'Nomor Gerbong', 'required');
		$this->form_validation->set_rules('jumlah_kursi', 'Jumlah Kursi', 'required|integer|greater_than[0]');

		if ($this->form_validation->run()==FALSE) {
			$this->edit_gerbong($id_gerbong);
		}

		else {
			$id_kereta=$this->input->post('id_kereta');
			$no_gerbong=$this->input->post('no_gerbong');

			if ($id_kereta !=$current_gerbong['id_kereta'] || $no_gerbong !=$current_gerbong['no_gerbong']) {
				if ($this->Admin_model->check_gerbong_exists($id_kereta, $no_gerbong)) {
					$this->session->set_flashdata('error', 'Nomor Gerbong ini sudah ada untuk kereta yang dipilih.');
					redirect(uri: 'admin/edit_gerbong/'. $id_gerbong);
				}
			}

			$data=array('id_kereta'=> $this->input->post('id_kereta'),
				'no_gerbong'=> $this->input->post('no_gerbong'),
				'jumlah_kursi'=> $this->input->post('jumlah_kursi'));

			$update=$this->Admin_model->update_gerbong($id_gerbong, $data);

			if ($update) {
				$this->session->set_flashdata('success', 'Gerbong berhasil diperbarui.');
				redirect(uri: 'admin/manajemen_gerbong');
			}

			else {
				$this->session->set_flashdata('error', 'Gagal memperbarui gerbong.');
				redirect(uri: 'admin/edit_gerbong/'. $id_gerbong);
			}
		}
	}

	public function delete_gerbong($id_gerbong): void {
		$this->load->model('Admin_model');
		$delete=$this->Admin_model->delete_gerbong($id_gerbong);

		if ($delete) {
			$this->session->set_flashdata('success', 'Gerbong berhasil dihapus.');
		}

		else {
			$this->session->set_flashdata('error', 'Gagal menghapus gerbong.');
		}

		redirect(uri: 'admin/manajemen_gerbong');
	}
}
