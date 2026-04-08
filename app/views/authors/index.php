<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pen me-2 text-primary"></i>Yazar Listesi <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($authors) ?> Yazar</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>authors/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all ajax-modal" data-modal-title="Yeni Yazar Ekle"><i class="bi bi-plus-lg me-1"></i> Yeni Yazar</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0" width="15%">Ad</th>
                        <th class="border-0" width="15%">Soyad</th>
                        <th class="border-0">Biyografi</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($authors as $aut): ?>
                        <tr id="author-row-<?= $aut['id'] ?>">
                            <td class="ps-4">
                                <span class="fw-bold text-dark fs-6"><?= InputHelper::sanitizeChar($aut['first_name']) ?></span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark fs-6"><?= InputHelper::sanitizeChar($aut['last_name']) ?></span>
                            </td>
                            <td>
                                <span class="text-muted small">
                                    <?= empty($aut['bio']) ? '<em class="opacity-50">Belirtilmemiş</em>' : InputHelper::sanitizeChar($aut['bio']) ?>
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="<?= BASE_URL ?>authors/edit/<?= EncryptionHelper::encryptId($aut['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Yazar Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                        <a href="<?= BASE_URL ?>authors/delete/<?= EncryptionHelper::encryptId($aut['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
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