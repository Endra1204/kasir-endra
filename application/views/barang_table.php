<style>
    .table th, .table td{
        text-align: center;
    }
</style>

<h3>Data Barang</h3>
  <p>Berbagai barang pada Endra Mart</p> 

  <div class="mb-3">
  
    <input type="text" id="searchInput" class="form-control" placeholder="Cari Barang">
    
  </div>  

  
  <div class="col md-6">
  <table class="table table-bordered " id="tableSearch">
  <thead>
  <tr class="table-secondary">
    <th>No</th>
    <th>Nama Barang</th>
    <th>Jenis Barang</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Aksi</th>
  </tr> 
</thead>
<tbody>
<?php
if (empty($hasil)) {
    echo "<tr><td colspan='6'>Data kosong</td></tr>";
} else {
    $no = 1;
    foreach ($hasil as $data) {
        // Ambil nama jenis barang
        $this->db->where('kodeJenisBarang', $data->kodeJenisBarang);
        $query = $this->db->get('tbjenisbarang');
        $jenisBarang = $query->row();
?>
<tr>
    <td><?php echo $no; ?></td>
    <td><?php echo $data->namaBarang; ?></td>
    <td><?php echo $jenisBarang ? $jenisBarang->namaJenis : '-'; ?></td>
    <td><?php echo 'Rp ' . number_format($data->harga, 0, ',', '.'); ?></td>
    <td><?php echo $data->stok; ?></td>
    <td>
        <a href="<?php echo base_url('Barang/editdata/' . $data->kodeBarang); ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="#" 
          onclick="hapusData('<?php echo base_url('barang/hapusdata/' . $data->kodeBarang); ?>')">
          <input type="button" value="Hapus" class="btn btn-sm btn-danger"/>
        </a>
    </td>
</tr>
<?php
        $no++;
    }
}
?>
</tbody>

  </table>
  <script>
  function hapusData(url) {
    Swal.fire({
      title: 'Apakah Anda yakin?',
      text: 'Data yang dihapus tidak dapat dikembalikan!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = url;
      }
    });
  }
</script>
</div>           
  