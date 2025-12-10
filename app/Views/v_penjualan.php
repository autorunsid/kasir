<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Kasir | Penjualan</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/plugins/fontawesome-free/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- Theme style -->
    <!-- Theme style -->
    <link rel="stylesheet" href="<?= base_url('admin1') ?>/dist/css/adminlte.min.css">

    <!-- REQUIRED SCRIPTS -->

    <!-- jQuery -->
    <script src="<?= base_url('admin1') ?>/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url('admin1') ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="<?= base_url('admin1') ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="<?= base_url('admin1') ?>/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/jszip/jszip.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?= base_url('admin1') ?>/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <!-- AdminLTE App -->
    <script src="<?= base_url('admin1') ?>/dist/js/adminlte.min.js"></script>
    <!-- Auto Numeric -->
    <script src="<?= base_url('autoNumeric') ?>/src/AutoNumeric.js"></script>
    <!-- Terbilang -->
    <script src="<?= base_url('terbilang') ?>/terbilang.js"></script>
</head>

<body class="hold-transition layout-top-nav">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <span class="brand-text font-weight-light"><i class="fas fa-shopping-cart text-primary"></i></span><span class="brand-text font-weight-light"><b> Transaksi Penjualan</b></span>
                </a>

                <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse order-3" id="navbarCollapse">

                </div>

                <!-- Right navbar links -->
                <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">

                    <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin') ?>">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                    </li>
                    <?php if (session()->get('level') == 2) : ?>
                    <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('Home/Logout') ?>">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        <!-- /.navbar -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Main content -->
            <div class="content">
                <div class="row">
                    <!-- /.col-md-7 -->
                    <div class="col-lg-7">
                        <div class="card card-primary card-outline">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>Nomor Faktur</label>
                                            <label class="form-control form-control-lg text-center"><?= $no_faktur ?></label>
                                        </div>
                                    </div>

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>Tanggal</label>
                                            <label class="form-control form-control-lg text-center"><?= date('d M Y') ?></label>
                                        </div>
                                    </div>

                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>Jam</label>
                                            <label class="form-control form-control-lg text-center" id="jam"></label>
                                        </div>
                                    </div>


                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>Kasir</label>
                                            <label class="form-control form-control-lg text-center"><?= session()->get('nama_user') ?></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h5 class="card-title m-0"></h5>
                            </div>
                            <div class="card-body bg-black">
                                <h1 class="display-4 text-right text-bold text-green">Rp. <?= number_format($grand_total, 0) ?>.-</h1>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card card-primary card-outline">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <?php echo form_open('Penjualan/InsertCart'); ?>
                                        <div class="row">
                                            <div class="col-2 input-group">
                                                <input name="kode_menu" id="kode_menu" class="form-control" placeholder="Kode Menu" autocomplete="off">
                                                <span class="input-group-append">
                                                    <a class="btn btn-primary btn-flat" data-toggle="modal" data-target="#cari-menu">
                                                        <i class="fas fa-search"></i>
                                                    </a>
                                                    <button type="reset" class="btn btn-danger btn-flat">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <div class="col-3">
                                                <input name="nama_menu" class="form-control" placeholder="Nama Menu" readonly>
                                            </div>
                                            <div class="col-1">
                                                <input name="nama_kategori" class="form-control" placeholder="Kategori" readonly>
                                            </div>
                                            <div class="col-1">
                                                <input name="nama_satuan" class="form-control" placeholder="Satuan" readonly>
                                            </div>
                                            <div class="col-1">
                                                <input name="harga_jual" class="form-control" placeholder="Harga" readonly>
                                            </div>
                                            <div class="col-1">
                                                <input type="number" min="1" value="1" name="qty" id="qty" class="form-control text-center" placeholder="Qty">
                                            </div>
                                            <input name="harga_beli" type="hidden">
                                            <div class="col-3">
                                                <button type="submit" class="btn btn-primary btn-flat">
                                                    <i class="fas fa-cart-plus"></i>
                                                    <span>Add</span>
                                                </button>
                                                <a href="<?= base_url('Penjualan/ResetCart') ?>" class="btn btn-warning btn-flat">
                                                    <i class="fas fa-trash-alt mr-1"></i>
                                                    <span>Reset</span>
                                                </a>
                                                <a class="btn btn-success btn-flat" data-toggle="modal" data-target="#pembayaran" onclick="Pembayaran()">
                                                    <i class="fas fa-money-bill-wave mr-1"></i>
                                                    <span>Pay</span>
                                                </a>
                                            </div>
                                        </div>
                                        <?php echo form_close(); ?>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-12">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Kode Menu</th>
                                                    <th>Nama Menu</th>
                                                    <th>Kategori</th>
                                                    <th>Harga</th>
                                                    <th width="150px">Qty</th>
                                                    <th>Total Harga</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($cart as $key => $value) { ?>
                                                    <tr>
                                                        <td><?= $value['id'] ?></td>
                                                        <td><?= $value['name'] ?></td>
                                                        <td><?= $value['options']['nama_kategori'] ?></td>
                                                        <td class="text-right">@Rp. <?= number_format($value['price'], 0) ?>.-</td>
                                                        <td class="text-center"><?= $value['qty'] ?> <?= $value['options']['nama_satuan'] ?></td>
                                                        <td class="text-right">Rp. <?= number_format($value['subtotal'], 0) ?>.-</td>
                                                        <td class="text-center">
                                                            <a href="<?= base_url('Penjualan/RemoveItem/' . $value['rowid']) ?>" class="btn btn-danger btn-flat btn-sm"><i class="fas fa-times"></i></a>
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h5 class="card-title m-0"></h5>
                        </div>
                        <div class="card-body bg-black">
                            <h1 class="text-bold text-primary text-center" id="terbilang"></h1>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <?php if (session()->getFlashdata('pesan')): ?>
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <i class="icon fas fa-check"></i>
                            <?= session()->getFlashdata('pesan') ?>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- /.col-md-6 -->
            </div>
            <!-- /.row -->
        </div>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->

    <!-- modal-pencarian-menu -->
    <div class="modal fade" id="cari-menu">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Cari Data Menu</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Menu</th>
                                <th>Nama Menu</th>
                                <th>Harga Jual</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($menu as $key => $value) { ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $value['kode_menu'] ?></td>
                                    <td><?= $value['nama_menu'] ?></td>
                                    <td><?= '@Rp. ' . number_format($value['harga_jual'], 0) ?>.-</td>
                                    <td><?= $value['stok'] ?></td>
                                    <td><button onclick="PilihMenu(<?= $value['kode_menu'] ?>)" class="btn btn-success btn-sm">Pilih</button></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- modal-pembayaran -->
    <div class="modal fade" id="pembayaran">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Transaksi Pembayaran</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <?php echo form_open('Penjualan/SimpanTransaksi'); ?>

                    <div class="form-group">
                        <label for="">Total Pembayaran</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="grand_total" id="grand_total" value="<?= number_format($grand_total, 0) ?>" class="form-control form-control-lg text-right text-danger" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="">Dibayar</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="dibayar" id="dibayar" class="form-control form-control-lg text-right text-success" autocomplete="off">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="">Kembalian</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp.</span>
                            </div>
                            <input name="kembalian" id="kembalian" class="form-control form-control-lg text-right text-primary" readonly>
                        </div>
                    </div>

                </div>
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-flat"><i class="fas fa-save mr-1"></i>Simpan Transaksi</button>
                </div>
                <?php echo form_close(); ?>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <!-- Main Footer -->
    <footer class="main-footer">
        <!-- To the right -->
        <div class="float-right d-none d-sm-inline">
            Anything you want
        </div>
        <!-- Default to the left -->
        <strong>Copyright &copy; 2014-2021 <a href="https://adminlte.io">AdminLTE.io</a>.</strong> All rights reserved.
    </footer>
    </div>
    <!-- ./wrapper -->


    <script>
        $(document).ready(function() {
            $('#kode_menu').focus();
            <?php if ($grand_total == 0) { ?>
                document.getElementById('terbilang').innerHTML = 'Nol Rupiah';
            <?php } else { ?>
                document.getElementById('terbilang').innerHTML = terbilang(<?= $grand_total ?>) + ' Rupiah';
            <?php } ?>
            $('#kode_menu').keydown(function(e) {
                let kode_menu = $('#kode_menu').val();
                if (e.keyCode == 13) {
                    e.preventDefault();
                    if (kode_menu == '') {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Kode Menu Belum Diinput!",
                        });
                    } else {
                        CekMenu();
                    }

                }
            });

            //hitung kembalian
            $('#dibayar').keyup(function(e) {
                HitungKembalian();
            })
        });

        function CekMenu() {
            $.ajax({
                type: "POST",
                url: "<?= base_url('Penjualan/CekMenu') ?>",
                data: {
                    kode_menu: $('#kode_menu').val(),
                },
                dataType: "JSON",
                success: function(response) {
                    if (response.nama_menu == '') {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: "Kode Menu Tidak Ditemukan!",
                        });
                    } else {
                        $('[name = "nama_menu"]').val(response.nama_menu);
                        $('[name = "nama_kategori"]').val(response.nama_kategori);
                        $('[name = "nama_satuan"]').val(response.nama_satuan);
                        $('[name = "harga_beli"]').val(response.harga_beli);
                        $('[name = "harga_jual"]').val(response.harga_jual);
                        $('#qty').focus();
                    }
                }
            });
        }

        function PilihMenu(kode_menu) {
            $('#kode_menu').val(kode_menu);
            $('#cari-menu').modal('hide');
            $('#kode_menu').focus();
        }

        function Pembayaran() {
            $('#pembayaran').modal('show');
        }

        new AutoNumeric('#dibayar', {
            digitGroupSeparator: ',',
            decimalPlaces: 0,
        });

        function HitungKembalian() {
            let grand_total = $('#grand_total').val().replace(/[^.\d]/g, '').toString();;
            let dibayar = $('#dibayar').val().replace(/[^.\d]/g, '').toString();
            let kembalian = parseFloat(dibayar) - parseFloat(grand_total);
            $('#kembalian').val(kembalian);

            new AutoNumeric('#kembalian', {
                digitGroupSeparator: ',',
                decimalPlaces: 0,
            });
        }
    </script>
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
    </script>

    <script>
        window.onload = function() {
            startTime();
        };

        function startTime() {
            var today = new Date();
            var h = today.getHours();
            var m = today.getMinutes();
            var s = today.getSeconds();
            m = checkTime(m);
            s = checkTime(s);
            document.getElementById('jam').innerHTML = h + ":" + m + ":" + s;
            var t = setTimeout(function() {
                startTime()
            }, 1000);
        }

        function checkTime(i) {
            if (i < 10) {
                i = "0" + i;
            }
            return i;
        }
    </script>
</body>

</html>