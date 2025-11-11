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

    .form-container {
        background: white;
        border-radius: 16px;
        padding: 3rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        max-width: 900px;
        margin: 0 auto;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid var(--border-color);
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
    }

    textarea.form-control {
        min-height: 250px;
        resize: vertical;
    }

    .char-counter {
        font-size: 0.875rem;
        color: var(--text-light);
        text-align: right;
        margin-top: 0.25rem;
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 2rem;
        border-top: 2px solid var(--border-color);
    }

    .required-mark {
        color: #ef4444;
    }

    .form-text {
        color: var(--text-light);
        font-size: 0.875rem;
    }

    .article-info-box {
        background: var(--bg-light);
        border-left: 4px solid var(--primary-color);
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }

    .preview-img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-top: 0.75rem;
        display: none;
    }
</style>

<section class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-2"><i class="bi bi-pencil-square me-2"></i>Edit Artikel</h1>
        <p class="mb-0">Perbarui informasi artikel Anda</p>
    </div>
</section>

<div class="container mb-5">
    <div class="form-container fade-in-up">
        <div class="article-info-box">
            <small>
                <strong>Dibuat:</strong> <?= date('d M Y, H:i', strtotime($article['created_at'])) ?> |
                <strong>Terakhir diupdate:</strong> <?= date('d M Y, H:i', strtotime($article['updated_at'])) ?>
            </small>
        </div>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle me-2"></i>Terdapat kesalahan:</strong>
                <ul class="mb-0 mt-2">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('articles/update/' . $article['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-4">
                <label for="title" class="form-label">Judul Artikel <span class="required-mark">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                       value="<?= old('title', $article['title']) ?>"
                       placeholder="Masukkan judul artikel yang menarik" maxlength="255" required>
            </div>

            <div class="mb-4">
                <label for="author" class="form-label">Nama Penulis <span class="required-mark">*</span></label>
                <input type="text" class="form-control" id="author" name="author"
                       value="<?= old('author', $article['author']) ?>"
                       placeholder="Nama lengkap penulis" maxlength="100" required>
            </div>

            <div class="mb-4">
                <label for="category" class="form-label">Kategori <span class="required-mark">*</span></label>
                <select class="form-select" id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <?php
                    $categories = ['Technology', 'Lifestyle', 'Travel', 'Business', 'Health', 'Education'];
                    foreach ($categories as $cat):
                    ?>
                        <option value="<?= $cat ?>" <?= old('category', $article['category']) == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-4">
                <label for="content" class="form-label">Konten Artikel <span class="required-mark">*</span></label>
                <textarea class="form-control" id="content" name="content"
                          placeholder="Tulis konten artikel Anda di sini..." required><?= old('content', $article['content']) ?></textarea>
                <div class="char-counter"><span id="charCount">0</span> karakter (minimal 50)</div>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Gambar Artikel <span class="text-muted">(Opsional)</span></label>
                <input type="file" class="form-control" id="image" name="image">
                <?php if (!empty($article['image'])): ?>
                    <img id="preview" src="<?= base_url('uploads/' . $article['image']) ?>" class="preview-img" style="display:block;">
                <?php else: ?>
                    <img id="preview" class="preview-img">
                <?php endif; ?>
                <div class="form-text">Kosongkan jika tidak ingin mengganti gambar</div>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('articles') ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Update Artikel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');
    contentTextarea.addEventListener('input', () => charCount.textContent = contentTextarea.value.length);
    charCount.textContent = contentTextarea.value.length;

    document.querySelector('form').addEventListener('submit', e => {
        if (contentTextarea.value.length < 50) {
            e.preventDefault();
            alert('Konten artikel minimal 50 karakter!');
            contentTextarea.focus();
        }
    });

    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('preview');
    imageInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if (file) {
            previewImg.src = URL.createObjectURL(file);
            previewImg.style.display = 'block';
        }
    });
</script>

<?= $this->include('layout/footer') ?>
