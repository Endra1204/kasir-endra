<?php
class Dashboard extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
		$this->load->model('validasi');
		$this->validasi->validasiakun();
    }



    function admin()
    {
        $this->load->model('Dashboard_model');

        $data['jumlah_barang'] = $this->Dashboard_model->getJumlahBarang();
        $data['jumlah_transaksi'] = $this->Dashboard_model->getJumlahTransaksiHariIni();
        $data['jumlah_jenis_barang'] = $this->Dashboard_model->getJumlahJenisBarang();

        $data['tampilkan_card'] = true;
        $this->load->view('admin_view', $data);
    }


    function logout()
	{
		$this->session->sess_destroy();
		redirect('halaman','refresh');	
	}
}
?>
