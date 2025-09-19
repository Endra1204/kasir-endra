<?php
	class Transaksi extends CI_Controller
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
            $data['barang'] = $this->get_barang();
			$data['konten']=$this->load->view('transaksi_view', $data, TRUE);
            $data['table']=$this->load->view('transaksi_table',$datalist,TRUE);
            $data['tampilkan_card'] = false;
			$this->load->view('admin_view',$data);	
		}
		

        public function generateNoTransaksi() {
            $today = date('Ymd');
            
            // Get last transaction number for today
            $this->db->select('noTransaksi');
            $this->db->from('tbtransaksi');
            $this->db->like('noTransaksi', 'TRX' . $today, 'after');
            $this->db->order_by('noTransaksi', 'DESC');
            $this->db->limit(1);
            $query = $this->db->get();
            
            if ($query->num_rows() > 0) {
                $lastNo = $query->row()->noTransaksi;
                $lastNumber = (int)substr($lastNo, -4);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            
            // Format: TRX + YYYYMMDD + 4 digit number
             return 'TRX' . $today . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        }

        public function simpanMultipleTransaksi() {
            // Get POST data
            $items = json_decode($this->input->post('cartItems'), true);
            $totalHarga = $this->input->post('totalHarga');
            $tunai = $this->input->post('tunai');
            $kembalian = $this->input->post('kembalian');
            $tanggalTransaksi = $this->input->post('tanggalTransaksi');
            
            $this->db->trans_start();
        
            try {
                $noTransaksi = $this->generateNoTransaksi();
                
                foreach ($items as $item) {
                    $this->db->select('stok');
                    $this->db->where('kodeBarang', $item['kodeBarang']);
                    $query = $this->db->get('tbbarang');
                    $barang = $query->row();
        
                    if (!$barang) {
                        throw new Exception('Barang tidak ditemukan dengan kode: ' . $item['kodeBarang']);
                    }
        
                    if ($barang->stok < $item['kuantitas']) {
                        throw new Exception('Stok tidak mencukupi untuk ' . $item['namaBarang']);
                    }
        
                    $data = array(
                        'noTransaksi' => $noTransaksi, // Tambahkan noTransaksi
                        'kodeBarang' => $item['kodeBarang'],
                        'kuantitas' => $item['kuantitas'],
                        'tanggalTransaksi' => $tanggalTransaksi,
                        'totalHarga' => $item['harga'] * $item['kuantitas']
                    );
                    
                    $this->db->insert('tbtransaksi', $data);
        
                    $stokBaru = $barang->stok - $item['kuantitas'];
                    $this->db->where('kodeBarang', $item['kodeBarang']);
                    $this->db->update('tbbarang', ['stok' => $stokBaru]);
                }
        
                $this->db->trans_complete();
        
                $response = array(
                    'status' => 'success',
                    'message' => 'Transaksi berhasil disimpan',
                    'noTransaksi' => $noTransaksi 
                );
            } catch (Exception $e) {
                $this->db->trans_rollback();
                $response = array(
                    'status' => 'error',
                    'message' => $e->getMessage()
                );
            }
        
            echo json_encode($response);
        }

        public function generatePDF($noTransaksi) {
            // Load library dompdf
            $this->load->library('pdf');
            
            // Ambil data transaksi
            $this->db->select('tr.*, br.namaBarang');
            $this->db->from('tbtransaksi tr');
            $this->db->join('tbbarang br', 'tr.kodeBarang = br.kodeBarang');
            $this->db->where('tr.noTransaksi', $noTransaksi);
            $query = $this->db->get();
            $transactions = $query->result();
        
            // Hitung total
            $total = 0;
            foreach($transactions as $trans) {
                $total += $trans->totalHarga;
            }
        
            // Data untuk view
            $data = array(
                'transactions' => $transactions,
                'total' => $total,
                'tunai' => $this->input->get('tunai'),
                'kembalian' => $this->input->get('kembalian'),
                'tanggalTransaksi' => $transactions[0]->tanggalTransaksi,
                'noTransaksi' => $noTransaksi
            );
        
            // Load view untuk PDF
            $html = $this->load->view('nota_pdf', $data, true);
        
            // Create PDF
            $this->pdf->load_html($html);
            $this->pdf->render();
            $this->pdf->stream("nota_" . $noTransaksi . ".pdf", array('Attachment' => false));
        }
        

        function tampildata()
		{
			$sql="select * from tbtransaksi";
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

        function get_barang()
        {
            $this->db->select('kodeBarang, namaBarang');
            $this->db->from('tbbarang');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                return $query->result(); // Kembalikan data sebagai array objek
            } else {
                return []; // Kembalikan array kosong jika tidak ada data
            }
        }

        public function getDetailBarang()
        {
            $kodeBarang = $this->input->post('kodeBarang');
            $this->db->select('harga, stok');
            $this->db->from('tbbarang');
            $this->db->where('kodeBarang', $kodeBarang);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                echo json_encode($query->row());
            } else {
                echo json_encode(null);
            }
        }


	}

	
?>