<?= $this->include('layout/header') ?>

<style>
    body {
        background: 
            linear-gradient(to bottom, rgba(255,255,255,0) 70%, #ffffff 100%),
            url("<?= base_url('uploads/anders-jilden-AkUR27wtaxs-unsplash.jpg') ?>") no-repeat center top;
        background-size: cover;
        background-attachment: fixed;
    }
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 3rem;
    }

    .search-box {
        position: relative;
        max-width: 500px;
    }

    .search-box input {
        padding-left: 3rem;
        border-radius: 10px;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
        border-color: var(--primary-color);
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    .table-container {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        background: var(--bg-light);
    }

    .table thead th {
        border-bottom: 2px solid var(--primary-color);
        color: var(--text-dark);
        font-weight: 600;
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .article-title-cell {
        font-weight: 600;
        color: var(--text-dark);
    }

    .category-badge {
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-action {
        padding: 0.4rem 0.8rem;
        border-radius: 6px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .btn-edit {
        background: #10b981;
        color: white;
        border: none;
    }

    .btn-edit:hover {
        background: #059669;
        color: white;
    }

    .btn-delete {
        background: #ef4444;
        color: white;
        border: none;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--text-light);
        margin-bottom: 1rem;
    }
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-gear-fill me-2"></i>Kelola Artikel
                </h1>
                <p class="mb-0">Buat, edit, dan hapus artikel Anda</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <a href="<?= base_url('articles/create') ?>" class="btn btn-light btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Buat Artikel Baru
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container mb-5">
    <!-- Alerts -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="mb-4">
        <form action="<?= base_url('articles') ?>" method="get">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" name="search" class="form-control form-control-lg" 
                       placeholder="Cari artikel berdasarkan judul, konten, atau penulis..." 
                       value="<?= esc($keyword ?? '') ?>">
            </div>
        </form>
        <?php if ($keyword): ?>
            <div class="mt-2">
                <span class="text-muted">Hasil pencarian untuk: <strong>"<?= esc($keyword) ?>"</strong></span>
                <a href="<?= base_url('articles') ?>" class="ms-2 text-primary">Reset</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Articles Table -->
    <div class="table-container fade-in-up">
        <?php if (empty($articles)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h4>Tidak Ada Artikel</h4>
                <p class="text-muted">
                    <?= $keyword ? 'Tidak ada artikel yang cocok dengan pencarian Anda' : 'Mulai dengan membuat artikel pertama Anda' ?>
                </p>
                <?php if (!$keyword): ?>
                    <a href="<?= base_url('articles/create') ?>" class="btn btn-primary mt-3">
                        <i class="bi bi-plus-circle me-2"></i>Buat Artikel
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="width: 5%">#</th>
                            <th style="width: 30%">Judul</th>
                            <th style="width: 15%">Penulis</th>
                            <th style="width: 15%">Kategori</th>
                            <th style="width: 15%">Tanggal</th>
                            <th style="width: 20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($articles as $article): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="article-title-cell"><?= esc($article['title']) ?></td>
                                <td><i class="bi bi-person-circle me-1"></i><?= esc($article['author']) ?></td>
                                <td>
                                    <span class="category-badge bg-primary text-white">
                                        <?= esc($article['category']) ?>
                                    </span>
                                </td>
                                <td><?= date('d M Y', strtotime($article['created_at'])) ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?= base_url('article/' . $article['slug']) ?>" 
                                           class="btn btn-action btn-sm btn-outline-primary" 
                                           title="Lihat">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('articles/edit/' . $article['id']) ?>" 
                                           class="btn btn-action btn-sm btn-edit" 
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="<?= base_url('articles/delete/' . $article['id']) ?>" 
                                           class="btn btn-action btn-sm btn-delete" 
                                           onclick="return confirm('Yakin ingin menghapus artikel ini?')"
                                           title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3 text-muted">
                <small>Total: <?= count($articles) ?> artikel</small>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->include('layout/footer') ?>