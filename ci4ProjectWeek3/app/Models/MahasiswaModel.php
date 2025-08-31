<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model{
    protected $table = 'mahasiswa'; // NAMA tabel di database
    protected $primaryKey = 'ID';
    protected $allowedFields = ['NAMA', 'NIM', 'UMUR'];

    public function getAllMahasiswa(){
        return $this->db->query("select * from mahasiswa")->getResultArray();
    }

    public function getMahasiswaByID($ID){
        return $this->db->query("select * from mahasiswa where ID = ?", [$ID])->getRowArray();
    }
}
