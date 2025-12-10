<div class="col-12">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="text-center">
                <th width="50px">No</th>
                <th>Kode</th>
                <th>Nama Menu</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($menuData as $key => $value) { ?>
                <tr class="<?= ($value['stok'] == 0) ? 'text-danger' : '' ?>">
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= $value['kode_menu'] ?></td>
                    <td><?= $value['nama_menu'] ?></td>
                    <td class="text-center"><?= $value['nama_kategori'] ?></td>
                    <td class="text-center"><?= $value['nama_satuan'] ?></td>
                    <td class="text-right">Rp. <?= number_format($value['harga_beli'], 0) ?></td>
                    <td class="text-right">Rp. <?= number_format($value['harga_jual'], 0) ?></td>
                    <td class="text-center"><?= $value['stok'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
        <b>Print Date :</b> <?= date('d M Y H:i:s') ?>
    </table>
</div>