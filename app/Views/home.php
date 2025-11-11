<?= $this->include('layout/header') ?>

<style>
    /* === BACKGROUND HALAMAN DENGAN FADE EFFECT === */
    body {
        background: 
            linear-gradient(to bottom, rgba(255,255,255,0) 70%, #ffffff 100%),
            url("<?= base_url('uploads/anders-jilden-AkUR27wtaxs-unsplash.jpg') ?>") no-repeat center top;
        background-size: cover;
        background-attachment: fixed;
    }

    /* === HERO SECTION === */
    .hero-section {
        background: rgba(102, 126, 234, 0.85);
        background: linear-gradient(135deg, rgba(102,126,234,0.9) 0%, rgba(118,75,162,0.9) 100%);
        color: white;
        padding: 6rem 0;
        margin-bottom: 4rem;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    .hero-content h1 {
        font-size: 3rem;
        font-weight: 700;
    }

    .hero-content p {
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .btn-light {
        color: #4f46e5;
        font-weight: 600;
        border-radius: 8px;
    }

    /* === ARTIKEL === */
    .article-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        background: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    }

    .article-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .article-image {
        width: 100%;
        height: 220px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .category-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-color);
    }

    .card-body {
        padding: 1.5rem;
    }

    .article-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.8rem;
    }

    .article-excerpt {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .article-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.875rem;
        color: var(--text-light);
        padding-top: 1rem;
        border-top: 1px solid var(--border-color);
    }

    .read-more {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .read-more:hover {
        color: var(--primary-dark);
    }

    .read-more:hover i {
        transform: translateX(5px);
    }
</style>

<section class="hero-section">
    <div class="container hero-content text-center">
        <h1 class="display-4 fw-bold mb-4">Selamat Datang di Merauke Tech Journal</h1>
        <p class="lead mb-4">Kumpulan tulisan mahasiswa Sistem Informasi Universitas Musamus tentang teknologi dan inovasi</p>
        <p class="lead mb-4">Website ini dibuat untuk memenuhi tugas matakuliah pemrograman berbasis Website</p>
        <a href="<?= base_url('articles/create') ?>" class="btn btn-light btn-lg">
            <i class="bi bi-plus-circle me-2"></i>Tulis Artikel
        </a>
    </div>
</section>

<section id="articles" class="container mb-5">
    <?php if (empty($articles)): ?>
        <div class="text-center p-5 text-muted">
            <i class="bi bi-inbox display-4"></i>
            <p>Belum ada artikel.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($articles as $article): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card article-card">
                        <div class="position-relative">
                            <?php if (!empty($article['image'])): ?>
                                <img src="<?= base_url('uploads/' . esc($article['image'])) ?>" 
                                     alt="<?= esc($article['title']) ?>" 
                                     class="article-image">
                            <?php else: ?>
                                <div class="article-image"></div>
                            <?php endif; ?>
                            <span class="category-badge">
                                <i class="bi bi-tag-fill me-1"></i><?= esc($article['category']) ?>
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="article-title"><?= esc($article['title']) ?></h5>
                            <p class="article-excerpt"><?= esc(substr($article['content'], 0, 150)) ?>...</p>
                            <div class="article-meta">
                                <span><i class="bi bi-person-circle me-1"></i><?= esc($article['author']) ?></span>
                                <a href="<?= base_url('article/' . $article['slug']) ?>" class="read-more">
                                    Baca <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?= $this->include('layout/footer') ?>
