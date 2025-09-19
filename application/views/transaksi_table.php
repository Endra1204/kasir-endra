<style>
    .table th, .table td {
        text-align: center;
        
    }
    .no-column{
        width: 8%;
    }
    .harga-column{
        width: 15%;
    }
    .kuantitas-column{
        width: 13%;
    }
</style>

<h3>Data Transaksi</h3>
<p>Daftar Transaksi Pembelian pada Endra Mart</p> 

<div class="mb-3">
    <input type="text" id="searchInput" class="form-control" placeholder="Pencarian...">
</div>  

<div class="col md-6">
    <table class="table table-bordered" id="tableSearch">
        <thead>
            <tr class="table-secondary">
                <th class="no-column">No.</th>
                <th>No. Transaksi</th>
                <th>Tanggal Transaksi</th>
                <th>Nama Barang</th>
                <th class="harga-column">Harga Jual</th>
                <th class="kuantitas-column">Kuantitas</th>
            </tr> 
        </thead>
        <tbody>
            <?php
            if (empty($hasil)) {
                echo "<tr><td colspan='6'>Data kosong</td></tr>";
            } else {
                // Urutkan array berdasarkan tanggal transaksi
                usort($hasil, function($a, $b) {
                    return strtotime($b->tanggalTransaksi) - strtotime($a->tanggalTransaksi);
                });
                
                $no = 1;
                foreach ($hasil as $data) {
                    $this->db->where('kodeBarang', $data->kodeBarang);
                    $query = $this->db->get('tbbarang');
                    $Barang = $query->row();
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo $data->noTransaksi; ?></td>
                <td><?php echo $data->tanggalTransaksi; ?></td>
                <td><?php echo $Barang ? $Barang->namaBarang : '-'; ?></td>
                <td><?php echo $Barang ? 'Rp ' . number_format($Barang->harga, 0, ',', '.') : '-'; ?></td>
                <td><?php echo $data->kuantitas; ?></td>
            </tr>
            <?php
                    $no++;
                }
            }
            ?>
        </tbody>
    </table>
</div>