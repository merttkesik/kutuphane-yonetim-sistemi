<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-person-badge me-2 text-primary"></i>Çalışan Listesi <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($users) ?> Çalışan</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>users/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all ajax-modal" data-modal-title="Yeni Çalışan Ekle"><i class="bi bi-person-plus me-1"></i> Yeni Çalışan Ekle</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable" data-order='[[3, "desc"]]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Ad Soyad</th>
                        <th class="border-0">İletişim Bilgileri</th>
                        <th class="border-0">Yetki Rolü</th>
                        <th class="border-0">Kayıt Tarihi</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr id="user-row-<?= $u['id'] ?>">
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark fs-6 mb-0"><?= InputHelper::sanitizeChar($u['first_name'] . ' ' . $u['last_name']) ?></span>
                                    <div class="d-flex flex-column mt-1">
                                        <?php if (!empty($u['staff_number'])): ?>
                                            <small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($u['staff_number']) ?></small>
                                        <?php endif; ?>
                                        <?php if (!empty($u['identity_number'])): ?>
                                            <small class="text-muted opacity-50" style="font-size: 0.65rem;">TC: <?= InputHelper::sanitizeChar($u['identity_number']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($u['membership_status'] == 1): ?>
                                        <div class="mt-2">
                                            <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 fw-medium" style="font-size: 0.7rem;">
                                                <i class="bi bi-person-fill-exclamation me-1"></i> Üyelik Bekliyor
                                            </span>
                                        </div>
                                    <?php elseif ($u['membership_status'] == 2): ?>
                                        <div class="mt-2">
                                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-medium" style="font-size: 0.7rem;">
                                                <i class="bi bi-patch-check-fill me-1"></i> Kitap Alabilir
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><i class="bi bi-envelope me-1 opacity-50"></i><?= InputHelper::sanitizeChar($u['email']) ?></span>
                                    <?php if (!empty($u['phone'])): ?>
                                        <span class="text-muted small mt-1"><i class="bi bi-telephone me-1 opacity-50"></i><?= InputHelper::sanitizeChar($u['phone']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-shield-lock me-1"></i> Yönetici
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-person-gear me-1"></i> Personel
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="text-secondary small fw-medium"><?= date('d.m.Y', strtotime($u['created_at'])) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <?php if ($u['membership_status'] == 1): ?>
                                        <a href="<?= BASE_URL ?>users/approve_membership/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Üyelik Onayı" data-confirm-text="Bu personelin üyelik başvurusunu onaylamak istediğinize emin misiniz?" data-confirm-button="Evet, onayla!" data-bs-toggle="tooltip" title="Üyeliği Onayla"><i class="bi bi-check-lg fs-6"></i></a>
                                        <a href="<?= BASE_URL ?>users/reject_membership/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Başvuru Reddi" data-confirm-text="Bu personelin üyelik başvurusunu reddetmek istediğinize emin misiniz?" data-confirm-button="Evet, reddet!" data-confirm-icon="warning" data-bs-toggle="tooltip" title="Başvuruyu Reddet"><i class="bi bi-x-lg fs-6"></i></a>
                                    <?php elseif ($u['membership_status'] == 2): ?>
                                        <a href="<?= BASE_URL ?>users/revoke_membership/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-warning hover-bg-warning-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Yetki İptali" data-confirm-text="Bu personelin kitap alma yetkisini iptal etmek istediğinize emin misiniz?" data-confirm-button="Evet, iptal et!" data-confirm-icon="warning" data-bs-toggle="tooltip" title="Yetkiyi İptal Et (Üyeliği Sil)"><i class="bi bi-person-x fs-6"></i></a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= BASE_URL ?>users/history/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Geçmişi Gör"><i class="bi bi-clock-history fs-6"></i></a>
                                    <a href="<?= BASE_URL ?>users/edit/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Çalışan Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="<?= BASE_URL ?>users/delete/<?= EncryptionHelper::encryptId($u['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border-0 text-secondary rounded-pill px-3" disabled title="Kendinizi silemezsiniz"><i class="bi bi-shield-x fs-6"></i></button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-top-0 py-2">
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>