<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-megaphone me-2 text-primary"></i>Duyurular <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($announcements) ?> Duyuru</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>announcements/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all"><i class="bi bi-plus-lg me-1"></i> Yeni Duyuru Ekle</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable" data-order='[[3, "desc"]]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0" width="25%">Başlık</th>
                        <th class="border-0">İçerik Özeti</th>
                        <th class="border-0">Yayınlayan</th>
                        <th class="border-0">Tarih</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($announcements as $a): ?>
                        <tr id="announcement-row-<?= $a['id'] ?>">
                            <td class="ps-4">
                                <span class="fw-bold text-dark fs-6"><?= InputHelper::sanitizeChar($a['title']) ?></span>
                            </td>
                            <td><span class="text-muted small text-truncate d-block" style="max-width: 300px;" title="<?= InputHelper::sanitizeChar($a['content']) ?>"><?= InputHelper::sanitizeChar($a['content']) ?></span></td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark fw-medium small"><?= InputHelper::sanitizeChar($a['user_name']) ?></span>
                                    <?php if (!empty($a['user_staff_number'])): ?>
                                        <small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($a['user_staff_number']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="text-secondary small fw-medium"><?= date('d.m.Y H:i', strtotime($a['created_at'])) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="<?= BASE_URL ?>announcements/edit/<?= EncryptionHelper::encryptId($a['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                        <a href="<?= BASE_URL ?>announcements/delete/<?= EncryptionHelper::encryptId($a['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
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