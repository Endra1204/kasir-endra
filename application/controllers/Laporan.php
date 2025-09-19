<?php
	class Laporan extends CI_Controller
	{
		public function __construct()
		{
			parent::__construct();
			$this->load->model('validasi');
			$this->validasi->validasiakun();
		}
		
		function index()
		{
			$data['konten']=$this->load->view('laporan_view','',TRUE);
			$data['tampilkan_card'] = false;
			$this->load->view('admin_view',$data);	
		}

        public function cetakLaporanPerTanggal() {
            $tanggal = $this->input->post('tanggal');
            
            // Load library dompdf
            $this->load->library('pdf');
            
            // Ambil data transaksi berdasarkan tanggal, dikelompokkan per noTransaksi
            $this->db->select('tr.noTransaksi, MIN(tr.tanggalTransaksi) as tanggalTransaksi, SUM(tr.totalHarga) as totalHarga');
            $this->db->from('tbtransaksi tr');
            $this->db->where('DATE(tr.tanggalTransaksi)', $tanggal);
            $this->db->group_by('tr.noTransaksi');
            $query = $this->db->get();
            $transactions = $query->result();
            
            // Hitung total penjualan
            $totalPenjualan = 0;
            foreach($transactions as $trans) {
                $totalPenjualan += $trans->totalHarga;
            }

            // Ambil nama admin yang sedang login
            $admin_id = $this->session->userdata('kodeLogin'); // Sesuaikan dengan session key yang digunakan
            $this->db->select('namaLengkap');
            $this->db->from('tblogin');
            $this->db->where('kodeLogin', $admin_id);
            $admin_query = $this->db->get();
            $admin_data = $admin_query->row();
            
            // Data untuk view
            $data = array(
                'transactions' => $transactions,
                'totalPenjualan' => $totalPenjualan,
                'tanggal' => $tanggal,
                'namaLengkap' => $admin_data->namaLengkap
            );
            
            // Load view untuk PDF
            $html = $this->load->view('laporan_penjualan_pdf', $data, true);
            
            // Create PDF
            $this->pdf->load_html($html);
            $this->pdf->render();
            $this->pdf->stream("laporan_penjualan_harian_" . $tanggal . ".pdf", array('Attachment' => false));
        }

        public function cetakLaporanPerBulan() {
            $bulan = $this->input->post('bulan');
            $tahun = $this->input->post('tahun');
            
            // Load library dompdf
            $this->load->library('pdf');
            
            // Ambil data transaksi berdasarkan bulan dengan total per nomor transaksi
            $this->db->select('tr.noTransaksi, MIN(tr.tanggalTransaksi) as tanggalTransaksi, SUM(tr.totalHarga) as totalHarga');
            $this->db->from('tbtransaksi tr');
            $this->db->where('MONTH(tr.tanggalTransaksi)', $bulan);
            $this->db->where('YEAR(tr.tanggalTransaksi)', $tahun);
            $this->db->group_by('tr.noTransaksi');
            $query = $this->db->get();
            $transactions = $query->result();
            
            // Hitung total penjualan
            $totalPenjualan = 0;
            foreach($transactions as $trans) {
                $totalPenjualan += $trans->totalHarga;
            }

            // Ambil nama admin yang sedang login
            $admin_id = $this->session->userdata('kodeLogin'); // Sesuaikan dengan session key yang digunakan
            $this->db->select('namaLengkap');
            $this->db->from('tblogin');
            $this->db->where('kodeLogin', $admin_id);
            $admin_query = $this->db->get();
            $admin_data = $admin_query->row();
            
            // Data untuk view
            $data = array(
                'transactions' => $transactions,
                'totalPenjualan' => $totalPenjualan,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'namaLengkap' => $admin_data->namaLengkap
            );
            
            // Load view untuk PDF
            $html = $this->load->view('laporan_penjualan_bulanan_pdf', $data, true);
            
            // Create PDF
            $this->pdf->load_html($html);
            $this->pdf->render();
            $this->pdf->stream("laporan_penjualan_bulanan_" . $tahun . "_" . $bulan . ".pdf", array('Attachment' => false));
        }
	}

	
?>