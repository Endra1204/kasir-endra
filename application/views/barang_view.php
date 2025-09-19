<script language="javascript">
function simpanbarang() {
    var NamaBarang = $('#namaBarang').val();
    if (NamaBarang == "") {
        // alert("Nama barang masih kosong...");
        // $('#namaBarang').focus();
        Swal.fire({
            title: 'Peringatan!',
            text: 'Nama Barang masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
            $('#namaBarang').focus();
            }

        });
        return false;    
    }    

    var KodeJenisBarang = $('#kodeJenisBarang').val();
    if (KodeJenisBarang == "") {
        alert("Jenis barang masih kosong...");
        $('#kodeJenisBarang').focus();
        return false;    
        
    } 


    var Stok = $('#stok').val();
    if (Stok == "") {
        // alert("Jumlah stok masih kosong...");
        // $('#stok').focus();
        Swal.fire({
            title: 'Peringatan!',
            text: 'Jumlah stok masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
            $('#stok').focus();
            }

        });
        return false;    
    } 

    var Harga = $('#harga').val();
    if (Harga == "") {
        // alert("Harga masih kosong...");
        // $('#harga').focus();
        Swal.fire({
            title: 'Peringatan!',
            text: 'Harga masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
            $('#harga').focus();
            }

        });
        return false;    
    } 
    
    
    $('#formbarang').submit();
}

// Fokuskan kursor ke input "Masukkan Nama Jenis" dan posisikan di akhir teks
$(document).ready(function() {
    <?php if (isset($editdata)) { ?>
        $('#namaBarang').focus();
        let namaBarangInput = $('#namaBarang')[0];
        namaBarangInput.setSelectionRange(namaBarangInput.value.length, namaBarangInput.value.length); // Pindahkan kursor ke akhir teks
    <?php } ?>
});
</script>

<div class="col md-6">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white" style="margin-bottom:20px">
            <?php echo isset($editdata) ? "Edit Data  Barang" : "Form Data Barang"; ?>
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

            <form name="formbarang" id="formbarang" method="post" action="<?php echo isset($editdata) ? base_url('barang/updatedata') : base_url('barang/simpandata'); ?>">
                <?php if (isset($editdata)) { ?>
                    <input type="hidden" name="kodeBarang" value="<?php echo $editdata->kodeBarang; ?>" />
                <?php } ?>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Nama Barang</div>
                        <div class="col-sm-10">
                            <input type="text" name="namaBarang" id="namaBarang" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->namaBarang : ''; ?>" />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Jenis Barang</div>
                        <div class="col-sm-10">
                        <select class="form-control" name="kodeJenisBarang" id="kodeJenisBarang">
                            <option value="" disabled <?php echo !isset($editdata) ? 'selected' : ''; ?>>-- Pilih Jenis Barang --</option>
                            <?php if (!empty($jenis_barang)) { ?>
                                <?php foreach ($jenis_barang as $jenis) { ?>
                                    <option value="<?php echo $jenis->kodeJenisBarang; ?>"
                                        <?php echo (isset($editdata) && $editdata->kodeJenisBarang == $jenis->kodeJenisBarang) ? 'selected' : ''; ?>>
                                        <?php echo $jenis->namaJenis; ?>
                                    </option>
                                <?php } ?>
                            <?php } else { ?>
                                <option value="" disabled>Tidak ada data jenis barang</option>
                            <?php } ?>
                        </select>
                        </div>
                    </div>
                </div>

                
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Jumlah Stok</div>
                        <div class="col-sm-10">
                            <input type="number" name="stok" id="stok" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->stok : ''; ?>" />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Harga</div>
                        <div class="col-sm-10">
                            <input type="number" name="harga" id="harga" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->harga : ''; ?>" />
                        </div>
                    </div>
                </div>
                
                
                
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <input type="button" value="<?php echo isset($editdata) ? 'Update' : 'Simpan'; ?>" 
                                   class="btn btn-primary btn-sm" onClick="simpanbarang();" />
                            <a href="<?php echo base_url('barang'); ?>" class="btn btn-warning btn-sm">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>  
</div>
