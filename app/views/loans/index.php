<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Ödünç İşlemleri <span class="ms-2 badge bg-success bg-opacity-10 text-success fw-normal rounded-pill" style="font-size: 0.85rem;"><?= $activeCount ?> Aktif</span></h5>
        <div class="d-flex gap-2 align-items-center">
            <a href="<?= BASE_URL ?>loans/create" class="btn btn-primary shadow-sm rounded-pill px-3 transition-all ajax-modal" data-modal-title="Kitap Ödünç Ver"><i class="bi bi-book me-1"></i> Kitap Ver</a>
        </div>
    </div>
    <?php if ($overdueCount > 0): ?>
        <div class="alert alert-danger mx-3 mt-3 border-0 shadow-sm d-flex align-items-center mb-0" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Süresi Geçen Kitaplar Var!</h6>
                <p class="mb-0 small text-danger-emphasis">Şu anda teslim süresi geçmiş <strong><?= $overdueCount ?></strong> adet kitap bulunuyor. Lütfen ilgili üyelerle iletişime geçiniz.</p>
            </div>
        </div>
    <?php endif; ?>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable" data-order='[]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Kitap</th>
                        <th class="border-0">Üye</th>
                        <th class="border-0">İşlemi Yapan</th>
                        <th class="border-0">Veriliş / Teslim / İade</th>
                        <th class="border-0">Durum</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($loans as $loan): ?>
                        <?php 
                        $today = date('Y-m-d');
                        $isOverdue = ($loan['status'] === 'active' && $loan['due_date'] < $today); 
                        ?>
                        <tr id="loan-row-<?= $loan['id'] ?>" class="<?= $isOverdue ? 'table-danger' : '' ?>">
                            <td class="ps-4">
                                <span class="fw-bold fs-6 <?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= InputHelper::sanitizeChar($loan['book_title']) ?></span>
                            </td>
                            <td class="text-dark fw-medium">
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><?= InputHelper::sanitizeChar($loan['member_name']) ?></span>
                                    <small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($loan['member_number'] ?? '-') ?></small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><?= InputHelper::sanitizeChar($loan['user_name']) ?></span>
                                    <?php if (!empty($loan['user_staff_number'])): ?>
                                        <small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($loan['user_staff_number']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small" title="Veriliş Tarihi"><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></span>
                                    <?php if ($loan['status'] === 'returned'): ?>
                                        <span class="text-success small mt-1 fw-bold" title="İade Edilen Tarih"><i class="bi bi-calendar-check me-1"></i><?= date('d.m.Y', strtotime($loan['return_date'])) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small mt-1 <?= $isOverdue ? 'text-danger fw-bold' : '' ?>" title="Son Teslim Tarihi"><?= date('d.m.Y', strtotime($loan['due_date'])) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($loan['status'] === 'active'): ?>
                                    <?php if ($isOverdue): ?>
                                        <span class="badge rounded-pill bg-danger text-white border border-danger px-3 py-2 fw-medium">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Gecikmiş
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 fw-medium">
                                            <i class="bi bi-clock-history me-1"></i> Okumada
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-check2-circle-fill me-1"></i> İade Alındı
                                    </span>
<?php if ($loan['status'] === 'returned' && $loan['return_date'] && strtotime($loan['return_date']) > strtotime($loan['due_date'])): ?>
                                        <br><small class="text-danger opacity-75 ms-1" style="font-size: 0.65rem;">(Gecikmeli İade)</small>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <?php if ($loan['status'] === 'active'): ?>
                                        <a href="<?= BASE_URL ?>loans/return_book/<?= EncryptionHelper::encryptId($loan['id']) ?>" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="İade Onayı" data-confirm-text="Bu kitabı iade almak istediğinize emin misiniz?" data-confirm-button="Evet, iade al!" data-bs-toggle="tooltip" title="İade Al"><i class="bi bi-check2-square fs-6"></i></a>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border-0 text-secondary rounded-pill px-3" disabled title="Tamamlandı"><i class="bi bi-check2-all fs-6"></i></button>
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