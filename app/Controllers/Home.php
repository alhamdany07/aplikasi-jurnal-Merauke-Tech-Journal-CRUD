<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Home extends BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $data = [
            'title' => 'ArticleHub - Platform Artikel Modern',
            'articles' => $this->articleModel->orderBy('created_at', 'DESC')->findAll()
        ];

        return view('home', $data);
    }

    public function detail($slug)
    {
        $article = $this->articleModel->getBySlug($slug);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => $article['title'] . ' - ArticleHub',
            'article' => $article,
            'related' => $this->articleModel
                ->where('category', $article['category'])
                ->where('id !=', $article['id'])
                ->limit(3)
                ->findAll()
        ];

        return view('article_detail', $data);
    }
}