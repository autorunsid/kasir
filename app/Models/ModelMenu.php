<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelMenu extends Model
{
    public function AllData()
    {
        return $this->db->table('tbl_menu')
            ->join('tbl_kategori', 'tbl_kategori.id_kategori = tbl_menu.id_kategori')
            ->join('tbl_satuan', 'tbl_satuan.id_satuan = tbl_menu.id_satuan')
            ->orderBy('id_menu', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function InsertData($data)
    {
        $this->db->table('tbl_menu')
            ->insert($data);
    }

    public function UpdateData($data, $id_menu)
    {
        $this->db->table('tbl_menu')
            ->where('id_menu', $id_menu)
            ->update($data);
    }

    public function DeleteData($id_menu)
    {
        $this->db->table('tbl_menu')
            ->where('id_menu', $id_menu)
            ->delete();
    }
}
