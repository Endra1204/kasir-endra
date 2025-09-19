<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Transaksi</title>
    <style>
        @page {
            margin: 10mm 15mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }
        .header h2 {
            margin: 0 0 5px 0;
            font-size: 18px;
        }
        .header p {
            margin: 3px 0;
        }
        .info {
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            padding: 0 10px;
        }
        .info-table {
            width: 100%;
            border: none;
            margin-bottom: 10px;
        }
        .info-table td {
            padding: 3px 0;
            border: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .items-table th {
            text-align: center;
        }
        .items-table td:first-child {
            text-align: center;
            width: 40px;
        }
        .items-table td:nth-child(2) {
            width: 40%;
            text-align: center;
        }
        .items-table td:nth-child(3) {
            text-align: center;
            width: 80px;
        }
        .items-table td:nth-child(4),
        .items-table td:nth-child(5) {
            text-align: center;
            width: 120px;
        }
        .total-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 15px;
            padding-right: 10px;
        }
        .total-table {
            width: 300px;
            margin-bottom: 15px;
        }
        .total-table td {
            border: none;
            padding: 5px 10px;
            font-size: 11px;
        }
        .total-table tr:last-child td {
            font-weight: bold;
            /* border-top: 1px solid #ddd; */
            padding-top: 8px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
            padding: 10px 0;
            border-top: 1px solid #ddd;
        }
        .footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Endra Mart</h2>
        <p>Jl. Taman Jimbaran IX B No 99</p>
        <p>Telp: 081234567899</p>
    </div>

    <div class="info">
        <table class="info-table">
            <tr>
                <td style="width: 120px;">No. Transaksi</td>
                <td>: <?php echo $noTransaksi; ?></td>
                <td style="text-align: right;">Tanggal: <?php echo date('d/m/Y H:i', strtotime($tanggalTransaksi)); ?></td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kuantitas</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach($transactions as $item): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $item->namaBarang; ?></td>
                    <td><?php echo $item->kuantitas; ?></td>
                    <td>Rp <?php echo number_format($item->totalHarga/$item->kuantitas, 0, ',', '.'); ?></td>
                    <td>Rp <?php echo number_format($item->totalHarga, 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="total-section">
        <table class="total-table">
            <tr>
                <td style="width: 100px;">Total</td>
                <td>: Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Tunai</td>
                <td>: Rp <?php echo number_format($tunai, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td>Kembalian</td>
                <td>: Rp <?php echo number_format($kembalian, 0, ',', '.'); ?></td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja di toko kami</p>
    </div>
</body>
</html>