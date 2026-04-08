<?php
$outOfStockBooks = [];
foreach ($books as $b) {
    if ($b['stock'] == 0) {
        $outOfStockBooks[] = $b['title'];
    }
}
$outOfStockCount = count($outOfStockBooks);
?>
<?php if ($outOfStockCount > 0 && ($_GET['filter'] ?? '') !== 'out_of_stock'): ?>
<div class="alert alert-danger shadow-sm border-0 border-start border-4 border-danger rounded-3 d-flex align-items-start mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 text-danger mt-1"></i> 
    <div class="d-flex w-100 justify-content-between align-items-center">
        <p class="mb-0"><strong>Dikkat:</strong> Listede stoğu tükenmiş olan <strong><?= $outOfStockCount ?></strong> adet kitap bulunuyor. Okuyucuların mağdur olmaması için stok eklemeyi düşünebilirsiniz.</p>
        <a href="?filter=out_of_stock" class="btn btn-sm btn-danger shadow-sm ms-3 text-nowrap"><i class="bi bi-funnel-fill me-1"></i> Stoğu Tükenenleri Listele</a>
    </div>
</div>
<?php endif; ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-book me-2 text-primary"></i>Kitaplar <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($books) ?> Kitap</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>books/create" class="btn btn-primary shadow-sm rounded-pill px-3 text-nowrap transition-all ajax-modal" data-modal-title="Yeni Kitap Ekle"><i class="bi bi-plus-lg me-1"></i> Yeni Kitap Ekle</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable" data-order='[]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Kitap Bilgileri</th>
                        <th class="border-0">Yazar / Kategori</th>
                        <th class="border-0">Yıl</th>
                        <th class="border-0">Stok Durumu</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                        <?php foreach ($books as $book): ?>
                        <tr id="book-row-<?= $book['id'] ?>">
                            <td class="ps-4">
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark fs-6 mb-0"><?= InputHelper::sanitizeChar($book['title']) ?></span>
                                    <?php if (!empty($book['isbn'])): ?>
                                        <small class="text-muted font-monospace opacity-75" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($book['isbn']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><i class="bi bi-person me-1 opacity-50"></i><?= InputHelper::sanitizeChar($book['author_name'] ?? 'Bilinmiyor') ?></span>
                                    <span class="text-muted small mt-1"><i class="bi bi-tag me-1 opacity-50"></i><?= InputHelper::sanitizeChar($book['category_name'] ?? 'Belirtilmemiş') ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="text-secondary small fw-medium"><?= InputHelper::sanitizeChar($book['publish_year']) ?></span>
                            </td>
                            <td>
                                <?php if ($book['stock'] > 0): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-box-seam me-1"></i> <?= $book['stock'] ?> Adet
                                    </span>
                                <?php else: ?>
                                    <?php if (isset($book['active_loans']) && $book['active_loans'] > 0): ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 fw-medium" title="Tamamı okumada">
                                            <i class="bi bi-arrow-left-right me-1"></i> <?= $book['active_loans'] ?> Adet Okumada
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium">
                                            <i class="bi bi-x-circle me-1"></i> Tükendi
                                        </span>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="<?= BASE_URL ?>books/history/<?= EncryptionHelper::encryptId($book['id']) ?>" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-pill px-3" data-bs-toggle="tooltip" title="Geçmişi Gör"><i class="bi bi-clock-history fs-6"></i></a>
                                    <a href="<?= BASE_URL ?>books/edit/<?= EncryptionHelper::encryptId($book['id']) ?>" class="btn btn-sm btn-light border-0 text-primary hover-bg-primary-subtle rounded-pill px-3 ajax-modal" data-modal-title="Kitap Düzenle" data-bs-toggle="tooltip" title="Düzenle/Stok Ekle"><i class="bi bi-pencil-square fs-6"></i></a>
                                    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                        <a href="<?= BASE_URL ?>books/delete/<?= EncryptionHelper::encryptId($book['id']) ?>" class="btn btn-sm btn-light border-0 text-danger hover-bg-danger-subtle rounded-pill px-3 ajax-delete" data-bs-toggle="tooltip" title="Sil"><i class="bi bi-trash fs-6"></i></a>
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