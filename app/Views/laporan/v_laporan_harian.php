<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $subjudul ?></h3>

            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Tanggal :</label>
                        <div class="col-8 input-group">
                            <input type="date" name="tanggal" class="form-control" id="tanggal">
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
        let tanggal = $('#tanggal').val();
        if (tanggal == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Tanggal Belum Dipilih!",
            });
        } else {
            $.ajax({
                type: "POST",
                url: "<?= base_url('Laporan/ViewLaporanHarian') ?>",
                data: {
                    tanggal: tanggal,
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
        let tanggal = $('#tanggal').val();
        if (tanggal == '') {
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Tanggal Belum Dipilih!",
            });
        } else {
            NewWin = window.open('<?= base_url('Laporan/PrintLaporanHarian') ?>/' + tanggal, 'NewWin', 'toolbar=no, width=1200, height=600, top=0, left=0');
        }
    }
</script>