<?php include 'views/layouts/header.php'; ?>
<main class="col-12 px-md-4 py-5 d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="text-center w-100">
        <h1 class="display-1 text-danger fw-bold mb-3" style="font-size: 6rem;">404</h1>
        <h2 class="mb-4 fw-light">Aradığınız Sayfa Bulunamadı</h2>
        <p class="lead text-muted mb-5 mx-auto" style="max-width: 600px;">
            Girmeye çalıştığınız sayfa taşınmış, silinmiş veya izniniz olmayan bir sistem dizininde bulunuyor olabilir.
        </p>
        <a href="<?= BASE_URL ?>" class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm">
            <i class="bi bi-house-door-fill me-2"></i>Ana Sayfaya Geri Dön
        </a>
    </div>
</main>
<?php include 'views/layouts/footer.php'; ?>