<style>
    .table th, .table td{
        text-align: center;
    }
</style>

<h3>Data Jenis Barang</h3>
  <p>Berbagai jenis barang pada Endra Mart</p> 

  

  <div class="col md-6">
  <table class="table table-bordered ">
    <thead>
      <tr class="table-secondary">
        <th>No</th>
        <th>Nama Jenis</th>
        <th>Keterngan</th>
        <th>Aksi</th>
      </tr> 
    </thead>
    <tbody>
    <?php
      if(empty($hasil))
      {
        echo "<tr><td colspan='6'>Data kosong</td></tr>";	
      }
      else
      {
        $no=1;
        foreach($hasil as $data):
    ?>
      <tr>
        <td><?php echo $no; ?></td>
        <td><?php echo $data->namaJenis; ?></td>
        <td><?php echo $data->keterangan; ?></td>
        <td>
          
        <a href="<?php echo base_url('Jenisbarang/editdata/' . $data->kodeJenisBarang); ?>">
            <input type="button" value="Edit" class="btn btn-sm btn-primary" />
        </a>

        <a href="#" 
          onclick="hapusData('<?php echo base_url('jenisbarang/hapusdata/' . $data->kodeJenisBarang); ?>')">
          <input type="button" value="Hapus" class="btn btn-sm btn-danger"/>
        </a>
              
        </td>
      </tr>
      <?php
        $no++;
        endforeach;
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
  