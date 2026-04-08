<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white py-4 border-bottom-0 d-flex align-items-center">
                <div class="bg-primary text-white rounded-circle p-3 me-3 d-flex align-items-center justify-content-center shadow-sm fs-4">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Profil ve Kütüphane Kartı</h5>
                    <small class="text-muted">Kişisel bilgilerinizi inceleyebilir, iletişim ve güvenlik tercihlerinizi güncelleyebilirsiniz.</small>
                </div>
            </div>
            <div class="card-body p-4 pt-2">
                
                <form action="<?= BASE_URL ?>profile" method="POST" class="ajax-form">
                    <?= CsrfHelper::getInput() ?>
                    <h6 class="text-primary fw-bold text-uppercase mb-3 mt-2 fs-6 border-bottom pb-2"><i class="bi bi-person-vcard me-2"></i>Kayıtlı Çalışan Bilgileri</h6>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="staff_number" class="form-label fw-semibold text-secondary small text-uppercase">Çalışan Numarası</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-hash text-muted"></i></span>
                                <input type="text" class="form-control fw-bold" id="staff_number" name="staff_number" value="<?= InputHelper::sanitizeChar($user['staff_number'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="identity_number" class="form-label fw-semibold text-secondary small text-uppercase">T.C. Kimlik Numarası</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-card-text text-muted"></i></span>
                                <input type="text" class="form-control" id="identity_number" name="identity_number" value="<?= InputHelper::sanitizeChar($user['identity_number'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="first_name" class="form-label fw-semibold text-secondary small text-uppercase">Ad</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?= InputHelper::sanitizeChar($user['first_name'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="last_name" class="form-label fw-semibold text-secondary small text-uppercase">Soyad</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-person text-muted"></i></span>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?= InputHelper::sanitizeChar($user['last_name'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="birth_date" class="form-label fw-semibold text-secondary small text-uppercase">Doğum Tarihi</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-calendar-event text-muted"></i></span>
                                <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= InputHelper::sanitizeChar($user['birth_date'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold text-secondary small text-uppercase">Görev / Rol</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white text-primary"><i class="bi bi-briefcase"></i></span>
                                <select class="form-select no-select2" id="role" name="role">
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Kütüphane Yöneticisi</option>
                                    <option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>Kütüphane Personeli</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold text-uppercase mb-3 fs-6 border-bottom pb-2 mt-4"><i class="bi bi-shield-lock me-2"></i>İletişim & Güvenlik <small class="text-muted fw-normal text-lowercase">(Düzenlenebilir)</small></h6>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase">E-posta</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope text-primary"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" value="<?= InputHelper::sanitizeChar($user['email'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label fw-semibold text-secondary small text-uppercase">Telefon</label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-telephone text-primary"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0" id="phone" name="phone" value="<?= InputHelper::sanitizeChar($user['phone'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-12">
                            <label for="password" class="form-label fw-semibold text-secondary small text-uppercase">Şifre Değiştir <small class="text-muted text-lowercase px-1 rounded bg-light border">(Değiştirmek istemiyorsanız boş bırakabilirsiniz)</small></label>
                            <div class="input-group shadow-sm">
                                <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-primary"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="Yeni şifrenizi girin...">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 mb-5 border-top">
                        <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                            <i class="bi bi-save me-2"></i> Bilgileri Güncelle
                        </button>
                    </div>
                </form>

                <h6 class="text-primary fw-bold text-uppercase mb-3 fs-6 border-bottom pb-2"><i class="bi bi-book-half me-2"></i>Kitap Okuma & Ödünç Alma Yetkisi</h6>
                
                <?php if ($user['membership_status'] == 0 || $user['membership_status'] == 3): ?>
                    <div class="alert alert-light border shadow-sm rounded-4 p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-2 me-3">
                                <i class="bi bi-x-circle fs-4"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Henüz Kitap Alma Yetkiniz Yok</h6>
                        </div>
                        <p class="text-muted small mb-4">Personel olarak sistemden kitap ödünç alabilmek için okuyucu yetkisi talep etmelisiniz. Yöneticiniz onayladıktan sonra adınıza özel işlemler açılacaktır.</p>
                        <form action="<?= BASE_URL ?>profile/apply_membership" method="POST" class="ajax-form">
                            <?= CsrfHelper::getInput() ?>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="confirmApply" required>
                                <label class="form-check-label small text-muted" for="confirmApply">
                                    Kitap alma kurallarını ve sorumluluklarını kabul ediyorum.
                                </label>
                            </div>
                            <button type="submit" class="btn btn-outline-primary rounded-pill px-4 fw-medium">
                                <i class="bi bi-send-check me-2"></i> Yetki Başvurusu Yap
                            </button>
                        </form>
                    </div>
                <?php elseif ($user['membership_status'] == 1): ?>
                    <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4 bg-warning bg-opacity-10">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-hourglass-split me-3 text-warning fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Başvurunuz İnceleniyor</h6>
                                <p class="mb-0 text-muted small mt-1">Yönetici inceleyip onayladığında sistemden kitap almaya başlayabilirsiniz.</p>
                            </div>
                        </div>
                    </div>
                <?php elseif ($user['membership_status'] == 2): ?>
                    <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 bg-success bg-opacity-10">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill me-3 text-success fs-3"></i>
                            <div>
                                <h6 class="fw-bold mb-0 text-dark">Kitap Alma Yetkiniz Mevcut!</h6>
                                <p class="mb-0 text-muted small mt-1">Sistemdeki diğer kayıtlı üyelerimiz gibi dilediğiniz kitabı ödünç alıp okuyabilirsiniz.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>