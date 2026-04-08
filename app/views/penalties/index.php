<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-cash-coin me-2 text-primary"></i>Cezalar <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($penalties) ?> İşlem</span></h5>
        <div class="d-flex gap-2 align-items-center">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table class="table table-hover align-middle mb-0 datatable" data-order='[[3, "desc"]]'>
                <thead class="table-light text-secondary uppercase small fw-bold">
                    <tr>
                        <th class="ps-4 border-0">Kitap</th>
                        <th class="border-0">Üye</th>
                        <th class="border-0 text-end">Ceza Tutarı</th>
                        <th class="border-0">Tarih</th>
                        <th class="border-0">Durum</th>
                        <th class="text-end pe-4 border-0" width="15%">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($penalties as $p): ?>
                        <tr id="penalty-row-<?= $p['id'] ?>">
                            <td class="ps-4">
                                <span class="fw-bold text-dark fs-6"><?= InputHelper::sanitizeChar($p['book_title']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small"><?= InputHelper::sanitizeChar($p['member_name']) ?></span>
                                    <small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($p['member_number'] ?? '-') ?></small>
                                </div>
                            </td>
                            <td class="text-end text-danger fw-bold fs-5"><?= number_format($p['amount'], 2) ?> ₺</td>
                            <td>
                                <span class="text-secondary small fw-medium"><?= date('d.m.Y H:i', strtotime($p['created_at'])) ?></span>
                            </td>
                            <td>
                                <?php if ($p['is_paid']): ?>
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-check-circle-fill me-1"></i> Ödendi
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fw-medium">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i> Ödenmedi
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <?php if (!$p['is_paid']): ?>
                                        <a href="<?= BASE_URL ?>penalties/pay/<?= EncryptionHelper::encryptId($p['id']) ?>" class="btn btn-sm btn-light border-0 text-success hover-bg-success-subtle rounded-pill px-3 ajax-confirm" data-confirm-title="Tahsilat Onayı" data-confirm-text="Bu cezayı tahsil etmek istediğinize emin misiniz?" data-confirm-button="Evet, tahsil et!" data-bs-toggle="tooltip" title="Tahsil Et"><i class="bi bi-cash fs-6"></i></a>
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