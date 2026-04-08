<div class="p-2">
    <form action="<?= BASE_URL ?>categories/<?= $category ? 'edit/' . EncryptionHelper::encryptId($category['id']) : 'create' ?>" method="POST" class="ajax-form">
        <?= CsrfHelper::getInput() ?>
        
        <div class="mb-4">
            <label for="name" class="form-label fw-semibold text-secondary small text-uppercase">Kategori Adı</label>
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-tag text-muted"></i></span>
                <input type="text" class="form-control border-start-0 ps-0 fs-6" id="name" name="name" value="<?= InputHelper::sanitizeChar($category['name'] ?? '') ?>" required autofocus placeholder="Örn: Roman, Tarih">
            </div>
            <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Benzersiz ve tanımlayıcı bir kategori adı giriniz.</div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                <i class="bi bi-save me-2"></i> <?= $category ? 'Değişiklikleri Kaydet' : 'Kategori Ekle' ?>
            </button>
        </div>
    </form>
</div>