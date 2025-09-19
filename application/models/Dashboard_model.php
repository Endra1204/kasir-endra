<?php
class Dashboard_model extends CI_Model {

    public function getJumlahBarang() {
        return $this->db->count_all('tbbarang');
    }

    public function getJumlahTransaksiHariIni() {
        $this->db->select('COUNT(DISTINCT noTransaksi) AS total');
        $this->db->where('DATE(tanggalTransaksi)', date('Y-m-d'));
        $query = $this->db->get('tbtransaksi');
        return $query->row()->total;
    }
    

    public function getJumlahJenisBarang() {
        return $this->db->count_all('tblogin');
    }
}
?>
