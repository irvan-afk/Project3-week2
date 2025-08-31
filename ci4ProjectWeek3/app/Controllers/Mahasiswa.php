<?php

namespace App\Controllers;

class Mahasiswa extends BaseController{
    public function index(): string {
        return view('Mahasiswa_View');
    }
    
    public function profil(): string{
        return "halo ini index mahasiswa";
    }

    public function cek_db(){
        try {
            $db = \Config\Database::connect();
            return "Koneksi database berhasil!";
        } catch (\Exception $e) {
            return "Koneksi database gagal: " . $e->getMessage();
        }
    }
}
