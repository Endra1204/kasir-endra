<?php
	class TambahUser extends CI_Controller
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
			$data['konten']=$this->load->view('tambah-user_view','',TRUE);
			$data['table']=$this->load->view('tambah-user_table',$datalist,TRUE);
			$data['tampilkan_card'] = false;
			$this->load->view('admin_view',$data);	
		}
		
		function simpandata()
		{
			// Retrieve input data
			$Username = trim($this->input->post('username'));
			$Password = $this->input->post('password');
			$NamaLengkap = trim($this->input->post('namalengkap'));
			$Level = $this->input->post('level');

			// Validate input
			if (empty($Username) || empty($Password) || empty($NamaLengkap) || empty($Level)) {
				$this->session->set_flashdata('pesan', 'Semua field harus diisi.');
				redirect('tambahuser', 'refresh');
				return;
			}

			// Check if username already exists
			$existing_user = $this->db->get_where('tblogin', array('userName' => $Username))->row();
			if ($existing_user) {
				$this->session->set_flashdata('pesan', 'Username sudah ada. Silakan pilih username lain.');
				redirect('tambahuser', 'refresh');
				return;
			}

			// Prepare data for insertion
			$data = array(
				'userName' => $Username,
				'password' => $Password,
				'namaLengkap' => $NamaLengkap,
				'level' => $Level
			);

			// Insert data
			$this->db->insert('tblogin', $data);

			// Check if insertion was successful
			if ($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('pesan', 'Data berhasil disimpan.');
			} else {
				$this->session->set_flashdata('pesan', 'Gagal menyimpan data.');
			}

			redirect('tambahuser', 'refresh');
		}

		function tampildata()
		{
			$sql="select * from tblogin";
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


		function hapusdata($kodeLogin)
		{
			
			$this->db->where('kodeLogin', $kodeLogin); 
			$this->db->delete('tblogin'); 

			// Set pesan dan redirect
			$this->session->set_flashdata('pesan', 'Data berhasil dihapus...');
			redirect('tambahuser', 'refresh');
		}

		function editdata($kodeLogin)
		{
			// Ambil data berdasarkan kodeJenisBarang
			$this->db->where('kodeLogin', $kodeLogin);
			$query = $this->db->get('tblogin');
			$data['editdata'] = $query->row();

			// Tampilkan data di form yang sama
			$datalist['hasil'] = $this->tampildata();
			$data['konten'] = $this->load->view('tambah-user_view', $data, TRUE);
			$data['table'] = $this->load->view('tambah-user_table', $datalist, TRUE);
			$data['tampilkan_card'] = false;
			$this->load->view('admin_view', $data);
		}

		function updatedata()
		{
			// Retrieve input data
			$kodeLogin = $this->input->post('kodeLogin');
			$Username = trim($this->input->post('username'));
			$Password = $this->input->post('password');
			$NamaLengkap = trim($this->input->post('namalengkap'));
			$Level = $this->input->post('level');

			// Validate input
			if (empty($kodeLogin) || empty($Username) || empty($Password) || empty($NamaLengkap) || empty($Level)) {
				$this->session->set_flashdata('pesan', 'Semua field harus diisi.');
				redirect('tambahuser', 'refresh');
				return;
			}

			// Check if username is already taken by another user
			$existing_user = $this->db->where('userName', $Username)
									->where('kodeLogin !=', $kodeLogin)
									->get('tblogin')
									->row();
			
			if ($existing_user) {
				$this->session->set_flashdata('pesan', 'Username sudah digunakan. Silakan pilih username lain.');
				redirect('tambahuser', 'refresh');
				return;
			}

			// Prepare data for update
			$data = array(
				'userName' => $Username,
				'password' => $Password,
				'namaLengkap' => $NamaLengkap,
				'level' => $Level
			);

			// Update data
			$this->db->where('kodeLogin', $kodeLogin);
			$this->db->update('tblogin', $data);

			// Check if update was successful
			if ($this->db->affected_rows() > 0) {
				$this->session->set_flashdata('pesan', 'Data berhasil diperbarui.');
			} else {
				$this->session->set_flashdata('pesan', 'Tidak ada perubahan data.');
			}

			redirect('tambahuser', 'refresh');
		}

	}

	
?>