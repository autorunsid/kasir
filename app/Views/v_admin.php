<?php if (session()->get('level') != 2) : ?>
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $total_menu ?></h3>

                <p>Menu</p>
            </div>
            <div class="icon">
                <i class="fas fa-bread-slice"></i>
            </div>

            <a href="<?= base_url('Menu') ?>" class="small-box-footer">Informasi lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>

        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $total_kategori ?></h3>

                <p>Kategori</p>
            </div>
            <div class="icon">
                <i class="fas fa-th-list"></i>
            </div>
            <a href="<?= base_url('Kategori') ?>" class="small-box-footer">Informasi lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= $total_satuan ?></h3>

                <p>Satuan</p>
            </div>
            <div class="icon">
                <i class="fas fa-list"></i>
            </div>
            <a href="<?= base_url('Satuan') ?>" class="small-box-footer">Informasi lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- ./col -->
    <div class="col-lg-3 col-6">
        <!-- small box -->
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $total_user ?></h3>

                <p>User</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
            <a href="<?= base_url('User') ?>" class="small-box-footer">Informasi lebih lanjut <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
<?php endif; ?>

<div class="col-md-4">
    <!-- Info Boxes Style 2 -->
    <div class="info-box mb-3 bg-primary">
        <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>

        <div class="info-box-content">
            <span class="info-box-text">Pendapatan Hari Ini</span>
            <span class="info-box-number">Rp <?= number_format((isset($p_hari_ini['total_harga']) ? $p_hari_ini['total_harga'] : 0), 0) ?></span>
        </div>
        <!-- /.info-box-content -->
    </div>
</div>

<div class="col-md-4">
    <!-- Info Boxes Style 2 -->
    <div class="info-box mb-3 bg-info">
        <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>

        <div class="info-box-content">
            <span class="info-box-text">Pendapatan Bulan Ini</span>
            <span class="info-box-number">Rp <?= number_format((isset($p_bulan_ini['total_harga']) ? $p_bulan_ini['total_harga'] : 0), 0) ?></span>
        </div>
        <!-- /.info-box-content -->
    </div>
</div>

<div class="col-md-4">
    <!-- Info Boxes Style 2 -->
    <div class="info-box mb-3 bg-lightblue">
        <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>

        <div class="info-box-content">
            <span class="info-box-text">Pendapatan Tahun Ini</span>
            <span class="info-box-number">Rp <?= number_format((isset($p_tahun_ini['total_harga']) ? $p_tahun_ini['total_harga'] : 0), 0) ?></span>
        </div>
        <!-- /.info-box-content -->
    </div>
</div>

<div class="col-md-12">
    <canvas id="myChart" width="100%" height="35"></canvas>
</div>

<?php
if ($grafik == null) {
    $tanggal[] = 0;
    $total[] = 0;
    $untung[] = 0;
} else {
    foreach ($grafik as $key => $value) {
        $tanggal[] = $value['tgl_jual'];
        $total[] = $value['total_harga'];
        $untung[] = $value['untung'];
    }
}
?>
<script>
    const ctx = document.getElementById('myChart');
    const myChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($tanggal); ?>,
            datasets: [{
                    label: 'Grafik Pendapatan Penjualan Pada Bulan <?= date('M Y') ?>',
                    data: <?php echo json_encode($total); ?>,
                    backgroundColor: [
                        'rgba(54, 162, 235, 0.2)', // biru
                    ],
                    borderColor: [
                        'rgba(54, 162, 235, 1)', // biru
                    ],
                    borderWidth: 3
                },
                {
                    label: 'Grafik Keuntungan Penjualan Pada Bulan <?= date('M Y') ?>',
                    data: <?php echo json_encode($untung); ?>,
                    backgroundColor: [
                        'rgba(144, 238, 144, 0.2)', // hijau muda
                    ],
                    borderColor: [
                        'rgba(144, 238, 144, 1)', // hijau muda
                    ],
                    borderWidth: 3
                }
            ]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>