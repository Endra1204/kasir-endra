<?php
	class Jenisbarang extends CI_Controller
	{
		public function __construct()
		{
			parent::__construct();
			$this->load->model('validasi');
			$this->validasi->validasiakun();
		}
		
		function index()
		{
			$datalist['hasil']=$this->tampildata();
			$data['konten']=$this->load->view('jenisbarang_view','',TRUE);
			$data['table']=$this->load->view('jenisbarang_table',$datalist,TRUE);
			$data['tampilkan_card'] = false;
			$this->load->view('admin_view',$data);	
		}
		
		function simpandata()
		{
			$NamaJenis = $this->input->post('namaJenis');
			$Keterangan = $this->input->post('keterangan');
	
			$data = array(
				'namaJenis' => $NamaJenis,
				'keterangan' => $Keterangan
			);
			$this->db->insert('tbjenisbarang', $data);
			$this->session->set_flashdata('pesan', 'Data sudah disimpan...');
			redirect('jenisbarang', 'refresh');
		}

		function tampildata()
		{
			$sql="select * from tbjenisbarang";
			$query=$this->db->query($sql);
			if($query->num_rows()>0)
			{
				foreach($query->result()as $data)
				{
					$hasil[]=$data;
				}
			}
			else
			{
				$hasil="";
			}
			return $hasil;
		}


		function hapusdata($kodeJenisBarang)
		{
			
			$this->db->where('kodeJenisBarang', $kodeJenisBarang); 
			$this->db->delete('tbjenisbarang'); 

			// Set pesan dan redirect
			$this->session->set_flashdata('pesan', 'Data berhasil dihapus...');
			redirect('jenisbarang', 'refresh');
		}

		function editdata($kodeJenisBarang)
		{
			// Ambil data berdasarkan kodeJenisBarang
			$this->db->where('kodeJenisBarang', $kodeJenisBarang);
			$query = $this->db->get('tbjenisbarang');
			$data['editdata'] = $query->row();

			// Tampilkan data di form yang sama
			$datalist['hasil'] = $this->tampildata();
			$data['konten'] = $this->load->view('jenisbarang_view', $data, TRUE);
			$data['table'] = $this->load->view('jenisbarang_table', $datalist, TRUE);
			$data['tampilkan_card'] = false;
			$this->load->view('admin_view', $data);
		}

		function updatedata()
		{
			$kodeJenisBarang = $this->input->post('kodeJenisBarang');
			$NamaJenis = $this->input->post('namaJenis');
			$Keterangan = $this->input->post('keterangan');

			$data = array(
				'namaJenis' => $NamaJenis,
				'keterangan' => $Keterangan
			);

			$this->db->where('kodeJenisBarang', $kodeJenisBarang);
			$this->db->update('tbjenisbarang', $data);

			$this->session->set_flashdata('pesan', 'Data berhasil diperbarui...');
			redirect('jenisbarang', 'refresh');
		}

	}

	
?>