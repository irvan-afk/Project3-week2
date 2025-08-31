<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class GetDatabase extends BaseController{
    //  READ
    public function index(){
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->getAllMahasiswa(); // ambil data via SQL
        return view('TampilData', $data);
    }

    public function crud(){
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->getAllMahasiswa(); // ambil data via SQL
        return view('DatabaseMahasiswa', $data);
    }

    public function detail($ID)
    {
        $model = new MahasiswaModel();
        $data['mhs'] = $model->getMahasiswaByID($ID);
        return view('DetailMahasiswa', $data);
    }

    // CREATE
    public function create(){
        $model = new MahasiswaModel();
        $model->insert([
            'NAMA'      => $this->request->getPost('NAMA'),
            'NIM'       => $this->request->getPost('NIM'),
            'UMUR'      => $this->request->getPost('UMUR'),
        ]);

        return redirect()->to('/Database');
    }

    // update
    public function edit($ID){
        $model = new MahasiswaModel();
        $data['mahasiswa'] = $model->find($ID);

        return view('FormUpdate', $data);
    }

    public function update($ID){
        $model = new MahasiswaModel();
        $data = [
            'NAMA'      => $this->request->getPost('NAMA'),
            'NIM'       => $this->request->getPost('NIM'),
            'UMUR'      => $this->request->getPost('UMUR'),
        ];

        $model->update($ID, $data);

        return redirect()->to('/Database');
    }

    //delete
    public function delete($ID)
    {
        $model = new MahasiswaModel();
        $model->delete($ID);

        return redirect()->to('/Database');
    }

    //search
    public function search()
    {
        $keyword = $this->request->getGet('keyword');
        $model = new MahasiswaModel();

        $data['mahasiswa'] = $model->like('NAMA', $keyword)
                                ->orLike('NIM', $keyword)
                                ->orLike('UMUR', $keyword)
                                ->orLike('ID',$keyword)
                                ->findAll();

        return view('TampilData', $data);
    }
}