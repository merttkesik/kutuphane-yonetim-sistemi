<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-people me-2 text-primary"></i>Üye Listesi <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($members) ?> Üye</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>members/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all ajax-modal" data-modal-title="Yeni Üye Ekle"><i class="bi bi-plus-lg me-1"></i> Yeni Üye Ekle</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="membersTable" class="table table-hover align-middle mb-0 datatable" data-order='[[3, "desc"]]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Ad Soyad / Üye No</th>
                        <th class="border-0">İletişim Bilgileri</th>
                        <th class="border-0">Durum</th>
                        <th class="border-0">Kayıt Tarihi</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($members as $member): ?>
                        <tr id="member-row-<?= $member['id'] ?>">
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark fs-6 mb-0"><?= InputHelper::sanitizeChar($member['first_name'] . ' ' . $member['last_name']) ?></span>
                                    <small class="text-muted font-monospace" style="font-size: 0.75rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($member['member_number']) ?></small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><i class="bi bi-envelope me-1 opacity-50"></i><?= InputHelper::sanitizeChar($member['email']) ?></span>
                                    <?php if (!empty($member['phone'])): ?>
                                        <span class="text-muted small mt-1"><i class="bi bi-telephone me-1 opacity-50"></i><?= InputHelper::sanitizeChar($member['phone']) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                    <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                </span>
                            </td>
                            <td>
                                <span class="text-secondary small fw-medium"><?= date('d.m.Y', strtotime($member['created_at'])) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="<?= BASE_URL ?>members/history/<?= EncryptionHelper::encryptId($member['id']) ?>" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="İşlem Geçmişi"><i class="bi bi-clock-history fs-6"></i></a>
                                    <a href="<?= BASE_URL ?>members/edit/<?= EncryptionHelper::encryptId($member['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Üye Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                        <a href="<?= BASE_URL ?>members/delete/<?= EncryptionHelper::encryptId($member['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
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