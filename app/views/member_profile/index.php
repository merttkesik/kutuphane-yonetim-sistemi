<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white py-4 border-bottom-0 d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center shadow-sm fs-4">
                    <i class="bi bi-person-lines-fill"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Profil ve Ayarlar</h5>
                    <small class="text-muted">Kayıtlı bilgilerinizi inceleyebilir, iletişim ve güvenlik tercihlerinizi güncelleyebilirsiniz.</small>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                
                <h6 class="text-secondary fw-bold text-uppercase mb-3 mt-2 fs-6 border-bottom pb-2"><i class="bi bi-person-vcard me-2"></i>Kayıtlı Profil Bilgileri <small class="text-muted fw-normal text-lowercase">(Değiştirilemez)</small></h6>
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">T.C. Kimlik Numarası</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-card-text text-muted"></i></span>
                            <input type="text" class="form-control bg-light text-muted" value="<?= InputHelper::sanitizeChar($member['identity_number'] ?? 'Belirtilmemiş') ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Üye / Kayıt Numarası</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-hash text-muted"></i></span>
                            <input type="text" class="form-control bg-light text-muted fw-bold" value="<?= InputHelper::sanitizeChar($member['member_number'] ?? 'Atanmamış') ?>" disabled>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Ad Soyad</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" class="form-control bg-light text-muted" value="<?= InputHelper::sanitizeChar(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Doğum Tarihi</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light"><i class="bi bi-calendar3 text-muted"></i></span>
                            <input type="date" class="form-control bg-light text-muted" value="<?= InputHelper::sanitizeChar($member['birth_date'] ?? '') ?>" disabled>
                        </div>
                    </div>
                </div>

                <h6 class="text-secondary fw-bold text-uppercase mb-3 fs-6 border-bottom pb-2"><i class="bi bi-shield-lock me-2"></i>İletişim & Güvenlik <small class="text-muted fw-normal text-lowercase">(Sadece Personel Düzenleyebilir)</small></h6>
                
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">E-posta Adresi</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control bg-light text-muted border-start-0 ps-0" value="<?= InputHelper::sanitizeChar($member['email'] ?? '') ?>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Telefon Numarası</label>
                        <div class="input-group shadow-sm">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                            <input type="text" class="form-control bg-light text-muted border-start-0 ps-0" value="<?= InputHelper::sanitizeChar($member['phone'] ?? '') ?>" disabled>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info border-0 shadow-sm rounded-4 p-3 bg-info bg-opacity-10 mt-2">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-3 text-info fs-5"></i>
                        <p class="mb-0 text-dark small">Kişisel bilgilerinizi veya iletişim tercihlerinizi güncellemek için lütfen kütüphane görevlisine danışın.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>