<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white py-4 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark text-center"><i class="bi bi-gear-fill me-2 text-primary fs-3 align-middle"></i>Sistem Ayarları</h5>
            </div>
            <div class="card-body p-4 pt-0">
                <form action="<?= BASE_URL ?>settings" method="POST" class="ajax-form">
                    <?= CsrfHelper::getInput() ?>
                    <div class="mb-4">
                        <label for="library_name" class="form-label fw-semibold text-secondary small text-uppercase">Kütüphane Adı</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-building text-muted"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0 fs-6" id="library_name" name="library_name" value="<?= InputHelper::sanitizeChar($settings['library_name'] ?? '') ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="daily_penalty_amount" class="form-label fw-semibold text-secondary small text-uppercase">Günlük Gecikme Cezası (₺)</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-cash text-muted"></i></span>
                            <input type="number" step="0.01" class="form-control border-start-0 ps-0 fs-6" id="daily_penalty_amount" name="daily_penalty_amount" value="<?= InputHelper::sanitizeChar($settings['daily_penalty_amount'] ?? '0.00') ?>" required>
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Geciken her gün için üyeye otomatik yansıtılacak ceza tutarı.</div>
                    </div>
                    <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                        <a href="<?= BASE_URL ?>dashboard" class="btn btn-light text-dark px-4 py-2 border rounded-pill shadow-sm"><i class="bi bi-arrow-left me-2"></i> Geri</a>
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                            <i class="bi bi-check2-circle me-2"></i> Ayarları Kaydet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>