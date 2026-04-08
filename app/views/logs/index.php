<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text me-2 text-primary"></i>Log Kayıtları <span class="ms-2 badge bg-primary bg-opacity-10 text-primary fw-normal rounded-pill" style="font-size: 0.85rem;"><?= count($logs) ?> Kayıt</span></h5>
        <div class="d-flex gap-2 align-items-center">
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive p-3">
                        <table class="table table-hover align-middle mb-0 datatable" data-order='[[0, "desc"]]'>
                            <thead class="table-light text-secondary uppercase small fw-bold">
                                <tr>
                                    <th class="ps-4 border-0">Zaman Damgası</th>
                                    <th class="border-0">Kullanıcı Bilgileri</th>
                                    <th class="border-0">IP Adresi</th>
                                    <th class="border-0">İşlem / Eylem</th>
                                    <th class="border-0">Detaylar</th>
                                    <th class="text-end pe-4 border-0" width="10%">İşlem</th>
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
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="text-dark small fw-medium">
                                        <?= InputHelper::sanitizeChar($log['user_name'] ?? 'Sistem / Silinmiş') ?>
                                    </span>
                                    <?php if (!empty($log['user_staff_number'])): ?>
                                        <small class="text-muted font-monospace opacity-75 mt-1" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= InputHelper::sanitizeChar($log['user_staff_number']) ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><span class="text-muted small"><?= InputHelper::sanitizeChar($log['ip_address']) ?></span></td>
                            <td><span class="badge rounded-pill bg-light text-dark border px-3 py-2 fw-medium small"><?= InputHelper::sanitizeChar($log['action']) ?></span></td>
                            <td>
                                <small class="text-muted d-block text-truncate" style="max-width: 300px;" title="<?= InputHelper::sanitizeChar($short_info) ?>">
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
    <div class="card-footer bg-white border-top-0 py-2">
    </div>
</div>

<div class="modal fade" id="logDetailModal" tabindex="-1" aria-labelledby="logDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="logDetailModalLabel"><i class="bi bi-info-circle me-2 text-primary"></i>Değişiklik Detayı</h5>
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