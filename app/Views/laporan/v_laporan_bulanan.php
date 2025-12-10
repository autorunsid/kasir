<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $subjudul ?></h3>

            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <div class="row">
                <div class="col-sm-2">
                    <div class="form-group">
                        <label>Bulan :</label>
                        <select name="bulan" id="bulan" class="form-control">
                            <option value="">--Pilih Bulan---</option>
                            <?php for ($i = 1; $i <= 12; $i++) { ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Tahun :</label>
                        <div class="col-8 input-group">
                            <select name="tahun" id="tahun" class="form-control">
                                <option value="">--Pilih Tahun---</option>
                                <?php
                                $startYear = date('Y') - 5;
                                $endYear = date('Y') + 7;
                                for ($i = $startYear; $i <= $endYear; $i++) { ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php } ?>
                            </select>
                            <span class="input-group-append">
                                <button class="btn btn-primary btn-flat" onclick="ViewTabelLaporan()" data-toggle="modal" data-target="#modal-default">
                                    <i class="nav-icon fas fa-file-invoice"></i> View Report
                                </button>
                                <button class="btn btn-success btn-flat" onclick="PrintLaporan()">
                                    <i class="fas fa-print"></i> Print Report
                                </button>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <hr>
                    <div class="Tabel"></div>
                </div>
            </div>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>

<script>
    function ViewTabelLaporan() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();
        if (bulan == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Bulan Belum Dipilih!",
            });
        } else if (tahun == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Tahun Belum Dipilih!",
            });
        } else {
            $.ajax({
                type: "POST",
                url: "<?= base_url('Laporan/ViewLaporanBulanan') ?>",
                data: {
                    bulan: bulan,
                    tahun: tahun,
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.data) {
                        $('.Tabel').html(response.data);
                    }
                }
            });
        }
    }

    function PrintLaporan() {
        let bulan = $('#bulan').val();
        let tahun = $('#tahun').val();
        if (bulan == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Bulan Belum Dipilih!",
            });
        } else if (tahun == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Tahun Belum Dipilih!",
            });
        } else {
            NewWin = window.open('<?= base_url('Laporan/PrintLaporanBulanan') ?>/' + bulan + '/' + tahun, 'NewWin', 'toolbar=no, width=1200, height=600, top=0, left=0');
        }
    }
</script>