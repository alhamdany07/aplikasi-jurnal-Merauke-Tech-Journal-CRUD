<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Articles extends BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    // Tampilkan semua artikel
    public function index()
    {
        $keyword = $this->request->getGet('search');
        
        if ($keyword) {
            $articles = $this->articleModel->search($keyword);
        } else {
            $articles = $this->articleModel->orderBy('created_at', 'DESC')->findAll();
        }

        $data = [
            'title' => 'Kelola Artikel - ArticleHub',
            'articles' => $articles,
            'keyword' => $keyword
        ];

        return view('articles/index', $data);
    }

    // Tampilkan form tambah artikel
    public function create()
    {
        $data = [
            'title' => 'Buat Artikel Baru - ArticleHub',
            'validation' => \Config\Services::validation()
        ];

        return view('articles/create', $data);
    }

    // Simpan artikel baru
    public function store()
    {
        $rules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'author' => 'required|min_length[3]|max_length[100]',
            'category' => 'required',
            'content' => 'required|min_length[50]',
            'image' => [
                'rules' => 'permit_empty|is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'is_image' => 'File harus berupa gambar.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.',
                    'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug = $this->articleModel->generateSlug($title);

        // Upload gambar
        $imageFile = $this->request->getFile('image');
        $imageName = 'default.jpg';
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(FCPATH . 'uploads', $imageName);
        }

        $data = [
            'title'    => $title,
            'slug'     => $slug,
            'author'   => $this->request->getPost('author'),
            'category' => $this->request->getPost('category'),
            'content'  => $this->request->getPost('content'),
            'image'    => $imageName
        ];

        if ($this->articleModel->insert($data)) {
            return redirect()->to('/articles')->with('success', 'Artikel berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan artikel.');
        }
    }

    // Tampilkan form edit artikel
    public function edit($id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Edit Artikel - ArticleHub',
            'article' => $article,
            'validation' => \Config\Services::validation()
        ];

        return view('articles/edit', $data);
    }

    // Update artikel
    public function update($id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'title' => 'required|min_length[5]|max_length[255]',
            'author' => 'required|min_length[3]|max_length[100]',
            'category' => 'required',
            'content' => 'required|min_length[50]',
            'image' => [
                'rules' => 'permit_empty|is_image[image]|max_size[image,2048]|mime_in[image,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'is_image' => 'File harus berupa gambar.',
                    'max_size' => 'Ukuran gambar maksimal 2MB.',
                    'mime_in' => 'Format gambar harus JPG, JPEG, atau PNG.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug = ($title !== $article['title']) 
            ? $this->articleModel->generateSlug($title)
            : $article['slug'];

        // Upload gambar baru jika ada
        $imageFile = $this->request->getFile('image');
        $imageName = $article['image'];
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move(FCPATH . 'uploads', $imageName);

            // Hapus gambar lama jika bukan default
            if ($article['image'] && $article['image'] !== 'default.jpg' && file_exists(FCPATH . 'uploads/' . $article['image'])) {
                unlink(FCPATH . 'uploads/' . $article['image']);
            }
        }

        $data = [
            'title'    => $title,
            'slug'     => $slug,
            'author'   => $this->request->getPost('author'),
            'category' => $this->request->getPost('category'),
            'content'  => $this->request->getPost('content'),
            'image'    => $imageName
        ];

        if ($this->articleModel->update($id, $data)) {
            return redirect()->to('/articles')->with('success', 'Artikel berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate artikel.');
        }
    }

    // Hapus artikel
    public function delete($id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->articleModel->delete($id)) {
            // Hapus gambar juga
            if ($article['image'] && $article['image'] !== 'default.jpg' && file_exists(FCPATH . 'uploads/' . $article['image'])) {
                unlink(FCPATH . 'uploads/' . $article['image']);
            }

            return redirect()->to('/articles')->with('success', 'Artikel berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus artikel.');
        }
    }
}
