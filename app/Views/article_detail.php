<?= $this->include('layout/header') ?>

<style>
    body {
        background: 
            linear-gradient(to bottom, rgba(255,255,255,0) 70%, #ffffff 100%),
            url("<?= base_url('uploads/anders-jilden-AkUR27wtaxs-unsplash.jpg') ?>") no-repeat center top;
        background-size: cover;
        background-attachment: fixed;
    }

    /* === HEADER ARTIKEL === */
    .article-header {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .article-header::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(to bottom, rgba(99, 102, 241, 0.1), #fff);
    }

    .article-header h1 {
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .article-header .meta {
        font-size: 0.95rem;
        color: #f3f4f6;
    }

    /* === GAMBAR ARTIKEL === */
    .article-image {
        display: block;
        width: 90%;
        max-width: 800px;
        height: auto;
        max-height: 380px; /* 🔹 Ukuran lebih kecil dari sebelumnya */
        object-fit: cover;
        border-radius: 16px;
        margin: 0 auto 2rem auto;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        transition: all 0.3s ease;
    }

    .article-image:hover {
        transform: scale(1.02);
    }

    /* === ISI ARTIKEL === */
    .article-content {
        font-size: 1.1rem;
        line-height: 1.9;
        color: #ffffffff;
        max-width: 850px;
        margin: 0 auto;
        text-align: justify;
    }

    /* === TOMBOL KEMBALI === */
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #6366f1;
        color: white;
        border: none;
        padding: 0.6rem 1.3rem;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .back-button:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        text-decoration: none;
        color: white;
    }
</style>

<section class="article-header">
    <div class="container">
        <h1><?= esc($article['title']) ?></h1>
        <p class="meta">
            Oleh <strong><?= esc($article['author']) ?></strong> |
            <?= date('d M Y, H:i', strtotime($article['created_at'])) ?> |
            Kategori: <span class="fw-semibold text-warning"><?= esc($article['category']) ?></span>
        </p>
    </div>
</section>

<div class="container mb-5">
    <?php if (!empty($article['image'])): ?>
        <img src="<?= base_url('uploads/' . $article['image']) ?>" 
             alt="Gambar Artikel" 
             class="article-image">
    <?php endif; ?>

    <div class="article-content">
        <?= nl2br(esc($article['content'])) ?>
    </div>

    <div class="mt-5 text-center">
        <a href="<?= base_url('articles') ?>" class="back-button">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Artikel
        </a>
    </div>
</div>

<?= $this->include('layout/footer') ?>
