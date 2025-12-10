<div class="col-md-12">
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title"><?= $subjudul ?></h3>

            <!-- <div class="card-tools">
                <button type="button" class="btn btn-tool" data-toggle="modal" data-target="#add-data"><i class="fas fa-plus"></i> Add Data
                </button>
            </div> -->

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
            <?php echo form_open('Admin/UpdateSetting'); ?>

            <div class="form-group">
                <label for="">Nama Warung</label>
                <input name="nama_warung" class="form-control" value="<?= $setting['nama_warung'] ?>">
            </div>

            <div class="form-group">
                <label for="">Slogan</label>
                <input name="slogan" class="form-control" value="<?= $setting['slogan'] ?>">
            </div>

            <div class="form-group">
                <label for="">Alamat</label>
                <input name="alamat" class="form-control" value="<?= $setting['alamat'] ?>">
            </div>

            <div class="form-group">
                <label for="">No Telpon</label>
                <input name="no_telpon" class="form-control" value="<?= $setting['no_telpon'] ?>">
            </div>

            <div class="form-group">
                <label for="">Deskripsi</label>
                <textarea rows="3" name="deskripsi" class="form-control"><?= $setting['deskripsi'] ?></textarea>
            </div>

            <div class="form-group">
                <button class="btn btn-primary btn-flat" type="submit">Simpan</button>
            </div>

            <?php echo form_close(); ?>
        </div>
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>