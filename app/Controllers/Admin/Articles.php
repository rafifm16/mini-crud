<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;

class Articles extends BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    // GET /admin/artikel
    public function index()
    {
        $data = [
            'title'    => 'Daftar Artikel',
            'articles' => $this->articleModel->orderBy('created_at', 'DESC')->findAll(),
        ];

        return view('admin/articles/index', $data);
    }

    // GET /admin/artikel/tambah
    public function create()
    {
        $data = [
            'title' => 'Tambah Artikel',
        ];

        return view('admin/articles/create', $data);
    }

    // POST /admin/artikel/simpan
    public function store()
    {
        $rules = [
            'judul'  => 'required|min_length[5]|max_length[255]',
            'isi'    => 'required|min_length[10]',
            'status' => 'required|in_list[draft,publish]',
        ];

        if (! $this->validate($rules)) {
            return view('admin/articles/create', [
                'title'      => 'Tambah Artikel',
                'validation' => $this->validator,
                'old'        => $this->request->getPost(),
            ]);
        }

        $this->articleModel->save([
            'judul'  => $this->request->getPost('judul'),
            'isi'    => $this->request->getPost('isi'),
            'status' => $this->request->getPost('status'),
        ]);

        session()->setFlashdata('success', 'Artikel berhasil ditambahkan!');

        return redirect()->to('/admin/artikel');
    }

    // GET /admin/artikel/edit/{id}
    public function edit($id = null)
    {
        $article = $this->articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/artikel')->with('error', 'Artikel tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Artikel',
            'article' => $article,
        ];

        return view('admin/articles/edit', $data);
    }

    // POST /admin/artikel/update/{id}
    public function update($id = null)
    {
        $article = $this->articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/artikel')->with('error', 'Artikel tidak ditemukan.');
        }

        $rules = [
            'judul'  => 'required|min_length[5]|max_length[255]',
            'isi'    => 'required|min_length[10]',
            'status' => 'required|in_list[draft,publish]',
        ];

        if (! $this->validate($rules)) {
            return view('admin/articles/edit', [
                'title'      => 'Edit Artikel',
                'article'    => $article,
                'validation' => $this->validator,
            ]);
        }

        $this->articleModel->update($id, [
            'judul'  => $this->request->getPost('judul'),
            'isi'    => $this->request->getPost('isi'),
            'status' => $this->request->getPost('status'),
        ]);

        session()->setFlashdata('success', 'Artikel berhasil diperbarui!');

        return redirect()->to('/admin/artikel');
    }

    // POST /admin/artikel/hapus/{id}
    public function delete($id = null)
    {
        $article = $this->articleModel->find($id);

        if (! $article) {
            session()->setFlashdata('error', 'Artikel tidak ditemukan.');
            return redirect()->to('/admin/artikel');
        }

        $this->articleModel->delete($id);

        session()->setFlashdata('success', 'Artikel berhasil dihapus!');

        return redirect()->to('/admin/artikel');
    }
}
