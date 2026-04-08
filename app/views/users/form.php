<?php
$first_name = InputHelper::sanitizeChar($user['first_name'] ?? '');
$last_name = InputHelper::sanitizeChar($user['last_name'] ?? '');
?>
<div class="p-2">
    <form action="<?= BASE_URL ?>users/<?= $user ? 'edit/' . EncryptionHelper::encryptId($user['id']) : 'create' ?>" method="POST" class="ajax-form">
        <?= CsrfHelper::getInput() ?>
        
        <div class="row g-4 mb-4">
            <div class="col-md-12">
                <label for="identity_number" class="form-label fw-semibold text-secondary small text-uppercase">T.C. Kimlik No</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-card-text text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="identity_number" name="identity_number" value="<?= InputHelper::sanitizeChar($user['identity_number'] ?? '') ?>" required autofocus maxlength="11" pattern="\d{11}" placeholder="11 Haneli Kimlik No">
                </div>
                <?php if (!$user): ?>
                <div class="form-text mt-2 text-muted">
                    <i class="bi bi-info-circle me-1"></i>Çalışanın sisteme ilk giriş şifresi otomatik olarak <strong>T.C. Kimlik Numarası</strong> olarak belirlenecektir.
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="first_name" class="form-label fw-semibold text-secondary small text-uppercase">Ad</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="first_name" name="first_name" value="<?= InputHelper::sanitizeChar($first_name) ?>" required placeholder="Örn: Ali">
                </div>
            </div>
            <div class="col-md-6">
                <label for="last_name" class="form-label fw-semibold text-secondary small text-uppercase">Soyad</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="last_name" name="last_name" value="<?= InputHelper::sanitizeChar($last_name) ?>" required placeholder="Örn: Yılmaz">
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <label for="birth_date" class="form-label fw-semibold text-secondary small text-uppercase">Doğum Tarihi</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar3 text-muted"></i></span>
                    <input type="date" class="form-control border-start-0 ps-0 fs-6" id="birth_date" name="birth_date" value="<?= InputHelper::sanitizeChar($user['birth_date'] ?? '') ?>" required>
                </div>
            </div>
            <div class="col-md-4">
                <label for="email" class="form-label fw-semibold text-secondary small text-uppercase">E-posta</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                    <input type="email" class="form-control border-start-0 ps-0 fs-6" id="email" name="email" value="<?= InputHelper::sanitizeChar($user['email'] ?? '') ?>" required placeholder="ali@example.com">
                </div>
            </div>
            <div class="col-md-4">
                <label for="phone" class="form-label fw-semibold text-secondary small text-uppercase">Telefon</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-telephone text-muted"></i></span>
                    <input type="text" class="form-control border-start-0 ps-0 fs-6" id="phone" name="phone" value="<?= InputHelper::sanitizeChar($user['phone'] ?? '') ?>" required placeholder="Örn: 0555 555 55 55">
                </div>
            </div>
        </div>

        <hr class="text-muted opacity-25 my-4">

        <div class="row g-4 mb-4">
            <?php if ($user): ?>
            <div class="col-md-6">
                <label for="password" class="form-label fw-semibold text-secondary small text-uppercase">Giriş Şifresi <small class="text-muted text-lowercase px-1 rounded bg-light border">(Değiştirmek istemiyorsanız boş bırakabilirsiniz)</small></label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                    <input type="password" class="form-control border-start-0 ps-0 fs-6" id="password" name="password" placeholder="Sisteme giriş için şifre">
                </div>
            </div>
            <?php endif; ?>
            
            <div class="<?= $user ? 'col-md-6' : 'col-md-12' ?>">
                <label for="role" class="form-label fw-semibold text-secondary small text-uppercase">Yetki Rolü</label>
                <select class="form-select form-select-lg shadow-sm fs-6" id="role" name="role" required>
                    <option value="staff" <?= ($user && $user['role'] === 'staff') ? 'selected' : '' ?>>Personel (Sınırlı Yetki)</option>
                    <option value="admin" <?= ($user && $user['role'] === 'admin') ? 'selected' : '' ?>>Yönetici (Tam Yetki)</option>
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                <i class="bi bi-save me-2"></i> <?= $user ? 'Değişiklikleri Kaydet' : 'Çalışan Ekle' ?>
            </button>
        </div>
    </form>
</div>