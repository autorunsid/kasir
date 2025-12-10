<div class="row">
    <div class="col-12 text-center">
        <address>
            <i class="fas fa-shopping-cart fa-3x text-primary"></i>
            <font size="10" class="text-primary"><?= $web['nama_warung'] ?></font><br>
            <strong><?= $web['slogan'] ?><br></strong>
            <strong><?= $web['alamat'] ?></strong><br>
            <strong>Menerima Pesanan: <?= $web['no_telpon'] ?></strong><br>
        </address>
    </div>
    <!-- /.col -->
    <div class="col-12 text-center">
        <hr>
        <b>
            <h4><b><?= $judul ?></b></h4>
        </b>
    </div>

    <div class="col-12">
        <b>Tanggal : </b> <?= $tanggal ?>
        <table class="table table-bordered table-striped">
            <tr class="text-center bg-primary">
                <th width="50px">No</th>
                <th>Kode</th>
                <th>Nama Menu</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>QTY</th>
                <th>Total Harga</th>
                <th>Total Untung</th>
            </tr>
            <?php $no = 1;
            foreach ($dataharian as $key => $value) {
                $grandtotal[] = $value['total_harga'];
                $granduntung[] = $value['untung'];
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $value['kode_menu'] ?></td>
                    <td><?= $value['nama_menu'] ?></td>
                    <td class="text-right"><?= 'Rp. ' . number_format($value['modal'], 0) ?>.-</td>
                    <td class="text-right"><?= 'Rp. ' . number_format($value['harga'], 0) ?>.-</td>
                    <td class="text-center"><?= $value['qty'] ?></td>
                    <td class="text-right"><?= 'Rp. ' . number_format($value['total_harga'], 0) ?>.-</td>
                    <td class="text-right"><?= 'Rp. ' . number_format($value['untung'], 0) ?>.-</td>
                </tr>
            <?php } ?>
            <tr class="text-center bg-primary">
                <td colspan="6">
                    <h5>Grand Total</h5>
                </td>
                <td class="text-right">
                    <h5>Rp. <?= $dataharian == null ? '' : number_format(array_sum($grandtotal), 0) ?>.-</h5>
                </td>
                <td class="text-right">
                    <h5>Rp. <?= $dataharian == null ? '' : number_format(array_sum($granduntung), 0) ?>.-</h5>
                </td>
            </tr>
        </table>
    </div>
</div>