<?php
	class Barang extends CI_Controller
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
            $data['jenis_barang'] = $this->get_jenis_barang();
            
			$data['konten']=$this->load->view('barang_view',$data,TRUE);
			$data['table']=$this->load->view('barang_table',$datalist,TRUE);

            $data['tampilkan_card'] = false;
			$this->load->view('admin_view',$data);	
		}
		
		function simpandata()
        {
            $KodeJenisBarang = $this->input->post('kodeJenisBarang');
            $NamaBarang = $this->input->post('namaBarang');
            $Stok = $this->input->post('stok');
            $Harga = $this->input->post('harga');

            if (empty($KodeJenisBarang)) {
                $this->session->set_flashdata('pesan', 'Jenis Barang harus dipilih!');
                redirect('barang'); // Kembali ke form dengan pesan error
                return;
            }

            $data = array(
                'kodeJenisBarang' => $KodeJenisBarang,
                'namaBarang' => $NamaBarang,
                'stok' => $Stok,
                'harga' => $Harga
            );

            $this->db->insert('tbbarang', $data);
            $this->session->set_flashdata('pesan', 'Data sudah disimpan...');
            redirect('barang');
        }

		function tampildata()
		{
			$sql="select * from tbbarang";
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


		function hapusdata($kodeBarang)
		{
			$this->db->where('kodeBarang', $kodeBarang); 
			$this->db->delete('tbbarang'); 

			
			$this->session->set_flashdata('pesan', 'Data berhasil dihapus...');
			redirect('barang', 'refresh');
		}

		function editdata($kodeBarang)
        {
            $this->db->where('kodeBarang', $kodeBarang);
            $query = $this->db->get('tbbarang');
            $data['editdata'] = $query->row();

            // Ambil data jenis barang
            $data['jenis_barang'] = $this->get_jenis_barang();

            $datalist['hasil'] = $this->tampildata();
            $data['konten'] = $this->load->view('barang_view', $data, TRUE);
            $data['table'] = $this->load->view('barang_table', $datalist, TRUE);
            $data['tampilkan_card'] = false;
            $this->load->view('admin_view', $data);
        }

        function updatedata()
        {
            $KodeBarang = $this->input->post('kodeBarang');
            $KodeJenisBarang = $this->input->post('kodeJenisBarang');
            $NamaBarang = $this->input->post('namaBarang');
            $Stok = $this->input->post('stok');
            $Harga = $this->input->post('harga');

            $data = array(
                'kodeJenisBarang' => $KodeJenisBarang,
                'namaBarang' => $NamaBarang,
                'stok' => $Stok,
                'harga' => $Harga
            );

            $this->db->where('kodeBarang', $KodeBarang);
            $this->db->update('tbbarang', $data);

            $this->session->set_flashdata('pesan', 'Data berhasil diperbarui...');
            redirect('barang', 'refresh');
        }

        function get_jenis_barang()
        {
            $this->db->select('kodeJenisBarang, namaJenis');
            $this->db->from('tbjenisbarang');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                return $query->result(); // Kembalikan data sebagai array objek
            } else {
                return []; // Kembalikan array kosong jika tidak ada data
            }
        }
	}

	
?>