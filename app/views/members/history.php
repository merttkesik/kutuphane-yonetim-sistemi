<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3 d-none d-sm-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-badge fs-2"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1"><?= InputHelper::sanitizeChar($member['first_name'] . ' ' . $member['last_name']) ?></h4>
                            <p class="text-muted mb-0">Üye No: <span class="fw-medium text-dark"><?= InputHelper::sanitizeChar($member['member_number']) ?></span> | Kayıt Tarihi: <span class="fw-medium text-dark"><?= date('d.m.Y', strtotime($member['created_at'])) ?></span></p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>members/edit/<?= EncryptionHelper::encryptId($member['id']) ?>" class="btn btn-primary shadow-sm rounded-pill px-4 ajax-modal" data-modal-title="Üye Düzenle"><i class="bi bi-pencil me-1"></i> Düzenle</a>
                        <a href="<?= BASE_URL ?>members" class="btn btn-light border shadow-sm rounded-pill px-4">Geri Dön</a>
                    </div>
                </div>
                
                <hr class="text-muted opacity-25 my-4">
                
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">TC Kimlik No</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($member['identity_number'] ?? 'Belirtilmemiş') ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Doğum Tarihi</p>
                        <p class="mb-0 fw-medium text-dark"><?= !empty($member['birth_date']) ? date('d.m.Y', strtotime($member['birth_date'])) : 'Belirtilmemiş' ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">E-posta Adresi</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($member['email']) ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Telefon Numarası</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($member['phone'] ?? 'Belirtilmemiş') ?></p>
                    </div>
                    <div class="col-md-12 mt-4 border-top pt-4">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3 <?= $totalUnpaidPenalty > 0 ? 'border border-danger border-opacity-25' : '' ?>">
                            <p class="text-danger small text-uppercase mb-1 fw-bold"><i class="bi bi-exclamation-circle me-1"></i> Toplam Ödenmemiş Ceza</p>
                            <h4 class="mb-0 fw-bold text-danger"><?= number_format($totalUnpaidPenalty, 2) ?> ₺</h4>
                        </div>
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
                <h5 class="mb-0 fw-bold text-dark">Ödünç İşlemleri Geçmişi</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 datatable" data-order='[[1, "desc"]]'>
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kitap Adı</th>
                                <th>Alınma Tarihi</th>
                                <th>Teslim</th>
                                <th>Gerçekleşen İade</th>
                                <th>Durum</th>
                                <th class="text-end pe-4">İşlemi Yapan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $today = date('Y-m-d');
                            foreach ($loans as $loan): 
                                $isOverdue = ($loan['status'] === 'active' && $loan['due_date'] < $today); 
                            ?>
                                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                    <td class="ps-4"><span class="fw-bold <?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= InputHelper::sanitizeChar($loan['book_title']) ?></span></td>
                                    <td data-order="<?= strtotime($loan['loan_date']) ?>"><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                                    <td data-order="<?= strtotime($loan['due_date']) ?>">
                                        <?= date('d.m.Y', strtotime($loan['due_date'])) ?>
                                    </td>
                                    <td data-order="<?= $loan['return_date'] ? strtotime($loan['return_date']) : 0 ?>">
                                        <?php if ($loan['return_date']): ?>
                                            <span class="text-dark"><?= date('d.m.Y', strtotime($loan['return_date'])) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted opacity-50 fst-italic">-</span>
                                        <?php endif; ?>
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

    <div class="col-lg-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark">Ceza ve Tahsilat Geçmişi</h5>
            </div>
            <div class="card-body p-0 border-top">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 datatable" data-order='[[2, "desc"]]'>
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Kitap Adı (Geciken)</th>
                                <th>Tutar</th>
                                <th>Oluşturulma</th>
                                <th class="text-end pe-4">Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php foreach ($penalties as $p): ?>
                                <tr>
                                    <td class="ps-4 text-dark fw-medium"><?= InputHelper::sanitizeChar($p['book_title']) ?></td>
                                    <td><span class="text-danger fw-bold"><?= number_format($p['amount'], 2) ?> ₺</span></td>
                                    <td data-order="<?= strtotime($p['created_at']) ?>"><?= date('d.m.Y H:i', strtotime($p['created_at'])) ?></td>
                                    <td class="text-end pe-4">
                                        <?php if ($p['is_paid']): ?>
                                            <div class="d-inline-flex align-items-center px-3 py-1 bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill small fw-bold">
                                                <i class="bi bi-check-circle-fill me-1"></i> Ödendi
                                            </div>
                                        <?php else: ?>
                                            <div class="d-inline-flex align-items-center px-3 py-1 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill small fw-bold">
                                                <i class="bi bi-exclamation-circle-fill me-1"></i> Ödenmedi
                                            </div>
                                        <?php endif; ?>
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