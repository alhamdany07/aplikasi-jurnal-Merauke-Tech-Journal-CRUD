<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'slug', 'author', 'category', 'content', 'image'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules
    protected $validationRules = [
        'title' => 'required|min_length[5]|max_length[255]',
        'slug' => 'required|is_unique[articles.slug,id,{id}]',
        'author' => 'required|min_length[3]|max_length[100]',
        'category' => 'required',
        'content' => 'required|min_length[50]'
    ];

    protected $validationMessages = [
        'title' => [
            'required' => 'Judul artikel harus diisi',
            'min_length' => 'Judul minimal 5 karakter',
            'max_length' => 'Judul maksimal 255 karakter'
        ],
        'slug' => [
            'required' => 'Slug harus diisi',
            'is_unique' => 'Slug sudah digunakan'
        ],
        'author' => [
            'required' => 'Nama penulis harus diisi',
            'min_length' => 'Nama penulis minimal 3 karakter'
        ],
        'category' => [
            'required' => 'Kategori harus dipilih'
        ],
        'content' => [
            'required' => 'Konten artikel harus diisi',
            'min_length' => 'Konten minimal 50 karakter'
        ]
    ];

    // Search articles
    public function search($keyword)
    {
        return $this->like('title', $keyword)
                    ->orLike('content', $keyword)
                    ->orLike('author', $keyword)
                    ->findAll();
    }

    // Get by category
    public function getByCategory($category)
    {
        return $this->where('category', $category)->findAll();
    }

    // Get by slug
    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }

    // Generate slug from title
    public function generateSlug($title)
    {
        $slug = url_title($title, '-', true);
        
        // Check if slug exists
        $count = 1;
        $originalSlug = $slug;
        
        while ($this->where('slug', $slug)->first()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        
        return $slug;
    }
}