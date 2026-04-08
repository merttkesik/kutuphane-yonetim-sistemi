<div class="p-2">
    <form action="<?= BASE_URL ?>loans/create" method="POST" id="loanForm" class="ajax-form">
        <?= CsrfHelper::getInput() ?>
        
        <div class="mb-4">
            <label for="book_id" class="form-label fw-semibold text-secondary small text-uppercase">Kitap Seçimi</label>
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-book text-muted"></i></span>
                <select class="form-select border-start-0 ps-0 fs-6" id="book_id" name="book_id" required>
                    <option value="">Kitap adı, ISBN veya yazar ile arayın...</option>
                    <?php foreach ($books as $book): ?>
                        <?php 
                            $isbn = InputHelper::sanitizeChar($book['isbn'] ?? '-'); 
                            $author = InputHelper::sanitizeChar($book['author_name'] ?? 'Bilinmiyor');
                            $title = InputHelper::sanitizeChar($book['title']);
                            $label = "$title ($isbn) - $author";
                        ?>
                        <option value="<?= EncryptionHelper::encryptId($book['id']) ?>">
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label for="member_id" class="form-label fw-semibold text-secondary small text-uppercase">Üye Seçimi</label>
            <div class="input-group input-group-lg shadow-sm">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                <select class="form-select border-start-0 ps-0 fs-6" id="member_id" name="member_id" required>
                    <option value="">Üye adı, e-posta, TC veya No ile arayın...</option>
                    <?php foreach ($members as $member): ?>
                        <?php 
                            $name = InputHelper::sanitizeChar($member['first_name'] . ' ' . $member['last_name']);
                            $email = InputHelper::sanitizeChar($member['email']);
                            $mNo = InputHelper::sanitizeChar($member['member_number'] ?? '-');
                            $tc = InputHelper::sanitizeChar($member['identity_number'] ?? '-');
                            $label = "$name ($email) - No: $mNo - TC: $tc";
                        ?>
                        <option value="<?= EncryptionHelper::encryptId($member['id']) ?>">
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <label for="days" class="form-label fw-semibold text-secondary small text-uppercase">Ödünç Süresi (Gün)</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar3 text-muted"></i></span>
                    <input type="number" class="form-control border-start-0 ps-0 fs-6" id="days" name="days" value="15" min="1" max="90" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold text-secondary small text-uppercase">İade Tarihi</label>
                <div class="input-group input-group-lg shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-check text-muted"></i></span>
                    <div class="form-control border-start-0 ps-0 fs-6 d-flex align-items-center fw-bold text-primary bg-light">
                        <span id="returnPreview">...</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-muted small mb-4">
            <i class="bi bi-info-circle me-1 text-primary"></i> Kitap ödünç verildiğinde stok sayısı otomatik olarak azalacaktır.
        </div>

        <div class="d-flex justify-content-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-medium">
                <i class="bi bi-check2-circle me-2"></i> Kitabı Ödünç Ver
            </button>
        </div>
    </form>
</div>

<style>
.input-group > .select2-container--bootstrap-5 {
    flex: 1 1 auto;
    width: 1% !important;
}
.input-group > .select2-container--bootstrap-5 .select2-selection {
    border-top-left-radius: 0 !important;
    border-bottom-left-radius: 0 !important;
    height: 100%;
    display: flex;
    align-items: center;
}
.input-group-lg .select2-selection {
    min-height: 48px;
}
</style>

<script>
(function() {
    const daysInput = document.getElementById('days');
    const returnPreview = document.getElementById('returnPreview');

    if (!daysInput || !returnPreview) return;

    function updateReturnDate() {
        const days = parseInt(daysInput.value) || 0;
        const today = new Date();
        today.setDate(today.getDate() + days);
        const day = String(today.getDate()).padStart(2, '0');
        const month = String(today.getMonth() + 1).padStart(2, '0');
        const year = today.getFullYear();
        returnPreview.textContent = day + '.' + month + '.' + year;
    }

    daysInput.addEventListener('input', updateReturnDate);
    updateReturnDate();
})();
</script>