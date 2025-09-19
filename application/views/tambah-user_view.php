<script language="javascript">
function simpanuser() {
    var Username = $('#username').val().trim();
    var Password = $('#password').val();
    var NamaLengkap = $('#namalengkap').val().trim();
    var Level = $('#level').val();

    // Validate Username
    if (Username === "") {
        Swal.fire({
            title: 'Peringatan!',
            text: 'Username masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
                $('#username').focus();
            }
        });
        return false;    
    }  
    
    // Validate Password
    if (Password === "") {
        Swal.fire({
            title: 'Peringatan!',
            text: 'Password masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
                $('#password').focus();
            }
        });
        return false;    
    }  
        
    // Validate Nama Lengkap
    if (NamaLengkap === "") {
        Swal.fire({
            title: 'Peringatan!',
            text: 'Nama Lengkap masih kosong...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
                $('#namalengkap').focus();
            }
        });
        return false;    
    }

    // Validate Level
    if (Level === null || Level === "") {
        Swal.fire({
            title: 'Peringatan!',
            text: 'Level belum dipilih...',
            icon: 'warning',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'OK',
            allowOutsideClick: false,
            didClose: () => {
                $('#level').focus();
            }
        });
        return false;    
    }
    
    $('#formtambahuser').submit();
}

// Fokuskan kursor ke input "Masukkan Nama Jenis" dan posisikan di akhir teks
$(document).ready(function() {
    <?php if (isset($editdata)) { ?>
        $('#username').focus();
        let namaJenisInput = $('#username')[0];
        namaJenisInput.setSelectionRange(namaJenisInput.value.length, namaJenisInput.value.length); // Pindahkan kursor ke akhir teks
    <?php } ?>
});
</script>

<div class="col md-6">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white" style="margin-bottom:20px">
            <?php echo isset($editdata) ? "Edit Data User" : "Form Data User"; ?>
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

            <form name="formtambahuser" id="formtambahuser" method="post" action="<?php echo isset($editdata) ? base_url('TambahUser/updatedata') : base_url('TambahUser/simpandata'); ?>">
            <input type="hidden" name="kodeLogin" value="<?php echo isset($editdata) ? $editdata->kodeLogin : ''; ?>" />

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Username</div>
                        <div class="col-sm-10">
                            <input type="text" name="username" id="username" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->userName : ''; ?>" />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Password</div>
                        <div class="col-sm-10">
                            <input type="password" name="password" id="password" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->password : ''; ?>" />
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Masukkan Nama Lengkap</div>
                        <div class="col-sm-10">
                            <input type="text" name="namalengkap" id="namalengkap" class="form-control" 
                                value="<?php echo isset($editdata) ? $editdata->namaLengkap : ''; ?>" />
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2">Level</div>
                        <div class="col-sm-10">
                        <select class="form-control" name="level" id="level">
                            <option value="" <?php echo (!isset($editdata) || $editdata->level == '') ? 'selected' : ''; ?> disabled >-- Pilih Level --</option>
                            <option value="admin" <?php echo (isset($editdata) && $editdata->level == 'admin') ? 'selected' : ''; ?> >Admin</option>
                            <option value="kasir" <?php echo (isset($editdata) && $editdata->level == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                            
                        </select>
                        </div>
                    </div>
                </div>

    
                
                <div class="form-group">
                    <div class="row mb-3">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-10">
                            <input type="button" value="<?php echo isset($editdata) ? 'Update' : 'Simpan'; ?>" 
                                   class="btn btn-primary btn-sm" onClick="simpanuser();" />
                            <a href="<?php echo base_url('tambahuser'); ?>" class="btn btn-warning btn-sm">Batal</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>  
</div>
