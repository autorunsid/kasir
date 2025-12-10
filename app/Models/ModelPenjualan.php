<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelPenjualan extends Model
{
    public function NoFaktur()
    {
        $tgl = date('Ymd');
        $query = $this->db->query("SELECT MAX(RIGHT(no_faktur,4)) AS no_urut FROM tbl_jual WHERE DATE(tgl_jual) = '$tgl'");
        $hasil = $query->getRowArray();
        if ($hasil['no_urut'] > 0) {
            $tmp = $hasil['no_urut'] + 1;
            $kd = sprintf("%04s", $tmp);
        } else {
            $kd = "0001";
        }
        $no_faktur = date('Ymd') . $kd;
        return $no_faktur;
    }

    public function CekMenu($kode_menu)
    {
        return $this->db->table('tbl_menu')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_menu.id_kategori')
            ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_menu.id_satuan')
            ->where('kode_menu', $kode_menu)
            ->get()
            ->getResultArray();
    }

    public function AllMenu()
    {
        return $this->db->table('tbl_menu')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_menu.id_kategori')
            ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_menu.id_satuan')
            ->where('stok > 0')
            ->get()
            ->getResultArray();
    }

    public function InsertJual($data)
    {
        $this->db->table('tbl_jual')
            ->insert($data);
    }

    public function InsertRinciJual($data)
    {
        $this->db->table('tbl_rinci_jual')
            ->insert($data);
    }
}
