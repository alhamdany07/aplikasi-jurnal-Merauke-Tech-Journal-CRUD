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
</style>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1 class="fw-bold mb-2">
            <i class="bi bi-pencil-square me-2"></i>Buat Artikel Baru
        </h1>
        <p class="mb-0">Tulis dan publikasikan artikel Anda</p>
    </div>
</section>

<div class="container mb-5">
    <div class="form-container fade-in-up">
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

        <form action="<?= base_url('articles/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- Title -->
            <div class="mb-4">
                <label for="title" class="form-label">
                    Judul Artikel <span class="required-mark">*</span>
                </label>
                <input type="text" class="form-control" id="title" name="title" 
                       value="<?= old('title') ?>" 
                       placeholder="Masukkan judul artikel yang menarik"
                       maxlength="255" required>
                <div class="form-text">Maksimal 255 karakter</div>
            </div>

            <!-- Author -->
            <div class="mb-4">
                <label for="author" class="form-label">
                    Nama Penulis <span class="required-mark">*</span>
                </label>
                <input type="text" class="form-control" id="author" name="author" 
                       value="<?= old('author') ?>" 
                       placeholder="Nama lengkap penulis"
                       maxlength="100" required>
            </div>

            <!-- Category -->
            <div class="mb-4">
                <label for="category" class="form-label">
                    Kategori <span class="required-mark">*</span>
                </label>
                <select class="form-select" id="category" name="category" required>
                    <option value="">Pilih Kategori</option>
                    <option value="Technology" <?= old('category') == 'Technology' ? 'selected' : '' ?>>Technology</option>
                    <option value="Lifestyle" <?= old('category') == 'Lifestyle' ? 'selected' : '' ?>>Lifestyle</option>
                    <option value="Travel" <?= old('category') == 'Travel' ? 'selected' : '' ?>>Travel</option>
                    <option value="Business" <?= old('category') == 'Business' ? 'selected' : '' ?>>Business</option>
                    <option value="Health" <?= old('category') == 'Health' ? 'selected' : '' ?>>Health</option>
                    <option value="Education" <?= old('category') == 'Education' ? 'selected' : '' ?>>Education</option>
                </select>
            </div>

            <!-- Content -->
            <div class="mb-4">
                <label for="content" class="form-label">
                    Konten Artikel <span class="required-mark">*</span>
                </label>
                <textarea class="form-control" id="content" name="content" 
                          placeholder="Tulis konten artikel Anda di sini..." 
                          required><?= old('content') ?></textarea>
                <div class="char-counter">
                    <span id="charCount">0</span> karakter (minimal 50)
                </div>
            </div>

            <!-- Upload Gambar -->
            <div class="mb-4">
                <label for="image" class="form-label">
                    Upload Gambar <span class="text-muted">(Opsional)</span>
                </label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                <div class="form-text">Format yang didukung: JPG, PNG, JPEG (maksimal 2MB)</div>
            </div>


            <!-- Form Actions -->
            <div class="form-actions">
                <a href="<?= base_url('articles') ?>" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-x-circle me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Publikasikan Artikel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Character counter for content
    const contentTextarea = document.getElementById('content');
    const charCount = document.getElementById('charCount');

    contentTextarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
    });

    // Initialize character count
    charCount.textContent = contentTextarea.value.length;

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const content = contentTextarea.value;
        if (content.length < 50) {
            e.preventDefault();
            alert('Konten artikel minimal 50 karakter!');
            contentTextarea.focus();
        }
    });
</script>

<?= $this->include('layout/footer') ?>