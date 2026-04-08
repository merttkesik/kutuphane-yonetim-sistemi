<div class="row mb-4">
    <div class="col-12">
        <ul class="nav nav-pills nav-fill mb-4 shadow-sm rounded-4 p-2 bg-white" id="booksTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill fw-semibold py-3 position-relative" id="active-tab" data-bs-toggle="pill" data-bs-target="#active" type="button" role="tab" aria-controls="active" aria-selected="true">
                    <i class="bi bi-book-half me-2"></i> Okumakta Olduklarım
                    <span class="badge rounded-pill bg-primary ms-2"><?= count($active_loans) ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-semibold py-3 position-relative" id="past-tab" data-bs-toggle="pill" data-bs-target="#past" type="button" role="tab" aria-controls="past" aria-selected="false">
                    <i class="bi bi-clock-history me-2"></i> Geçmiş Okumalarım
                    <span class="badge rounded-pill bg-secondary ms-2"><?= count($past_loans) ?></span>
                </button>
            </li>
        </ul>
        <div class="tab-content" id="booksTabContent">
            <div class="tab-pane fade show active" id="active" role="tabpanel" aria-labelledby="active-tab">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <?php if (empty($active_loans)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-emoji-smile fs-1 text-muted opacity-50 mb-3 d-block"></i>
                                <h5 class="text-secondary fw-normal">Şu anda okuduğunuz bir kitap görünmüyor.</h5>
                                <p class="text-muted mb-0">Kütüphanemize gelip yeni dünyalar keşfetmeye ne dersiniz?</p>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 datatable" data-order='[[2, "desc"]]'>
                                    <thead class="table-light text-secondary uppercase small fw-bold">
                                        <tr>
                                            <th class="ps-4">Kitap Bilgisi</th>
                                            <th>Kategori</th>
                                            <th>Alınma</th>
                                            <th>Son Teslim</th>
                                            <th class="text-end pe-4">Durum</th>
                                        </tr>
                                    <tbody>
                                        <?php 
                                        $today = date('Y-m-d');
                                        foreach ($active_loans as $loan): 
                                            $isOverdue = ($loan['due_date'] < $today); 
                                        ?>
                                        <tr class="<?= $isOverdue ? 'table-danger' : '' ?>">
                                            <td class="ps-4">
                                                <div class="fw-bold <?= $isOverdue ? 'text-danger' : 'text-dark' ?>"><?= InputHelper::sanitizeChar($loan['title']) ?></div>
                                                <div class="text-muted small"><?= InputHelper::sanitizeChar($loan['author_name']) ?></div>
                                            </td>
                                            <td><span class="text-dark small"><?= InputHelper::sanitizeChar($loan['category_name']) ?></span></td>
                                            <td data-order="<?= strtotime($loan['loan_date']) ?>"><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                                            <td data-order="<?= strtotime($loan['due_date']) ?>">
                                                <span class="fw-semibold <?= $loan['days_left'] < 0 ? 'text-danger' : 'text-dark' ?>">
                                                    <?= date('d.m.Y', strtotime($loan['due_date'])) ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-4">
                                                <?php if ($loan['days_left'] < 0): ?>
                                                    <span class="badge rounded-pill bg-danger text-white border border-danger px-3 py-2 fw-bold">
                                                        <i class="bi bi-exclamation-octagon me-1"></i> Gecikmiş: <?= abs($loan['days_left']) ?> Gün
                                                    </span>
                                                <?php elseif ($loan['days_left'] <= 2): ?>
                                                    <span class="badge rounded-pill bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 px-3 py-2 fw-bold">
                                                        <i class="bi bi-hourglass-split me-1"></i> Son <?= $loan['days_left'] ?> Gün
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 fw-medium">
                                                        <i class="bi bi-book me-1"></i> Okumada
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="past" role="tabpanel" aria-labelledby="past-tab">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 datatable" data-order='[[3, "desc"]]'>
                                <thead class="table-light text-secondary uppercase small fw-bold">
                                    <tr>
                                        <th class="ps-4">Kitap Bilgisi</th>
                                        <th>Kategori</th>
                                        <th>Alınma</th>
                                        <th>Teslim Edilme</th>
                                        <th class="text-end pe-4">Durum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($past_loans as $loan): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= InputHelper::sanitizeChar($loan['title']) ?></div>
                                            <div class="text-muted small"><?= InputHelper::sanitizeChar($loan['author_name']) ?></div>
                                        </td>
                                        <td><span class="text-dark small"><?= InputHelper::sanitizeChar($loan['category_name']) ?></span></td>
                                        <td data-order="<?= strtotime($loan['loan_date']) ?>"><?= date('d.m.Y', strtotime($loan['loan_date'])) ?></td>
                                        <td data-order="<?= strtotime($loan['return_date']) ?>">
                                            <span class="fw-medium text-dark"><?= date('d.m.Y', strtotime($loan['return_date'])) ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 fw-medium">İade Edildi</span>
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
    </div>
</div>