<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            
        }
        .bulan{
            text-align: left;
        }
        .nama-toko{
            font-size: 25px;
        }
        .no-telp {
            border-bottom: 1px solid #ddd;
            padding-bottom : 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
        }
        th {
            background-color: #f2f2f2;
        }
        .total {
            text-align: right;
            font-weight: bold;
            margin-top: 20px;
        }
        
        .table th, .table td{
            text-align: center;
        }

    </style>
</head>
<body>
    <div class="header">
        <h2 class="nama-toko">Endra Mart</h2>
        <p>Jl. Taman Jimbaran IX B No 99</p>
        <p class="no-telp">Telp: 081234567899</p>
        
        <h2>Laporan Penjualan Bulanan</h2>
        <p class="bulan">Bulan: <?php 
            $nama_bulan = array(
                '01' => 'Januari',
                '02' => 'Februari',
                '03' => 'Maret',
                '04' => 'April',
                '05' => 'Mei',
                '06' => 'Juni',
                '07' => 'Juli',
                '08' => 'Agustus',
                '09' => 'September',
                '10' => 'Oktober',
                '11' => 'November',
                '12' => 'Desember'
            );
            echo $nama_bulan[$bulan] . ' ' . $tahun;
        ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($transactions as $trans): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $trans->noTransaksi; ?></td>
                <td><?php echo date('d-m-Y H:i:s', strtotime($trans->tanggalTransaksi)); ?></td>
                <td align="right">Rp <?php echo number_format($trans->totalHarga, 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" align="center"><strong>Total Penjualan</strong></td>
                <td align="right"><strong>Rp <?php echo number_format($totalPenjualan, 0, ',', '.'); ?></strong></td>
            </tr>
        </tfoot>
    </table>
    <?php
    function getTanggalIndonesia() {
        $bulan = array(
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        );
        $tanggal = date('d');
        $bulan_index = date('n');
        $tahun = date('Y');
        
        return $tanggal . ' ' . $bulan[$bulan_index] . ' ' . $tahun;
    }
    ?>

    <br><br><br>
    <p style="text-align: right;">Jimbaran, <?php echo getTanggalIndonesia(); ?></p>
    <br><br>
    <p style="text-align: right;">Admin - <?php echo $namaLengkap; ?></p>

    
</html>