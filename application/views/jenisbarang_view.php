<script language="javascript">
function simpanjenisproduk() {
    var NamaJenis = $('#namaJenis').val();
    if (NamaJenis == "") {
        // alert("Nama jenis masih kosong...");
        // $('#namaJenis').focus();
        // return false;
        Swal.fire({
        title: 'Peringatan!',
        text: 'Nama jenis masih kosong...',
        icon: 'warning',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'OK',
        allowOutsideClick: false, // Mencegah popup tertutup ketika klik di luar
        didClose: () => {
        $('#namaJenis').focus();
        }
        });
        return false;    
    }      
        
    var Keterangan = $('#keterangan').val();
    if (Keterangan == "") {
        // alert("Keterangan masih kosong...");
        // $('#keterangan').focus();
        Swal.fire({
            title: 'Peringatan!',
            text: 'Keterangan masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
            $('#keterangan').focus();
            }

        });
        return false;    
    }
    
    $('#formjenisproduk').submit();
}

// Fokuskan kursor ke input "Masukkan Nama Jenis" dan posisikan di akhir teks
$(document).ready(function() {
    <?php if (isset($editdata)) { ?>
        $('#namaJenis').focus();
        let namaJenisInput = $('#namaJenis')[0];
        namaJenisInput.setSelectionRange(namaJenisInput.value.length, namaJenisInput.value.length); // Pindahkan kursor ke akhir teks
    <?php } ?>
});
</script>

<div class="col md-6">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white" style="margin-bottom:20px">
            <?php echo isset($editdata) ? "Edit Data Jenis Barang" : "Form Data Jenis Barang"; ?>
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

            <form name="formjenisproduk" id="formjenisproduk" method="post" action="<?php echo isset($editdata) ? base_url('jenisbarang/updatedata') : base_url('jenisbarang/simpandata'); ?>">
                <?php if (isset($editdata)) { ?>
                    <input type="hidden" name="kodeJenisBarang" value="<?php echo $editdata->kodeJenisBarang; ?>" />
                <?php } ?>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Nama Jenis</div>
                        <div class="col-sm-10">
                            <input type="text" name="namaJenis" id="namaJenis" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->namaJenis : ''; ?>" />
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Keterangan</div>
                        <div class="col-sm-10">
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="3"><?php echo isset($editdata) ? $editdata->keterangan : ''; ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <input type="button" value="<?php echo isset($editdata) ? 'Update' : 'Simpan'; ?>" 
                                   class="btn btn-primary btn-sm" onClick="simpanjenisproduk();" />
                            <a href="<?php echo base_url('jenisbarang'); ?>" class="btn btn-warning btn-sm">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>  
</div>
