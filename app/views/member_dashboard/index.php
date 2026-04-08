<?php $userName = InputHelper::sanitizeChar($_SESSION['user_name'] ?? 'Üye'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 text-dark fw-bold">Merhaba, <?= $userName ?> 👋</h4>
    <a href="<?= BASE_URL ?>member_books" class="btn btn-sm btn-outline-primary shadow-sm">
        <i class="bi bi-journal-bookmark me-1"></i> Kitaplarımı Gör
    </a>
</div>

<?php if ($overdue_count > 0): ?>
<div class="alert bg-danger bg-gradient border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center p-4">
    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
        <i class="bi bi-exclamation-octagon fs-3 text-white"></i>
    </div>
    <div class="flex-grow-1 text-white">
        <h6 class="mb-1 fw-bold">Dikkat: İade Süresi Geçmiş Kitabınız Var!</h6>
        <p class="mb-0 opacity-75 small">Üzerinizde teslim tarihi geçmiş <?= $overdue_count ?> adet kitap bulunmaktadır. Lütfen en kısa sürede kütüphaneye teslim ediniz.</p>
    </div>
    <a href="<?= BASE_URL ?>member_books" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-danger">Detay Gör</a>
</div>
<?php endif; ?>
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card bg-success bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Aktif Kitaplarım</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $active_loans ?></h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-book fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card bg-info bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Toplam Okunan</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= $total_read ?></h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi bi-bookmark-star fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="card bg-danger bg-gradient text-white h-100 border-0 shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between p-4">
                <div>
                    <h6 class="text-uppercase fw-semibold mb-2 opacity-75 small">Ceza Bakiye</h6>
                    <h2 class="fw-bold mb-0 display-5"><?= number_format($unpaid_penalty, 2) ?> ₺</h2>
                </div>
                <div class="p-3 bg-white bg-opacity-25 rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    <i class="bi <?= $unpaid_penalty > 0 ? 'bi-cash-coin' : 'bi-shield-check' ?> fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-0">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-megaphone me-2 text-primary"></i>Kütüphane Duyuruları</h5>
                <?= count($announcements) ?> Duyuru
            </div>
            <div class="card-body p-0">
                <?php if (empty($announcements)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-info-circle fs-4 d-block mb-2 text-secondary"></i>Şu an için yeni bir duyuru bulunmuyor.
                </div>
                <?php else: ?>
                    <div class="accordion accordion-flush" id="announcementAccordion">
                        <?php foreach($announcements as $index => $a): ?>
                        <div class="accordion-item border-bottom border-light">
                            <h2 class="accordion-header" id="heading-<?= $a['id'] ?>">
                                <button class="accordion-button collapsed bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?= $a['id'] ?>" aria-expanded="false" aria-controls="collapse-<?= $a['id'] ?>">
                                    <div class="d-flex w-100 justify-content-between align-items-center pe-3">
                                        <span class="fw-bold text-dark"><i class="bi bi-bell me-2 text-primary"></i><?= InputHelper::sanitizeChar($a['title']) ?></span>
                                        <span class="small text-muted d-flex align-items-center"><?= date('d.m.Y', strtotime($a['created_at'])) ?></span>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse-<?= $a['id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?= $a['id'] ?>" data-bs-parent="#announcementAccordion">
                                <div class="accordion-body p-4 bg-light bg-opacity-50">
                                    <p class="text-secondary mb-0 lh-lg" style="font-size: 0.95rem;"><?= nl2br(InputHelper::sanitizeChar($a['content'])) ?></p>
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