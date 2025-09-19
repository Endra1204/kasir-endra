<script language="javascript">


$(document).ready(function() {
    // Ambil detail barang setelah memilih barang
    $('#kodeBarang').change(function() {
    var kodeBarang = $(this).val();
    if (kodeBarang) {
        $.ajax({
            url: "<?= base_url('transaksi/getDetailBarang') ?>",
            type: "POST",
            data: { kodeBarang: kodeBarang },
            dataType: "json",
            success: function(data) {
                if (data && data.harga && data.stok) {
                    $('#harga').val(data.harga);
                    $('#stok').val(data.stok);
                    $('#kuantitas').val('');
                    $('#ttlHarga').val('');
                } else {
                    alert('Data barang tidak ditemukan.');
                    $('#harga').val('');
                    $('#stok').val('');
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
                alert('Gagal mengambil data barang.');
            }
        });
    } else {
        $('#harga').val('');
        $('#stok').val('');
    }
});


    // Hitung total harga setelah input kuantitas
    $('#kuantitas').on('input', function() {
    var kuantitas = parseInt($(this).val()) || 0;
    var harga = parseInt($('#harga').val()) || 0;
    var stok = parseInt($('#stok').val()) || 0;

    if (kuantitas > stok) {
        Swal.fire({
            title: "Peringatan!",
            text: "Kuantitas melebihi stok yang tersedia!",
            icon: "warning"
            
        });
    
        $(this).val('');
        $('#ttlHarga').val('');
        return;
    }

    if (kuantitas && harga) {
        var total = kuantitas * harga;
        $('#ttlHarga').val(total);
    } else {
        $('#ttlHarga').val('');
    }
    });

    $('#btnSimpanCetak').click(function () {
    if (cart.length === 0) {
        alert('Keranjang belanja kosong!');
        return;
    }

    
});


});


</script>

<style>
    /* Perkecil ukuran font pada tabel */
    .tabel-keranjang th, .tabel-keranjang td {
        font-size: 12px;  /* Ukuran font lebih kecil */
        padding: 6px 8px; /* Kurangi padding agar lebih rapat */
        text-align: center;
        vertical-align: middle;
    }

    /* Atur lebar kolom agar lebih proporsional */
    #cartItems td:nth-child(1) { width: 30%; }  /* Nama Barang */
    #cartItems td:nth-child(2) { width: 20%; }  /* Harga */
    #cartItems td:nth-child(3) { width: 15%; }  /* Kuantitas */
    #cartItems td:nth-child(4) { width: 20%; }  /* Subtotal */
    #cartItems td:nth-child(5) { width: 15%; }  /* Aksi */


    /* Buat tabel lebih responsif */
    .table {
        width: 100%;
        table-layout: fixed;
        word-wrap: break-word;
    }

    /* Perkecil tombol hapus */
    .hapusCart{
        padding: 2px 6px;
        font-size: 11px;
    }

    
    .tabel-keranjang{
        margin-top: 15px;
    }
</style>





<!-- <pre>
<?php print_r($barang); ?>
</pre> -->

<div class="row">
    <div class="col-md-5">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white" style="margin-bottom:20px">
                <?php echo isset($editdata) ? "Edit Transaksi" : "Form Transaksi"; ?>
            </div>
            <div class="card-body">
            <?php
                $pesan = $this->session->flashdata('pesan');
                if ($pesan != "") {
            ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <button type="button" class="btn btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                    <?php echo $pesan; ?>                        
                </div>
            <?php } ?>

                <form name="formtransaksi" id="formtransaksi" method="post" action="<?php echo isset($editdata) ? base_url('transaksi/updatedata') : base_url('transaksi/simpandata'); ?>">
                    <?php if (isset($editdata)) { ?>
                        <input type="hidden" name="kodeTransaksi" value="<?php echo $editdata->kodeTransaksi; ?>" />
                    <?php } ?>

                    <div class="form-group">
                        <div class="row mb-3">
                            
                            <div class="col-sm-10">
                                Pilih Nama Barang
                            <select class="form-control" name="kodeBarang" id="kodeBarang">
                                <option value="" disabled <?php echo !isset($editdata) ? 'selected' : ''; ?>>-- Pilih Barang --</option>
                                <?php if (!empty($barang)) { ?>
                                    <?php foreach ($barang as $barang1) { ?>
                                        <option value="<?php echo $barang1->kodeBarang; ?>"
                                            <?php echo (isset($editdata) && $editdata->kodeBarang == $barang1->kodeBarang) ? 'selected' : ''; ?>>
                                            <?php echo $barang1->namaBarang; ?>
                                        </option>
                                    <?php } ?>
                                <?php } else { ?>
                                    <option value="" disabled>Tidak ada data barang</option>
                                <?php } ?>
                            </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row mb-3">
                            <div class="col-sm-10">
                                Kuantitas
                                <input type="number" name="kuantitas" id="kuantitas" class="form-control" />
                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <div class="row mb-3">
                        
                            <div class="col-sm-10">
                                Stok
                                <input type="number" name="stok" id="stok" class="form-control" 
                                     disabled/>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row mb-3">
                            
                            <div class="col-sm-10">
                                Harga
                                <input type="number" name="harga" id="harga" class="form-control" disabled/>
                            </div>
                        </div>
                    </div>
                    

                    <div class="form-group">
                        <div class="row mb-3">
                            
                            <div class="col-sm-10">
                                Tanggal Transaksi
                                <!-- Input yang ditampilkan di halaman -->
                                <input type="datetime-local" id="tglTransaksiDisabled" class="form-control" disabled />

                                <!-- Input tersembunyi untuk dikirim ke server -->
                                <input type="hidden" name="tglTransaksi" id="tglTransaksiHidden" />
                            </div>
                        </div>
                    </div>

                    
                    <div class="form-group">
                        <div class="row mb-3">
                            
                            <div class="col-sm-10">
                                <input type="button" value="Tambah" 
                                    class="btn btn-primary btn-sm" onClick="addToCart()" />
                                <a href="<?php echo base_url('transaksi'); ?>" class="btn btn-warning btn-sm">Batal</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>  

        
    </div>

    <div class="col-md-7">
        <div class="card mb-4 keranjang-belanja">
            <div class="card-header bg-primary text-white">
                Keranjang Belanja
            </div>
            <div class="card-body">
                <div class="row mb-3">
                        <table class="table table-bordered tabel-keranjang">
                            <thead>
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Harga</th>
                                    <th>Kuantitas</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="cartItems">
                                <!-- Item keranjang akan ditambahkan di sini secara dinamis -->
                            </tbody>
                        </table>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="totalHarga">Total</label>
                                <input type="text" id="totalHarga" class="form-control" readonly>
                            </div>
                            <div class="col-md-6">
                                <label for="tunai">Jumlah Tunai</label>
                                <input type="number" id="tunai" class="form-control">
                            </div>

                            
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label for="kembalian">Kembalian</label>
                                <input type="text" id="kembalian" class="form-control" readonly>
                            </div>

                            <div class="col-md-6">
                            <input type="button" value="Simpan dan Cetak" class="btn btn-primary btn-sm" onclick="saveAndPrint()">

                            </div>
                        </div>
                    

                    <script>
                        let cart = [];

                        function formatRupiah(angka) {
                            return new Intl.NumberFormat('id-ID').format(angka);
                        }

                        function updateCart() {
                            let cartItems = '';
                            let total = 0;

                            cart.forEach((item, index) => {
                                const subtotal = item.harga * item.kuantitas;
                                total += subtotal;

                                cartItems += `
                                    <tr>
                                        <td>${item.namaBarang}</td>
                                        <td>${formatRupiah(item.harga)}</td>
                                        <td>${item.kuantitas}</td>
                                        <td>${formatRupiah(subtotal)}</td>
                                        <td><button class="btn btn-danger btn-sm hapusCart" onclick="removeItem(${index})">Hapus</button></td>
                                    </tr>
                                `;
                            });

                            document.getElementById('cartItems').innerHTML = cartItems;
                            document.getElementById('totalHarga').value = formatRupiah(total);

                            calculateChange();
                        }
                        
                        function addItem(kodeBarang, namaBarang, harga, kuantitas) {
                            const existingIndex = cart.findIndex(item => item.namaBarang === namaBarang);

                            if (existingIndex !== -1) {
                                cart[existingIndex].kuantitas += kuantitas; // Tambahkan kuantitas jika barang sudah ada
                            } else {
                                cart.push({ kodeBarang, namaBarang, harga, kuantitas });
                            }

                            updateCart();
                        }

                        function updateQuantity(index, kuantitas) {
                            cart[index].kuantitas = parseInt(kuantitas);
                            updateCart();
                        }

                        function removeItem(index) {
                            cart.splice(index, 1);
                            updateCart();
                        }

                        function calculateChange() {
                            const totalStr = document.getElementById('totalHarga').value || '0';
                            const total = parseInt(totalStr.replace(/\./g, ''));
                            const tunai = parseInt(document.getElementById('tunai').value || 0);

                            const kembalian = tunai - total;
                            document.getElementById('kembalian').value = kembalian >= 0 ? formatRupiah(kembalian) : '';
                        }

                        document.getElementById('tunai').addEventListener('input', calculateChange);
                    </script>
                                    
                </div>
        
            </div>
        </div>
    </div>

</div>


<script>
    // Fungsi untuk mendapatkan waktu sekarang dalam format 'yyyy-MM-ddTHH:mm:ss'
    function getCurrentDateTime() {
        const now = new Date();
        const year = now.getFullYear();
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const date = String(now.getDate()).padStart(2, '0');
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        return `${year}-${month}-${date}T${hours}:${minutes}:${seconds}`;
    }

    document.addEventListener('DOMContentLoaded', function () {
        const disabledInput = document.getElementById('tglTransaksiDisabled');
        const hiddenInput = document.getElementById('tglTransaksiHidden');

        // Perbarui nilai setiap detik
        setInterval(() => {
            const currentDateTime = getCurrentDateTime();
            disabledInput.value = currentDateTime; // Update UI
            hiddenInput.value = currentDateTime; // Update hidden input untuk form
        }, 1000);
    });

    function addToCart() {
    const kodeBarang = $('#kodeBarang').val(); 
    const namaBarang = $('#kodeBarang option:selected').text();
    const harga = parseInt($('#harga').val()) || 0;
    const kuantitas = parseInt($('#kuantitas').val()) || 0;
    const stok = parseInt($('#stok').val()) || 0;

    if (!namaBarang || harga <= 0 || kuantitas <= 0) {
        Swal.fire({
            title: "Peringatan!",
            text: "Harap lengkapi data barang, harga, dan kuantitas dengan benar!",
            icon: "warning"
            
        });
        return;
    }

    

    addItem(kodeBarang, namaBarang, harga, kuantitas);

    $('#kodeBarang').val('');
    $('#harga').val('');
    $('#stok').val('');
    $('#kuantitas').val('');
    $('#ttlHarga').val('');
}

function saveAndPrint() {
    const tunaiInput = parseInt(document.getElementById('tunai').value || 0);
    const totalStr = document.getElementById('totalHarga').value || '0';
    const total = parseInt(totalStr.replace(/\./g, ''));
    
    if (cart.length === 0) {
        Swal.fire({
            title: "Peringatan!",
            text: "Keranjang belanja masih kosong!",
            icon: "warning"
            
        });
        return;
    }
    
    if (tunaiInput < total) {
        Swal.fire({
            title: "Peringatan!",
            text: "Jumlah tunai kurang dari total belanja!",
            icon: "warning"
        });
        return;
    }

    const kembalian = tunaiInput - total;

    Swal.fire({
        title: "Konfirmasi Transaksi",
        html: `
            <div style="text-align: left">
            <b>Detail Transaksi:</b><br>
            Total Belanja: ${formatRupiah(total)}<br>
            Tunai: ${formatRupiah(tunaiInput)}<br>
            Kembalian: ${formatRupiah(kembalian)}
            </div>
        `,
        icon: "question",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Simpan & Cetak",
        cancelButtonText: "Batal"
    }).then((result) => {
        if (result.isConfirmed) {
            const data = {
                cartItems: JSON.stringify(cart),
                totalHarga: total,
                tunai: tunaiInput,
                kembalian: kembalian,
                tanggalTransaksi: getCurrentDateTime()
            };

            $.ajax({
                url: '<?php echo base_url("transaksi/simpanMultipleTransaksi"); ?>',
                type: 'POST',
                data: data,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: "Berhasil!",
                            text: "Transaksi berhasil disimpan dengan No. Transaksi: " + response.noTransaksi,
                            icon: "success"
                        }).then(() => {
                            window.open(
                                '<?php echo base_url("transaksi/generatePDF/"); ?>' + response.noTransaksi +
                                '?tunai=' + tunaiInput +
                                '&kembalian=' + kembalian,
                                '_blank'
                            );
                            cart = [];
                            updateCart();
                            document.getElementById('tunai').value = '';
                            document.getElementById('kembalian').value = '';

                            
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan saat menyimpan transaksi",
                        icon: "error"
                    });
                    console.error(xhr.responseText);
                }
            });
        }
    });
}


</script>   
