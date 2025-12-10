<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $subjudul ?></h3>

            <div class="card-tools">
                <button type="button" onclick="NewWin = window.open('<?= base_url('Laporan/PrintDataMenu') ?>', 'NewWin', 'toolbar=no, width=1200, height=600, top=0, left=0' );" class="btn btn-tool"><i class="fas fa-print"></i> Print
                </button>
                <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#add-data"><i class="fas fa-plus"></i> Add Data
                </button>
            </div>
            <!-- /.card-tools -->
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <?php if (session()->getFlashdata('pesan')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <h5><i class="icon fas fa-check"></i> Success!</h5>
                    <?= session()->getFlashdata('pesan') ?>
                </div>
            <?php endif; ?>

            <?php
            $errors = session()->getFlashdata('errors');
            if (!empty($errors)) { ?>
                <div class="alert alert-danger alert-dismissible">
                    <h4>Periksa Kembali Entry Form</h4>
                    <ul>
                        <?php foreach ($errors as $key => $error) { ?>
                            <li><?= esc($error) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <table id="example1" class="table table-bordered table-striped">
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
                        <th width="100px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    foreach ($menuData as $key => $value) { ?>
                        <tr class="<?= ($value['stok'] == 0) ? 'bg-danger' : '' ?>">
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= $value['kode_menu'] ?></td>
                            <td><?= $value['nama_menu'] ?></td>
                            <td class="text-center"><?= $value['nama_kategori'] ?></td>
                            <td class="text-center"><?= $value['nama_satuan'] ?></td>
                            <td class="text-right">Rp. <?= number_format($value['harga_beli'], 0) ?>.-</td>
                            <td class="text-right">Rp. <?= number_format($value['harga_jual'], 0) ?>.-</td>
                            <td class="text-center"><?= $value['stok'] ?></td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm btn-flat" data-toggle="modal" data-target="#edit-data<?= $value['id_menu'] ?>"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-danger btn-sm btn-flat" data-toggle="modal" data-target="#delete-data<?= $value['id_menu'] ?>"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>

<!-- Modal Add Data -->
<div class="modal fade" id="add-data">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Data <?= $subjudul ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('Menu/InsertData'); ?>
            <div class="modal-body">

                <div class="form-group">
                    <label for="">Kode</label>
                    <input name="kode_menu" class="form-control" value="<?= old('kode_menu') ?>" placeholder="Kode Menu" required>
                </div>

                <div class="form-group">
                    <label for="">Nama Menu</label>
                    <input name="nama_menu" class="form-control" value="<?= old('nama_menu') ?>" placeholder="Nama Menu" required>
                </div>

                <div class="form-group">
                    <label for="">Kategori</label>
                    <select name="id_kategori" class="form-control">
                        <option value="">--Pilih Kategori--</option>
                        <?php foreach ($kategori as $key => $value) { ?>
                            <option value="<?= $value['id_kategori'] ?>" <?= old('id_kategori') == $value['id_kategori'] ? 'selected' : '' ?>><?= $value['nama_kategori'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Satuan</label>
                    <select name="id_satuan" class="form-control">
                        <option value="">--Pilih Satuan--</option>
                        <?php foreach ($satuan as $key => $value) { ?>
                            <option value="<?= $value['id_satuan'] ?>" <?= old('id_satuan') == $value['id_satuan'] ? 'selected' : '' ?>><?= $value['nama_satuan'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="">Harga Beli</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp.</span>
                        </div>
                        <input name="harga_beli" id="harga_beli" class="form-control" value="<?= old('harga_beli') ?>" placeholder="Harga Beli" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="">Harga Jual</label>
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp.</span>
                        </div>
                        <input name="harga_jual" id="harga_jual" class="form-control" value="<?= old('harga_jual') ?>" placeholder="Harga Jual" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="">Stok</label>
                    <input name="stok" type="number" class="form-control" value="<?= old('stok') ?>" placeholder="Stok" required>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-flat">Save</button>
            </div>
            <?php echo form_close(); ?>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal Edit Data Menu -->
<?php foreach ($menuData as $key => $value) { ?>
    <div class="modal fade" id="edit-data<?= $value['id_menu'] ?>">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Data <?= $subjudul ?></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php echo form_open('Menu/UpdateData/' . $value['id_menu']); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="">Kode</label>
                        <input name="kode_menu" class="form-control" value="<?= $value['kode_menu'] ?>" placeholder="Kode Menu" required>
                    </div>

                    <div class="form-group">
                        <label for="">Nama Menu</label>
                        <input name="nama_menu" class="form-control" value="<?= $value['nama_menu'] ?>" placeholder="Nama Menu" required>
                    </div>

                    <div class="form-group">
                        <label for="">Kategori</label>
                        <select name="id_kategori" class="form-control">
                            <option value="">--Pilih Kategori--</option>
                            <?php foreach ($kategori as $key => $valueKategori) { ?>
                                <option value="<?= $valueKategori['id_kategori'] ?>" <?= $value['id_kategori'] == $valueKategori['id_kategori'] ? 'selected' : '' ?>><?= $valueKategori['nama_kategori'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="">Satuan</label>
                        <select name="id_satuan" class="form-control">
                            <option value="">--Pilih Satuan--</option>
                            <?php foreach ($satuan as $key => $valueSatuan) { ?>
                                <option value="<?= $valueSatuan['id_satuan'] ?>" <?= $value['id_satuan'] == $valueSatuan['id_satuan'] ? 'selected' : '' ?>><?= $valueSatuan['nama_satuan'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="">Harga Beli</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="harga_beli" id="harga_beli<?= $value['id_menu'] ?>" class="form-control" value="<?= $value['harga_beli'] ?>" placeholder="Harga Beli" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="">Harga Jual</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="harga_jual" id="harga_jual<?= $value['id_menu'] ?>" class="form-control" value="<?= $value['harga_jual'] ?>" placeholder="Harga Jual" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="">Stok</label>
                        <input name="stok" type="number" class="form-control" value="<?= $value['stok'] ?>" placeholder="Stok" required>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning btn-flat">Save</button>
                </div>
                <?php echo form_close(); ?>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
<?php } ?>

<!-- Modal Delete Data -->
<?php foreach ($menuData as $key => $value) { ?>
    <div class="modal fade" id="delete-data<?= $value['id_menu'] ?>">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Delete Data <?= $subjudul ?></h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin menghapus <b><?= $value['nama_menu'] ?></b>?</p>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                    <a href="<?= base_url('Menu/DeleteData/' . $value['id_menu']) ?>" class="btn btn-danger btn-flat">Delete</a>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
<?php } ?>


<script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": true,
            "autoWidth": false,
            "paging": true,
            "info": true,
            "ordering": false,
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });

    new AutoNumeric('#harga_beli', {
        digitGroupSeparator: ',',
        decimalPlaces: 0,
    });
    new AutoNumeric('#harga_jual', {
        digitGroupSeparator: ',',
        decimalPlaces: 0,
    });

    <?php foreach ($menuData as $key => $value) { ?>
        new AutoNumeric('#harga_beli<?= $value['id_menu'] ?>', {
            digitGroupSeparator: ',',
            decimalPlaces: 0,
        });
        new AutoNumeric('#harga_jual<?= $value['id_menu'] ?>', {
            digitGroupSeparator: ',',
            decimalPlaces: 0,
        });
    <?php } ?>
</script>