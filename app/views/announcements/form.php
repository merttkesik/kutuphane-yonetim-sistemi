<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-4 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark text-center">
                    <?= $announcement ? '<i class="bi bi-pencil-square me-2 text-primary fs-3 align-middle"></i>Duyuru Düzenle' : '<i class="bi bi-megaphone-fill me-2 text-primary fs-3 align-middle"></i>Yeni Duyuru Yayınla' ?>
                </h5>
            </div>
            <div class="card-body p-4 pt-0">
                <form action="<?= BASE_URL ?>announcements/<?= $announcement ? 'edit/' . EncryptionHelper::encryptId($announcement['id']) : 'create' ?>" method="POST" class="ajax-form">
                    <?= CsrfHelper::getInput() ?>
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold text-secondary small text-uppercase">Duyuru Başlığı</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-type-h1 text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 fs-6" id="title" name="title" value="<?= InputHelper::sanitizeChar($announcement['title'] ?? '') ?>" required autofocus placeholder="Önemli Başlık...">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="content" class="form-label fw-semibold text-secondary small text-uppercase">İçerik</label>
                        <textarea class="form-control shadow-sm p-3 rounded-3" id="content" name="content" rows="6" required placeholder="Duyuru detaylarını buraya yazın..."><?= InputHelper::sanitizeChar($announcement['content'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                        <a href="<?= BASE_URL ?>announcements" class="btn btn-light text-dark px-4 py-2 border rounded-pill shadow-sm"><i class="bi bi-arrow-left me-2"></i> Vazgeç</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill shadow-sm fw-medium">
                            <i class="bi bi-send-check me-2"></i> <?= $announcement ? 'Değişiklikleri Kaydet' : 'Yayınla' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>