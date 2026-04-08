<div class="row items-center mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3 d-none d-sm-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-person-workspace fs-2"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1"><?= InputHelper::sanitizeChar($user['first_name'] . ' ' . $user['last_name']) ?></h4>
                            <p class="text-muted mb-0">Yetki: <span class="fw-medium text-dark"><?= $user['role'] === 'admin' ? 'Yönetici' : 'Personel' ?></span></p>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>users/edit/<?= EncryptionHelper::encryptId($user['id']) ?>" class="btn btn-primary shadow-sm rounded-pill px-4 ajax-modal" data-modal-title="Çalışan Düzenle"><i class="bi bi-pencil me-1"></i> Düzenle</a>
                        <a href="<?= BASE_URL ?>users" class="btn btn-light border shadow-sm rounded-pill px-4">Geri Dön</a>
                    </div>
                </div>
                
                <hr class="text-muted opacity-25 my-4">
                
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">TC Kimlik No</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($user['identity_number'] ?? 'Belirtilmemiş') ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Doğum Tarihi</p>
                        <p class="mb-0 fw-medium text-dark"><?= !empty($user['birth_date']) ? date('d.m.Y', strtotime($user['birth_date'])) : 'Belirtilmemiş' ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">E-posta Adresi</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($user['email']) ?></p>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <p class="text-muted small text-uppercase mb-1 fw-bold">Telefon Numarası</p>
                        <p class="mb-0 fw-medium text-dark"><?= InputHelper::sanitizeChar($user['phone'] ?? 'Belirtilmemiş') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-activity text-primary me-2"></i>Sistem İşlemleri (Loglar)</h5>
            </div>
            <div class="card-body p-0 border-top">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0 datatable" data-order='[[0, "desc"]]'>
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Zaman Damgası</th>
                                <th>İşlem / Eylem</th>
                                <th>Detay Özeti</th>
                                <th class="text-end pe-4">İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <?php
                                        $raw_details = $log['details'];
                                        $short_info = $raw_details;
                                        $long_info = '';
                                        
                                        $eski_pos = mb_strpos($raw_details, ' Eski: ');
                                        $yeni_pos = mb_strpos($raw_details, ' -> Yeni: ');
                                        
                                        if ($eski_pos !== false && $yeni_pos !== false) {
                                            $short_info = mb_substr($raw_details, 0, $eski_pos);
                                            
                                            $old_str = trim(mb_substr($raw_details, $eski_pos + 6, $yeni_pos - ($eski_pos + 6)));
                                            $new_str = trim(mb_substr($raw_details, $yeni_pos + 10));

                                            $old_parts = explode(', ', $old_str);
                                            $new_parts = explode(', ', $new_str);
                                            
                                            $formatted_old = [];
                                            $formatted_new = [];
                                            
                                            foreach ($old_parts as $i => $old_part) {
                                                $new_part = $new_parts[$i] ?? '';
                                                if ($old_part !== $new_part) {
                                                    $formatted_old[] = '<strong class="text-danger">' . InputHelper::sanitizeChar($old_part) . '</strong>';
                                                    if ($new_part !== '') {
                                                        $formatted_new[] = '<strong class="text-success">' . InputHelper::sanitizeChar($new_part) . '</strong>';
                                                    }
                                                } else {
                                                    $formatted_old[] = InputHelper::sanitizeChar($old_part);
                                                    if ($new_part !== '') {
                                                        $formatted_new[] = InputHelper::sanitizeChar($new_part);
                                                    }
                                                }
                                            }
                                            for ($i = count($old_parts); $i < count($new_parts); $i++) {
                                                $formatted_new[] = '<strong class="text-success">' . InputHelper::sanitizeChar($new_parts[$i]) . '</strong>';
                                            }

                                            $long_info = '<strong>Eski:</strong> ' . implode(', ', $formatted_old) . '<br><br><strong>Yeni:</strong> ' . implode(', ', $formatted_new);
                                        }
                                    ?>
                                <tr>
                                    <td class="ps-4" data-order="<?= strtotime($log['created_at']) ?>">
                                        <span class="text-secondary small fw-medium"><?= date('d.m.Y', strtotime($log['created_at'])) ?></span><br>
                                        <small class="text-muted opacity-75"><?= date('H:i:s', strtotime($log['created_at'])) ?></small>
                                    </td>
                                    <td><span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium small"><?= InputHelper::sanitizeChar($log['action']) ?></span></td>
                                    <td>
                                        <small class="text-muted d-block text-truncate" style="max-width: 350px;" title="<?= InputHelper::sanitizeChar($short_info) ?>">
                                            <?= InputHelper::sanitizeChar($short_info) ?>
                                        </small>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-light border-0 text-info hover-bg-info-subtle rounded-3 log-detail-btn" data-bs-toggle="modal" data-bs-target="#logDetailModal" data-bs-toggle="tooltip" title="Detaylı Gör" data-detail="<?= InputHelper::sanitizeChar('<strong>İşlem Özeti:</strong> ' . InputHelper::sanitizeChar($short_info) . '<hr class="my-2">' . $long_info . (!$long_info ? '<div class=\'text-wrap text-break\'>' . nl2br(InputHelper::sanitizeChar($raw_details)) . '</div>' : '')) ?>">
                                            <i class="bi bi-eye fs-6"></i>
                                        </button>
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
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-book text-primary me-2"></i>Yönettiği Ödünç İşlemleri</h5>
            </div>
            <div class="card-body p-0 border-top">
                <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0 datatable">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th class="ps-4">Kitap Adı</th>
                                <th>Üye Adı</th>
                                <th>Veriliş</th>
                                <th>Teslim</th>
                                <th class="text-end pe-4">Durum</th>
                            </tr>
                        </thead>
                        <tbody>
                                <?php 
                                $today = date('Y-m-d');
                                foreach ($loans_handled as $loan): 
                                    $isOverdue = ($loan['status'] === 'active' && $loan['due_date'] < $today);
                                ?>
                                <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                    <td class="ps-4 fw-bold <?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= InputHelper::sanitizeChar($loan['book_title']) ?></td>
                                    <td><span class="text-muted small"><?= InputHelper::sanitizeChar($loan['member_name']) ?></span></td>
                                    <td><span class="text-muted small"><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></span></td>
                                    <td><span class="<?= $isOverdue ? 'text-danger fw-bold' : 'text-muted' ?> small"><?= date('d.m.Y', strtotime($loan['due_date'])) ?></span></td>
                                    <td class="text-end pe-4">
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
                                                <i class="bi bi-check2-circle me-1"></i> İade Edildi <small class="fw-normal opacity-75 ms-1">(<?= date('d.m.y', strtotime($loan['return_date'])) ?>)</small>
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

<div class="modal fade" id="logDetailModal" tabindex="-1" aria-labelledby="logDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logDetailModalLabel"><i class="bi bi-info-circle me-2 text-primary"></i>İşlem Detayı</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="logDetailContent" class="text-dark" style="font-size: 0.95rem; line-height: 1.5;"></div>
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var logDetailModal = document.getElementById('logDetailModal');
    if (logDetailModal) {
        logDetailModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var detail = button.getAttribute('data-detail');
            var modalBody = logDetailModal.querySelector('#logDetailContent');
            modalBody.innerHTML = detail;
        });
    }
});
</script>