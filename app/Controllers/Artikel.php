<?php namespace App\Controllers;

use App\Models\ArtikelModel;

class Artikel extends BaseController {
    
    protected $artikelModel;

    // Konstruktor untuk inisialisasi Model
    public function __construct() {
        $this->artikelModel = new ArtikelModel();
    }

    // Halaman untuk User Biasa
    public function index() {
        $data['artikel'] = $this->artikelModel->findAll();
        return view('artikel/index', $data);
    }

    // Halaman untuk Admin
    public function adminIndex() {
        $data['artikel'] = $this->artikelModel->findAll();
        return view('admin/dashboard', $data);
    }
    public function tambah() {
    // Jika file ada di app/Views/admin/tambah.php
    return view('admin/tambah'); 
}

    public function simpan() {
        $judul = $this->request->getVar('judul');
        $isi   = $this->request->getVar('isi');
        $slug  = url_title($judul, '-', true); // Membuat slug dari judul

        $this->artikelModel->save([
            'judul' => $judul,
            'isi'   => $isi,
            'slug'  => $slug
        ]);

        return redirect()->to('/admin/dashboard');
    }
    // --- TAMBAHKAN KODE INI DI BAWAH FUNGSI SIMPAN ---

    public function edit($id) {
        // Cari data artikel yang mau diedit berdasarkan ID
        $data['artikel'] = $this->artikelModel->find($id);

        // Kalau datanya nggak ada, kasih eror 404
        if (!$data['artikel']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/edit', $data);
    }

    public function update($id) {
        // Ambil data dari form edit
        $judul = $this->request->getVar('judul');
        $isi   = $this->request->getVar('isi');
        $slug  = url_title($judul, '-', true);

        // Update datanya ke database
        $this->artikelModel->update($id, [
            'judul' => $judul,
            'isi'   => $isi,
            'slug'  => $slug
        ]);

        return redirect()->to('/admin/dashboard');
    }

    public function hapus($id) {
        // Langsung eksekusi hapus berdasarkan ID
        $this->artikelModel->delete($id);

        return redirect()->to('/admin/dashboard');
    }
}