<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ModelMenu;
use App\Models\ModelKategori;
use App\Models\ModelSatuan;

class Menu extends BaseController
{
    protected $ModelMenu;
    protected $ModelKategori;
    protected $ModelSatuan;
    public function __construct()
    {
        $this->ModelMenu = new ModelMenu();
        $this->ModelKategori = new ModelKategori();
        $this->ModelSatuan = new ModelSatuan();
    }
    public function index()
    {
        $data = [
            'judul' => 'Master Data',
            'subjudul' => 'Menu',
            'menu' => 'masterdata',
            'submenu' => 'menu',
            'page' => 'v_menu',
            'menuData' => $this->ModelMenu->AllData(),
            'kategori' => $this->ModelKategori->AllData(),
            'satuan' => $this->ModelSatuan->AllData(),
        ];
        return view('v_template', $data);
    }

    public function InsertData()
    {
        if ($this->validate([
            'kode_menu' => [
                'label' => 'Kode Menu',
                'rules' => 'is_unique[tbl_menu.kode_menu]',
                'errors' => [
                    'is_unique' => '{field} Sudah Terdaftar, Silahkan Masukkan Kode Menu Yang Lain',
                ]
            ],
            'id_kategori' => [
                'label' => 'Kategori',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Belum Dipilih!',
                ]
            ],
            'id_satuan' => [
                'label' => 'Satuan',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Belum Dipilih!',
                ]
            ],
        ])) {
            $harga_beli = str_replace(',', '', $this->request->getPost('harga_beli'));
            $harga_jual = str_replace(',', '', $this->request->getPost('harga_jual'));
            $data = [
                'kode_menu' => $this->request->getPost('kode_menu'),
                'nama_menu' => $this->request->getPost('nama_menu'),
                'id_kategori' => $this->request->getPost('id_kategori'),
                'id_satuan' => $this->request->getPost('id_satuan'),
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'stok' => $this->request->getPost('stok'),
            ];
            $this->ModelMenu->InsertData($data);
            session()->setFlashdata('pesan', 'Data Berhasil Ditambahkan');
            return redirect()->to(base_url('Menu'));
        } else {
            session()->setFlashdata('errors', \Config\Services::validation()->getErrors());
            return redirect()->to(base_url('menu'))->withInput('validation', \Config\Services::validation());
        }
    }

    public function UpdateData($id_menu)
    {
        if ($this->validate([
            'kode_menu' => [
                'label' => 'Kode Menu',
                'rules' => 'is_unique[tbl_menu.kode_menu, id_menu, ' . $id_menu . ']',
                'errors' => [
                    'is_unique' => '{field} Sudah Terdaftar, Silahkan Masukkan Kode Menu Yang Lain',
                ]
            ],
            'id_kategori' => [
                'label' => 'Kategori',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Belum Dipilih!',
                ]
            ],
            'id_satuan' => [
                'label' => 'Satuan',
                'rules' => 'required',
                'errors' => [
                    'required' => '{field} Belum Dipilih!',
                ]
            ],
        ])) {
            $harga_beli = str_replace(',', '', $this->request->getPost('harga_beli'));
            $harga_jual = str_replace(',', '', $this->request->getPost('harga_jual'));
            $data = [
                'id_menu' => $id_menu,
                'kode_menu' => $this->request->getPost('kode_menu'),
                'nama_menu' => $this->request->getPost('nama_menu'),
                'id_kategori' => $this->request->getPost('id_kategori'),
                'id_satuan' => $this->request->getPost('id_satuan'),
                'harga_beli' => $harga_beli,
                'harga_jual' => $harga_jual,
                'stok' => $this->request->getPost('stok'),
            ];
            $this->ModelMenu->UpdateData($data, $id_menu);
            session()->setFlashdata('pesan', 'Data Berhasil Diupdate');
            return redirect()->to(base_url('Menu'));
        } else {
            session()->setFlashdata('errors', \Config\Services::validation()->getErrors());
            return redirect()->to(base_url('Menu'))->withInput('validation', \Config\Services::validation());
        }
    }

    public function DeleteData($id_menu)
    {
        $this->ModelMenu->DeleteData($id_menu);
        session()->setFlashdata('pesan', 'Data Berhasil Dihapus');
        return redirect()->to(base_url('Menu'));
    }
}
