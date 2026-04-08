<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-tags me-2 text-primary"></i>Kategori Listesi <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($categories) ?> Kategori</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>categories/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all ajax-modal" data-modal-title="Yeni Kategori Ekle"><i class="bi bi-plus-lg me-1"></i> Yeni Kategori Ekle</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable">
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Kategori Adı</th>
                        <th class="text-end pe-4 border-0" width="20%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                        <tr id="category-row-<?= $cat['id'] ?>">
                            <td class="ps-4">
                                <span class="fw-bold text-dark fs-6"><?= InputHelper::sanitizeChar($cat['name']) ?></span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="<?= BASE_URL ?>categories/edit/<?= EncryptionHelper::encryptId($cat['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Kategori Düzenle" data-bs-toggle="tooltip" title="Düzenle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                        <a href="<?= BASE_URL ?>categories/delete/<?= EncryptionHelper::encryptId($cat['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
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