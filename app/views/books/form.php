<div class="p-2">
    <form action="<?= BASE_URL ?>books/<?= $book ? 'edit/' . EncryptionHelper::encryptId($book['id']) : 'create' ?>" method="POST" class="ajax-form">
        <?= CsrfHelper::getInput() ?>
        <div class="mb-4">
            <label for="title" class="form-label fw-semibold text-secondary small text-uppercase">Kitap Adı</label>
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-book text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0 fs-6" id="title" name="title" value="<?= InputHelper::sanitizeChar($book['title'] ?? '') ?>" required autofocus placeholder="Kitap Adı">
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="category_id" class="form-label fw-semibold text-secondary small text-uppercase">Kategori</label>
                <select class="form-select form-select-lg shadow-sm fs-6" id="category_id" name="category_id" required>
                    <option value="" disabled <?= !$book ? 'selected' : '' ?>>Kategori Seçin</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= EncryptionHelper::encryptId($cat['id']) ?>" <?= ($book && $book['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= InputHelper::sanitizeChar($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="author_id" class="form-label fw-semibold text-secondary small text-uppercase">Yazar</label>
                <select class="form-select form-select-lg shadow-sm fs-6" id="author_id" name="author_id" required>
                    <option value="" disabled <?= !$book ? 'selected' : '' ?>>Yazar Seçin</option>
                    <?php foreach ($authors as $aut): ?>
                        <option value="<?= EncryptionHelper::encryptId($aut['id']) ?>" <?= ($book && $book['author_id'] == $aut['id']) ? 'selected' : '' ?>><?= InputHelper::sanitizeChar($aut['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <label for="isbn" class="form-label fw-semibold text-secondary small text-uppercase">ISBN</label>
                <input type="text" class="form-control shadow-sm" id="isbn" name="isbn" value="<?= InputHelper::sanitizeChar($book['isbn'] ?? '') ?>" required placeholder="Örn: 9781234567897">
            </div>
            <div class="col-md-4">
                <label for="publish_year" class="form-label fw-semibold text-secondary small text-uppercase">Yayın Yılı</label>
                <input type="number" class="form-control shadow-sm" id="publish_year" name="publish_year" min="1000" max="<?= date('Y') ?>" value="<?= InputHelper::sanitizeChar($book['publish_year'] ?? '') ?>" required placeholder="<?= date('Y') ?>">
            </div>
            <div class="col-md-4">
                <label for="stock" class="form-label fw-semibold text-secondary small text-uppercase">Stok Adedi</label>
                <input type="number" class="form-control shadow-sm" id="stock" name="stock" min="0" value="<?= InputHelper::sanitizeChar($book['stock'] ?? '1') ?>" required>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                <i class="bi bi-save me-2"></i> <?= $book ? 'Değişiklikleri Kaydet' : 'Kitap Ekle' ?>
            </button>
        </div>
    </form>
</div>