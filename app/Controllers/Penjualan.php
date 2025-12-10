<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ModelPenjualan;

class Penjualan extends BaseController
{
    protected $ModelPenjualan;
    public function __construct()
    {
        $this->ModelPenjualan = new ModelPenjualan();
    }
    public function index()
    {
        $cart = \Config\Services::cart();
        $data = [
            'judul' => 'Penjualan',
            'no_faktur' => $this->ModelPenjualan->NoFaktur(),
            'cart' => $cart->contents(),
            'grand_total' => $cart->total(),
            'menu' => $this->ModelPenjualan->AllMenu(),
        ];
        return view('v_penjualan', $data);
    }
    public function CekMenu()
    {
        $kode_menu = $this->request->getPost('kode_menu');
        $menu = $this->ModelPenjualan->CekMenu($kode_menu);
        if ($menu == null) {
            $data = [
                'nama_menu' => '',
                'nama_kategori' => '',
                'nama_satuan' => '',
                'harga_beli' => '',
                'harga_jual' => '',
            ];
        } else {
            $data = [
                'nama_menu' => $menu[0]['nama_menu'],
                'nama_kategori' => $menu[0]['nama_kategori'],
                'nama_satuan' => $menu[0]['nama_satuan'],
                'harga_beli' => $menu[0]['harga_beli'],
                'harga_jual' => $menu[0]['harga_jual'],
            ];
        }
        echo json_encode($data);
    }

    public function InsertCart()
    {
        // Call the cart service
        $cart = \Config\Services::cart();
        // Insert an array of values
        $cart->insert(array(
            'id'      => $this->request->getPost('kode_menu'),
            'qty'     => $this->request->getPost('qty'),
            'price'   => $this->request->getPost('harga_jual'),
            'name'    => $this->request->getPost('nama_menu'),
            'options' => array(
                'nama_kategori' => $this->request->getPost('nama_kategori'),
                'nama_satuan' => $this->request->getPost('nama_satuan'),
                'modal' => $this->request->getPost('harga_beli'),
            )
        ));
        return redirect()->to('Penjualan');
    }

    public function ResetCart()
    {
        $cart = \Config\Services::cart();
        $cart->destroy();
        return redirect()->to('Penjualan');
    }

    public function ViewCart()
    {
        $cart = \Config\Services::cart();
        $data = $cart->contents();
        echo dd($data);
    }

    public function RemoveItem($rowid)
    {
        $cart = \Config\Services::cart();
        // Remove an item using its `rowid`
        $cart->remove($rowid);
        return redirect()->to('Penjualan');
    }

    public function SimpanTransaksi()
    {
        $cart = \Config\Services::cart();
        $menu = $cart->contents();
        $no_faktur = $this->ModelPenjualan->NoFaktur();
        $dibayar = str_replace(',', '', $this->request->getPost('dibayar'));
        $kembalian = str_replace(',', '', $this->request->getPost('kembalian'));

        //simpan ke database tbl_rinci_jual
        foreach ($menu as $key => $value) {
            $data = [
                'no_faktur' => $no_faktur,
                'kode_menu' => $value['id'],
                'modal' => $value['options']['modal'],
                'harga' => $value['price'],
                'qty' => $value['qty'],
                'total_harga' => $value['subtotal'],
                'untung' => ($value['price'] - $value['options']['modal']) * $value['qty'],
            ];
            $this->ModelPenjualan->InsertRinciJual($data);
        }

        //simpan ke database tbl_jual
        $data = [
            'no_faktur' => $no_faktur,
            'tgl_jual' => date('Y-m-d'),
            'jam' => date('H:i:s'),
            'grand_total' => $cart->total(),
            'dibayar' => $dibayar,
            'kembalian' => $kembalian,
            'id_user' => session()->get('id_user'),
        ];
        $this->ModelPenjualan->InsertJual($data);
        $cart->destroy();
        session()->setFlashdata('pesan', 'Transaksi Berhasil Disimpan');
        return redirect()->to(base_url('Penjualan'));
    }
}
