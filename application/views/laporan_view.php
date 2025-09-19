<style>
    .table th, .table td{
        text-align: center;
    }

    .btn {
    padding: 0.375rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 0.25rem;
    cursor: pointer;
    border: 1px solid transparent;
    }

    .btn-primary {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
    }

    .btn-secondary {
    background-color: #6c757d;
    color: white;
    border-color: #6c757d;
    }

    .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
    }

    .form-control {
    display: block;
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    }

    .mb-3 {
    margin-bottom: 1rem;
    }

    .ms-2 {
    margin-left: 0.5rem;
    }
</style>

<div class="col md-6">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white" style="margin-bottom:20px">
            Daftar Laporan
        </div>
        <div class="card-body">
            <table class="table table-bordered ">
                <thead>
                <tr class="table-secondary">
                    <th>No</th>
                    <th>Nama Laporan</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr> 
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Laporan Penjualan per Tanggal</td>
                        <td>Berisi tentang daftar penjualan harian yang bisa dipilih berdasarkan tanggal</td>
                        <td>
                            <button onclick="showDatePicker()" class="btn btn-sm btn-primary">Cetak</button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Laporan Penjualan per Bulan</td>
                        <td>Berisi tentang daftar penjualan bulanan yang bisa dipilih berdasarkan bulan</td>
                        <td>
                            <button onclick="showMonthPicker()" class="btn btn-sm btn-primary">Cetak</button>
                        </td>
                    </tr>
                    

                    <!-- Form modal Date Picker -->
                    <div id="datePickerModal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; border:1px solid #ccc; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius:5px;">
                        <h4>Pilih Tanggal Laporan</h4>
                        <input type="date" id="reportDate" class="form-control mb-3">
                        <button onclick="handlePrint()" class="btn btn-primary">OK</button>
                        <button onclick="closeDatePicker()" class="btn btn-warning ms-2">Batal</button>
                    </div>

                    <!-- Form Modal Month Picker -->
                    <div id="monthPickerModal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); background:white; padding:20px; border:1px solid #ccc; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius:5px;">
                        <h4>Pilih Bulan Laporan</h4>
                        <select id="monthSelect" class="form-control mb-3">
                            <option value="" selected disabled>-- Pilih Bulan --</option>
                            <option value="01">Januari</option>
                            <option value="02">Februari</option>
                            <option value="03">Maret</option>
                            <option value="04">April</option>
                            <option value="05">Mei</option>
                            <option value="06">Juni</option>
                            <option value="07">Juli</option>
                            <option value="08">Agustus</option>
                            <option value="09">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                        <select id="yearSelect" class="form-control mb-3">
                            <?php 
                            $currentYear = date('Y');
                            for($year = $currentYear; $year >= $currentYear - 5; $year--) {
                                echo "<option value='$year'>$year</option>";
                            }
                            ?>
                        </select>
                        <button onclick="handlePrintMonthly()" class="btn btn-primary">OK</button>
                        <button onclick="closeMonthPicker()" class="btn btn-warning ms-2">Batal</button>
                    </div>
                
                
                </tbody>
            </table>
        </div>
    </div>   
    
</div>

<script>
    function showDatePicker() {
    document.getElementById('datePickerModal').style.display = 'block';
    }

    function closeDatePicker() {
    document.getElementById('datePickerModal').style.display = 'none';
    }

    function handlePrint() {
    const selectedDate = document.getElementById('reportDate').value;
    if(selectedDate) {
        // Buat form untuk submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo base_url("laporan/cetakLaporanPerTanggal"); ?>';
        form.target = '_blank';

        // Input untuk tanggal
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'tanggal';
        input.value = selectedDate;
        
        form.appendChild(input);
        document.body.appendChild(form);
        
        // Submit form
        form.submit();
        
        // Hapus form
        document.body.removeChild(form);
        
        // Tutup modal
        closeDatePicker();
    } else {
        Swal.fire({
            title: 'Peringatan!',
            text: 'Silahkan pilih tanggal terlebih dahulu',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    }
    }

    // ================== Script Untuk pilih bulan ==============================

    function showMonthPicker() {
    document.getElementById('monthPickerModal').style.display = 'block';
    }

    function closeMonthPicker() {
    document.getElementById('monthPickerModal').style.display = 'none';
    }

    function handlePrintMonthly() {
    const selectedMonth = document.getElementById('monthSelect').value;
    const selectedYear = document.getElementById('yearSelect').value;
    
    if(selectedMonth && selectedYear) {
        // Buat form untuk submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo base_url("laporan/cetakLaporanPerBulan"); ?>';
        form.target = '_blank';

        // Input untuk bulan
        const monthInput = document.createElement('input');
        monthInput.type = 'hidden';
        monthInput.name = 'bulan';
        monthInput.value = selectedMonth;
        
        // Input untuk tahun
        const yearInput = document.createElement('input');
        yearInput.type = 'hidden';
        yearInput.name = 'tahun';
        yearInput.value = selectedYear;
        
        form.appendChild(monthInput);
        form.appendChild(yearInput);
        document.body.appendChild(form);
        
        // Submit form
        form.submit();
        
        // Hapus form
        document.body.removeChild(form);
        
        // Tutup modal
        closeMonthPicker();
    } else {
        
        Swal.fire({
            title: 'Peringatan!',
            text: 'Silahkan pilih bulan dan tahun terlebih dahulu',
            icon: 'warning',
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    }
    }

    
    // Gabungkan kedua event handler menjadi satu
    window.onclick = function(event) {
        const dateModal = document.getElementById('datePickerModal');
        const monthModal = document.getElementById('monthPickerModal');
        
        if (event.target == dateModal) {
            closeDatePicker();
        }
        
        if (event.target == monthModal) {
            closeMonthPicker();
        }
    }

    
</script>