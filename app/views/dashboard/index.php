<?php if (!empty($pendingMemberships)): ?>
<div class="alert alert-warning border border-warning shadow-sm rounded-4 mb-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
    <div>
        <i class="bi bi-person-fill-exclamation me-2 fs-4 text-warning align-middle"></i>
        <strong class="text-dark">Bekleyen Personel Üyelik Başvuruları Var!</strong>
        <p class="mb-0 mt-1 ms-4 ps-2 text-muted small border-start border-warning border-2"><?= count($pendingMemberships) ?> adet personel kitap alma yetkisi (üyelik) onayı bekliyor.</p>
    </div>
    <a href="<?= BASE_URL ?>users" class="btn btn-warning btn-sm fw-medium rounded-pill px-4 shadow-sm text-dark align-self-start align-self-md-auto mt-2 mt-md-0">
        İncele ve Onayla <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-primary bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Toplam Kitap</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $stats['total_books'] ?></h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-book fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-success bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Üye Sayısı</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $stats['total_members'] ?></h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-people fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-warning bg-gradient text-dark h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Aktif Ödünç</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $stats['active_loans'] ?></h2>
                </div>
                <div class="p-3 bg-dark bg-opacity-10 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-arrow-left-right fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-danger bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Ödenmemiş Ceza</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $stats['unpaid_penalties'] ?></h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-cash-coin fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history me-2 text-primary"></i>Son Ödünç İşlemleri</h5>
                <a href="<?= BASE_URL ?>loans" class="btn btn-sm btn-outline-primary">Tümünü Gör</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kitap</th>
                                <th>Üye</th>
                                <th>Veriliş</th>
                                <th>Teslim</th>
                                <th>Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentLoans)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Henüz ödünç işlemi bulunmamaktadır.</td></tr>
                            <?php else: ?>
                                <?php 
                                $today = date('Y-m-d');
                                foreach ($recentLoans as $loan): 
                                    $isOverdue = ($loan['status'] === 'active' && $loan['due_date'] < $today); 
                                ?>
                                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                    <td class="ps-4"><span class="fw-bold <?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= InputHelper::sanitizeChar($loan['book_title']) ?></span></td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="text-dark fw-medium small"><?= InputHelper::sanitizeChar($loan['member_name']) ?></span>
                                            <small class="text-muted opacity-75" style="font-size: 0.7rem;"><?= InputHelper::sanitizeChar($loan['member_number'] ?? '-') ?></small>
                                        </div>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?= date('d.m.Y', strtotime($loan['due_date'])) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($loan['status'] === 'active'): ?>
                                            <?php if ($isOverdue): ?>
                                                <div class="d-inline-flex align-items-center px-2 py-1 bg-danger text-white border border-danger rounded-pill small fw-bold">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Gecikmiş
                                                </div>
                                            <?php else: ?>
                                                <div class="d-inline-flex align-items-center px-2 py-1 bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 rounded-pill small fw-medium">
                                                    <i class="bi bi-book me-1"></i> Okumada
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <div class="d-inline-flex align-items-center px-2 py-1 bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill small fw-medium">
                                                <i class="bi bi-check2-circle me-1"></i> İade Edildi
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-exclamation-octagon me-2 text-danger"></i>Stoğu Biten Kitaplar</h5>
                <?php if (!empty($outOfStockBooks)): ?>
                    <div class="d-inline-flex align-items-center px-2 py-1 bg-danger text-white rounded-pill shadow-sm small fw-bold" style="font-size: 0.75rem;">
                        <?= count($outOfStockBooks) ?> Kitap
                    </div>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <?php if (empty($outOfStockBooks)): ?>
                    <div class="text-center py-5 text-muted px-4">
                        <i class="bi bi-check-circle fs-1 d-block mb-3 text-success opacity-50"></i>
                        <p class="mb-0">Harika! Stoğu bitmiş olan hiçbir kitabınız bulunmuyor.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach (array_slice($outOfStockBooks, 0, 5) as $book): ?>
                            <div class="list-group-item px-4 py-3 border-light">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div class="pe-3">
                                        <h6 class="mb-1 fw-bold text-dark text-truncate" style="max-width: 200px;" title="<?= InputHelper::sanitizeChar($book['title']) ?>"><?= InputHelper::sanitizeChar($book['title']) ?></h6>
                                        <small class="text-muted"><i class="bi bi-person me-1"></i><?= InputHelper::sanitizeChar($book['author_name'] ?? 'Bilinmiyor') ?></small>
                                    </div>
                                    <a href="<?= BASE_URL ?>books/edit/<?= EncryptionHelper::encryptId($book['id']) ?>" class="btn btn-sm btn-outline-danger px-3 rounded-pill ajax-modal" data-modal-title="Stok Ekle">Stok Ekle</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($outOfStockBooks) > 5): ?>
                            <a href="<?= BASE_URL ?>books" class="list-group-item list-group-item-action text-center py-3 text-primary fw-medium bg-light">
                                <?= (count($outOfStockBooks) - 5) ?> Diğer Kitabı Gör <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-calendar-x me-2 text-danger"></i>Gecikmiş İadeler</h5>
                <?php if (!empty($overdueLoans)): ?>
                    <span class="badge bg-danger rounded-pill fw-medium"><?= count($overdueLoans) ?> Gecikme</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kitap / Üye</th>
                                <th>Teslim Tarihi</th>
                                <th>Gecikme</th>
                                <th class="text-end pe-4">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($overdueLoans)): ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">Harika! Gecikmiş ödünç işlemi bulunmamaktadır.</td></tr>
                            <?php else: ?>
                                <?php foreach (array_slice($overdueLoans, 0, 5) as $loan): ?>
                                <tr class="table-danger">
                                    <td class="ps-4">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark fw-bold small"><?= InputHelper::sanitizeChar($loan['book_title']) ?></span>
                                            <span class="text-muted extra-small" style="font-size: 0.75rem;"><?= InputHelper::sanitizeChar($loan['member_name']) ?> (<?= $loan['member_number'] ?>)</span>
                                        </div>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($loan['due_date'])) ?></td>
                                    <td>
                                        <span class="text-danger fw-bold"><i class="bi bi-clock-fill me-1"></i><?= $loan['delay_days'] ?> Gün</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= BASE_URL ?>loans" class="btn btn-sm btn-outline-danger rounded-pill">İade Al</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (count($overdueLoans) > 5): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-2 bg-light">
                                        <a href="<?= BASE_URL ?>loans" class="text-decoration-none small fw-medium">Tümünü ve Daha Fazlasını Gör <i class="bi bi-arrow-right"></i></a>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-person-exclamation me-2 text-danger"></i>Cezası Olan Üyeler</h5>
                <?php if (!empty($mostPenalizedMembers)): ?>
                    <span class="badge bg-danger text-white rounded-pill fw-medium"><?= count($mostPenalizedMembers) ?> Kişi</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                <?php if (empty($mostPenalizedMembers)): ?>
                    <div class="text-center py-5 text-muted px-4">
                        <i class="bi bi-shield-check fs-1 d-block mb-3 text-success opacity-50"></i>
                        <p class="mb-0">Harika! Şu an ödenmemiş cezası olan üye bulunmuyor.</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($mostPenalizedMembers as $m): ?>
                            <div class="list-group-item px-4 py-3 border-light">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <div class="pe-2">
                                        <h6 class="mb-1 text-dark fw-bold" style="font-size: 0.9rem;"><?= InputHelper::sanitizeChar($m['member_name']) ?></h6>
                                        <small class="text-muted"><?= $m['member_number'] ?></small>
                                    </div>
                                    <div class="text-end">
                                        <span class="d-block fw-bold text-danger"><?= number_format($m['total_penalty'], 2) ?> ₺</span>
                                        <small class="text-muted" style="font-size: 0.65rem;">Toplam Borç</small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>