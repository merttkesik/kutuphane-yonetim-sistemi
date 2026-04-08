<div class="p-2">
    <form action="<?= BASE_URL ?>authors/<?= $author ? 'edit/' . EncryptionHelper::encryptId($author['id']) : 'create' ?>" method="POST" class="ajax-form">
        <?= CsrfHelper::getInput() ?>
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="first_name" class="form-label fw-semibold text-secondary small text-uppercase">Ad</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="first_name" name="first_name" value="<?= InputHelper::sanitizeChar($author['first_name'] ?? '') ?>" required autofocus placeholder="Örn: Yunus">
                </div>
            </div>
            <div class="col-md-6">
                <label for="last_name" class="form-label fw-semibold text-secondary small text-uppercase">Soyad</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="last_name" name="last_name" value="<?= InputHelper::sanitizeChar($author['last_name'] ?? '') ?>" placeholder="Örn: Emre">
                </div>
            </div>
        </div>
        <div class="mb-4">
            <label for="bio" class="form-label fw-semibold text-secondary small text-uppercase">Biyografi (İsteğe Bağlı)</label>
            <textarea class="form-control shadow-sm p-3 rounded-3" id="bio" name="bio" rows="4" placeholder="Yazar hakkında kısa bir bilgi veya hakkında notlar..."><?= InputHelper::sanitizeChar($author['bio'] ?? '') ?></textarea>
        </div>
        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                <i class="bi bi-save me-2"></i> <?= $author ? 'Değişiklikleri Kaydet' : 'Yazar Ekle' ?>
            </button>
        </div>
    </form>
</div>