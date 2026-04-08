<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 text-info rounded-circle p-3 me-3 d-none d-sm-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-book fs-2"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1"><?= InputHelper::sanitizeChar($book['title']) ?></h4>
                            <p class="text-muted mb-0">Yazar: <span class="fw-medium text-dark"><?= InputHelper::sanitizeChar($book['author_name'] ?? 'Bilinmiyor') ?></span> | ISBN: <span class="fw-medium text-dark"><?= InputHelper::sanitizeChar($book['isbn'] ?? '-') ?></span></p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>books/edit/<?= EncryptionHelper::encryptId($book['id']) ?>" class="btn btn-primary shadow-sm rounded-pill px-4 ajax-modal" data-modal-title="Kitap Düzenle"><i class="bi bi-pencil me-1"></i> Düzenle</a>
                        <a href="<?= BASE_URL ?>books" class="btn btn-light border shadow-sm rounded-pill px-4">Geri Dön</a>
                    </div>
                </div>
                
                <hr class="text-muted opacity-25 my-4">
                
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Kategori</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($book['category_name'] ?? 'Belirtilmemiş') ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Yayın Yılı</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($book['publish_year'] ?? '-') ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Güncel Stok</p>
                        <p class="mb-0 fw-medium <?= $book['stock'] > 0 ? 'text-success' : 'text-danger' ?>"><?= $book['stock'] ?> Adet</p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Toplam İşlem</p>
                        <p class="mb-0 fw-medium text-dark"><?= count($loans) ?> Adet Ödünç</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Kitap Ödünç Geçmişi</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 datatable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Üye Bilgisi</th>
                                <th>Ödünç Alma Tarihi</th>
                                <th>Teslim</th>
                                <th>Gerçekleşen İade</th>
                                <th>Durum</th>
                                <th class="text-end pe-4">İşlemi Yapan</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php foreach ($loans as $loan): ?>
                                <?php $isOverdue = ($loan['status'] === 'active' && strtotime($loan['due_date']) < strtotime('today')); ?>
                                <tr <?= $isOverdue ? 'class="table-danger"' : '' ?>>
                                    <td class="ps-4">
                                        <div>
                                            <a href="<?= BASE_URL ?>members/history/<?= EncryptionHelper::encryptId($loan['member_id']) ?>" class="fw-bold text-primary text-decoration-none">
                                                <?= InputHelper::sanitizeChar($loan['member_name']) ?>
                                            </a>
                                            <br><small class="text-muted">Üye No: <?= InputHelper::sanitizeChar($loan['member_number']) ?></small>
                                        </div>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                                    <td><?= date('d.m.Y', strtotime($loan['due_date'])) ?></td>
                                    <td>
                                        <?php if ($loan['return_date']): ?>
                                            <?= date('d.m.Y', strtotime($loan['return_date'])) ?>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($loan['status'] === 'active'): ?>
                                            <?php if ($isOverdue): ?>
                                                <div class="d-inline-flex align-items-center px-2 py-1 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill small fw-bold">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Gecikmiş
                                                </div>
                                            <?php else: ?>
                                                <div class="d-inline-flex align-items-center px-2 py-1 bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 rounded-pill small fw-medium">
                                                    <i class="bi bi-book me-1"></i> Okumada
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="d-inline-flex align-items-center px-2 py-1 bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill small fw-medium">
                                                <i class="bi bi-check2-circle-fill me-1"></i> İade Edildi
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-column align-items-end">
                                            <span class="text-dark small fw-medium"><?= InputHelper::sanitizeChar($loan['user_name'] ?? 'Bilinmiyor') ?></span>
                                            <?php if (!empty($loan['user_staff_number'])): ?>
                                                <small class="text-muted opacity-75" style="font-size: 0.65rem;"><?= InputHelper::sanitizeChar($loan['user_staff_number']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>